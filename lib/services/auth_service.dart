
import 'api_service.dart';

class AuthService {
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
