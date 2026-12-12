import 'dart:convert';
import 'dart:io';
import 'dart:typed_data';

import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

import '../core/constants/app_constants.dart';

class ApiService {
  static Future<String> _getToken() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('auth_token');

    if (token == null || token.isEmpty) {
      throw Exception('Vous devez vous connecter à nouveau.');
    }

    return token;
  }

  static Uri _buildUri(String endpoint) {
    final uri = Uri.parse(endpoint);

    if (uri.hasScheme) {
      return uri;
    }

    return Uri.parse('${AppConstants.apiBaseUrl}$endpoint');
  }

  // Envoyer des données à l'API Laravel.
  static Future<Map<String, dynamic>> post(
    String endpoint,
    Map<String, dynamic> data,
  ) async {
    final response = await http.post(
      _buildUri(endpoint),
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: jsonEncode(data),
    );

    final responseData = _decodeJsonResponse(response);

    if (response.statusCode >= 200 && response.statusCode < 300) {
      if (responseData['token'] != null) {
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString(
          'auth_token',
          responseData['token'].toString(),
        );
      }

      return responseData;
    }

    throw Exception(
      responseData['message'] ?? 'Une erreur est survenue.',
    );
  }

  // Récupérer des données depuis l'API Laravel.
  static Future<Map<String, dynamic>> get(String endpoint) async {
    final token = await _getToken();

    final response = await http.get(
      _buildUri(endpoint),
      headers: {
        'Accept': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );

    final responseData = _decodeJsonResponse(response);

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return responseData;
    }

    throw Exception(
      responseData['message'] ?? 'Une erreur est survenue.',
    );
  }

  // Envoyer des données avec le jeton d'authentification.
  static Future<Map<String, dynamic>> postAuthenticated(
    String endpoint,
    Map<String, dynamic> data,
  ) async {
    final token = await _getToken();

    final response = await http.post(
      _buildUri(endpoint),
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode(data),
    );

    final responseData = _decodeJsonResponse(response);

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return responseData;
    }

    throw Exception(
      responseData['message'] ?? 'Une erreur est survenue.',
    );
  }

  // Envoyer un message vocal à Laravel.
  static Future<Map<String, dynamic>> postAudio(
    String endpoint,
    File audioFile,
    int duration,
  ) async {
    if (!await audioFile.exists()) {
      throw Exception('Le fichier audio est introuvable.');
    }

    final token = await _getToken();

    final request = http.MultipartRequest(
      'POST',
      _buildUri(endpoint),
    );

    request.headers.addAll({
      'Accept': 'application/json',
      'Authorization': 'Bearer $token',
    });

    request.fields['audio_duration'] = duration.toString();

    request.files.add(
      await http.MultipartFile.fromPath(
        'audio',
        audioFile.path,
        filename: 'message-vocal.m4a',
      ),
    );

    final streamedResponse = await request.send();
    final response = await http.Response.fromStream(streamedResponse);

    final responseData = _decodeJsonResponse(response);

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return responseData;
    }

    throw Exception(
      responseData['message'] ?? 'Impossible d’envoyer le message vocal.',
    );
  }

  // Récupérer un audio privé avec authentification.
  // Accepte une URL absolue ou un chemin relatif.
  static Future<Uint8List> fetchAuthenticatedBytes(
    String urlOrEndpoint,
  ) async {
    final token = await _getToken();

    final response = await http.get(
      _buildUri(urlOrEndpoint),
      headers: {
        'Accept': '*/*',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode >= 200 && response.statusCode < 300) {
      return response.bodyBytes;
    }

    String message =
        'Impossible de récupérer le fichier audio '
        '(HTTP ${response.statusCode}).';

    try {
      final errorData = jsonDecode(
        utf8.decode(response.bodyBytes),
      );

      if (errorData is Map && errorData['message'] != null) {
        message = errorData['message'].toString();
      }
    } catch (_) {
      // La réponse d'erreur n'est pas forcément du JSON.
    }

    throw Exception(message);
  }

  // Récupérer le PDF d'un bulletin.
  static Future<Uint8List> fetchBulletinPdf(
    int bulletinId,
  ) async {
    final token = await _getToken();

    final response = await http.get(
      _buildUri('/bulletins/$bulletinId/telecharger'),
      headers: {
        'Accept': 'application/pdf',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode != 200) {
      String message =
          'Impossible de récupérer le bulletin '
          '(HTTP ${response.statusCode}).';

      try {
        final errorData = jsonDecode(
          utf8.decode(response.bodyBytes),
        );

        if (errorData is Map && errorData['message'] != null) {
          message = errorData['message'].toString();
        }
      } catch (_) {
        // La réponse d'erreur n'est pas forcément du JSON.
      }

      throw Exception(message);
    }

    return response.bodyBytes;
  }

  // Télécharger le bulletin dans un fichier temporaire.
  static Future<String> downloadBulletin(
    int bulletinId,
  ) async {
    final bytes = await fetchBulletinPdf(bulletinId);

    final directory = await Directory.systemTemp.createTemp(
      'eden_bulletin_',
    );

    final file = File(
      '${directory.path}/bulletin-$bulletinId.pdf',
    );

    await file.writeAsBytes(bytes, flush: true);

    return file.path;
  }

  // Décoder les réponses JSON de Laravel.
  static Map<String, dynamic> _decodeJsonResponse(
    http.Response response,
  ) {
    try {
      final decoded = jsonDecode(
        utf8.decode(response.bodyBytes),
      );

      if (decoded is Map) {
        return Map<String, dynamic>.from(decoded);
      }

      throw const FormatException(
        'La réponse du serveur est invalide.',
      );
    } catch (_) {
      throw Exception(
        'Réponse invalide du serveur '
        '(HTTP ${response.statusCode}).',
      );
    }
  }
}
