import 'package:flutter/foundation.dart' show kIsWeb;
import 'dart:io' show Platform;

/// PENTING - Ganti sesuai environment kamu:
/// - Chrome / Web       -> http://127.0.0.1:8000/api
/// - Android Emulator   -> http://10.0.2.2:8000/api
/// - iOS Simulator      -> http://127.0.0.1:8000/api
/// - HP fisik (WiFi)    -> http://<IP-LAPTOP-KAMU>:8000/api
///   (jalankan backend dengan: php artisan serve --host=0.0.0.0)
class ApiConstants {
  static String get baseUrl {
    if (kIsWeb) {
      return 'http://127.0.0.1:8000/api';
    }
    if (Platform.isAndroid) {
      return 'http://10.0.2.2:8000/api';
    }
    return 'http://127.0.0.1:8000/api';
  }

  // Auth
  static const String login = '/login';
  static const String register = '/register';
  static const String logout = '/logout';
  static const String me = '/me';

  // Produk
  static const String produk = '/produk';

  // Pemesanan
  static const String pemesanan = '/pemesanan';
  static const String riwayatPemesanan = '/pemesanan/riwayat';
  static String pemesananStatus(int id) => '/pemesanan/$id/status';
}
