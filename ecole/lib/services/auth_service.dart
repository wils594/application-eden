import 'api_service.dart';

class AuthService {
  /// Connexion d'un parent avec son numéro et son code personnel à 6 chiffres.
  static Future<Map<String, dynamic>> login({
    required String phone,
    required String code,
  }) async {
    return await ApiService.post(
      '/login',
      {
        'phone': phone,
        'code': code,
      },
    );
  }
}
