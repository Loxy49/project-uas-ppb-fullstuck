import 'package:flutter/foundation.dart';
import '../models/pemesanan.dart';
import '../services/pemesanan_service.dart';

class PemesananProvider extends ChangeNotifier {
  final _service = PemesananService();

  List<Pemesanan> _pemesanans = [];
  bool _loading = false;
  bool _submitting = false;
  String? _errorMessage;

  List<Pemesanan> get pemesanans => _pemesanans;
  bool get loading => _loading;
  bool get submitting => _submitting;
  String? get errorMessage => _errorMessage;

  Future<bool> submitPemesanan({
    required int produkId,
    required String namaLengkap,
    required String email,
    required String noHandphone,
    required String alamatLengkap,
    required String kota,
    required String kodePos,
  }) async {
    _submitting = true;
    _errorMessage = null;
    notifyListeners();

    try {
      await _service.store(
        produkId: produkId,
        namaLengkap: namaLengkap,
        email: email,
        noHandphone: noHandphone,
        alamatLengkap: alamatLengkap,
        kota: kota,
        kodePos: kodePos,
      );
      _submitting = false;
      notifyListeners();
      return true;
    } catch (e) {
      _submitting = false;
      _errorMessage = 'Gagal mengirim pesanan. Periksa kembali data kamu.';
      notifyListeners();
      return false;
    }
  }

  Future<void> fetchAll() async {
    _loading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      _pemesanans = await _service.getAll();
    } catch (e) {
      _errorMessage = 'Gagal memuat daftar pesanan.';
    }

    _loading = false;
    notifyListeners();
  }

  Future<void> fetchRiwayat() async {
    _loading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      _pemesanans = await _service.getRiwayat();
    } catch (e) {
      _errorMessage = 'Gagal memuat riwayat pesanan.';
    }

    _loading = false;
    notifyListeners();
  }

  Future<void> updateStatus(int id, String status) async {
    await _service.updateStatus(id, status);
    await fetchAll();
  }
}
