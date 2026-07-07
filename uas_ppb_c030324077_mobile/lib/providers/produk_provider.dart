import 'package:flutter/foundation.dart';
import '../models/produk.dart';
import '../services/produk_service.dart';

class ProdukProvider extends ChangeNotifier {
  final _service = ProdukService();

  List<Produk> _produks = [];
  bool _loading = false;
  String? _errorMessage;

  List<Produk> get produks => _produks;
  bool get loading => _loading;
  String? get errorMessage => _errorMessage;

  Future<void> fetchProduks() async {
    _loading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      _produks = await _service.getProduks();
    } catch (e) {
      _errorMessage = 'Gagal memuat daftar produk. Periksa koneksi ke server.';
    }

    _loading = false;
    notifyListeners();
  }
}
