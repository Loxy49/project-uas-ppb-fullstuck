import 'package:shared_preferences/shared_preferences.dart';
import '../core/api_constants.dart';
import '../models/user.dart';
import 'api_client.dart';

class AuthService {
  final _dio = ApiClient().dio;

  Future<UserModel> login(String email, String password) async {
    final response = await _dio.post(ApiConstants.login, data: {
      'email': email,
      'password': password,
    });

    final token = response.data['token'];
    final user = UserModel.fromJson(response.data['user']);

    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);

    return user;
  }

  Future<UserModel> register(String name, String email, String password) async {
    final response = await _dio.post(ApiConstants.register, data: {
      'name': name,
      'email': email,
      'password': password,
    });

    final token = response.data['token'];
    final user = UserModel.fromJson(response.data['user']);

    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);

    return user;
  }

  Future<UserModel> updateProfile(String name) async {
    final response = await _dio.patch(ApiConstants.me, data: {'name': name});
    return UserModel.fromJson(response.data);
  }

  Future<void> logout() async {
    try {
      await _dio.post(ApiConstants.logout);
    } catch (_) {
      // tetap hapus token lokal walau request gagal
    }
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('auth_token');
  }

  Future<UserModel?> getMe() async {
    final loggedIn = await isLoggedIn();
    if (!loggedIn) return null;
    try {
      final response = await _dio.get(ApiConstants.me);
      return UserModel.fromJson(response.data);
    } catch (_) {
      return null;
    }
  }

  Future<bool> isLoggedIn() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token') != null;
  }
}
