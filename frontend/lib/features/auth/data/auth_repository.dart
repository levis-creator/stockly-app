import '../../../data/api/api_client.dart';

class AuthRepository {
  AuthRepository(this._api);
  final ApiClient _api;

  Future<void> login({required String email, required String password}) async {
    final res = await _api.post('/auth/login', body: {'email': email, 'password': password}, auth: false);
    final dynamic data = res['data'];
    final token = (data is Map && data['token'] != null) ? data['token'].toString().trim() : '';
    if (token.isEmpty) {
      throw Exception('Login failed.');
    }
    await _api.saveToken(token);
  }

  Future<Map<String, dynamic>> me() async {
    final res = await _api.get('/auth/me', auth: true);
    final dynamic data = res['data'];
    if (data is Map && data['user'] is Map<String, dynamic>) {
      return Map<String, dynamic>.from(data['user'] as Map);
    }
    return <String, dynamic>{};
  }

  Future<void> logout() async {
    try {
      await _api.post('/auth/logout', auth: true);
    } catch (_) {
      // ignore network error on logout
    } finally {
      await _api.clearToken();
    }
  }
}


