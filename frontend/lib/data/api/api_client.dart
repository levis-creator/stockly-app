import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import 'package:flutter_dotenv/flutter_dotenv.dart';

class ApiClient {
  ApiClient({http.Client? httpClient, String? baseUrl})
      : _http = httpClient ?? http.Client(),
        _baseUrl = baseUrl ?? (() {
          final String? fromEnv = dotenv.isInitialized ? dotenv.maybeGet('API_BASE_URL') : null;
          final String? trimmed = fromEnv?.trim();
          if (trimmed != null && trimmed.isNotEmpty) return trimmed;
          return const String.fromEnvironment('API_BASE_URL', defaultValue: 'http://localhost:8000');
        })();

  final http.Client _http;
  final String _baseUrl; // e.g. http://localhost:8000

  static const String _tokenKey = 'auth_token';

  Uri _uri(String path) => Uri.parse('$_baseUrl/api/v1$path');

  Future<void> saveToken(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_tokenKey, token);
    print('Token saved: ${token.length > 20 ? '${token.substring(0, 20)}...' : token}');
  }

  Future<void> clearToken() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_tokenKey);
  }

  Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(_tokenKey);
    print('Token retrieved from storage: ${token != null ? (token.length > 20 ? '${token.substring(0, 20)}...' : token) : 'NULL'}');
    return token;
  }

  Future<Map<String, dynamic>> post(String path, {Map<String, dynamic>? body, bool auth = false}) async {
    final headers = <String, String>{
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    if (auth) {
      final token = await getToken();
      if (token != null && token.isNotEmpty) headers['Authorization'] = 'Bearer $token';
    }
    final resp = await _http.post(_uri(path), headers: headers, body: jsonEncode(body ?? <String, dynamic>{}));
    return _decode(resp);
  }

  Future<Map<String, dynamic>> get(String path, {bool auth = true}) async {
    final headers = <String, String>{'Accept': 'application/json'};
    if (auth) {
      final token = await getToken();
      if (token != null && token.isNotEmpty) {
        headers['Authorization'] = 'Bearer $token';
        print('API Request: GET $_baseUrl/api/v1$path');
        print('Token present: ${token.substring(0, token.length > 20 ? 20 : token.length)}...');
      } else {
        print('WARNING: No token found for authenticated request to $path');
      }
    }
    final resp = await _http.get(_uri(path), headers: headers);
    return _decode(resp);
  }

  Map<String, dynamic> _decode(http.Response resp) {
    final status = resp.statusCode;
    dynamic parsed;
    if (resp.body.isNotEmpty) {
      try {
        parsed = jsonDecode(resp.body);
      } catch (_) {
        parsed = null; // Non-JSON (e.g., HTML error page)
      }
    } else {
      parsed = {};
    }

    if (status >= 200 && status < 300) {
      return (parsed is Map<String, dynamic>) ? parsed : <String, dynamic>{};
    }

    final fallbackSnippet = resp.body.isNotEmpty
        ? resp.body.substring(0, resp.body.length.clamp(0, 200))
        : '';
    final message = (parsed is Map && parsed['message'] is String)
        ? parsed['message'] as String
        : (fallbackSnippet.isNotEmpty ? 'Request failed ($status): $fallbackSnippet' : 'Request failed ($status)');

    throw ApiError(statusCode: status, message: message, data: parsed ?? resp.body);
  }
}

class ApiError implements Exception {
  ApiError({required this.statusCode, required this.message, this.data});
  final int statusCode;
  final String message;
  final dynamic data;
  @override
  String toString() => 'ApiError($statusCode): $message';
}


