import 'dart:convert';
import 'dart:typed_data';
import 'package:flutter/foundation.dart';
import 'package:image_picker/image_picker.dart';
import 'package:shared_preferences/shared_preferences.dart';

/// Menyimpan foto profil admin secara lokal di device (base64 di SharedPreferences).
/// Catatan: foto ini tidak disinkronkan ke server, hanya tersimpan di device/browser
/// yang dipakai untuk login. Untuk fase berikutnya, tambahkan endpoint upload avatar
/// di backend Laravel bila ingin foto tersimpan terpusat.
class ProfileProvider extends ChangeNotifier {
  static const _prefsKey = 'admin_avatar_base64';

  Uint8List? _avatarBytes;
  bool _loading = false;

  Uint8List? get avatarBytes => _avatarBytes;
  bool get loading => _loading;

  Future<void> loadAvatar() async {
    final prefs = await SharedPreferences.getInstance();
    final encoded = prefs.getString(_prefsKey);
    if (encoded != null) {
      _avatarBytes = base64Decode(encoded);
      notifyListeners();
    }
  }

  Future<void> pickAvatar(ImageSource source) async {
    _loading = true;
    notifyListeners();

    try {
      final picker = ImagePicker();
      final XFile? picked = await picker.pickImage(
        source: source,
        maxWidth: 512,
        maxHeight: 512,
        imageQuality: 85,
      );

      if (picked != null) {
        final bytes = await picked.readAsBytes();
        _avatarBytes = bytes;

        final prefs = await SharedPreferences.getInstance();
        await prefs.setString(_prefsKey, base64Encode(bytes));
      }
    } finally {
      _loading = false;
      notifyListeners();
    }
  }

  Future<void> removeAvatar() async {
    _avatarBytes = null;
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_prefsKey);
    notifyListeners();
  }
}
