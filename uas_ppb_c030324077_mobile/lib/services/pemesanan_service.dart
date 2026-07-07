import '../core/api_constants.dart';
import '../models/pemesanan.dart';
import 'api_client.dart';

class PemesananService {
  final _dio = ApiClient().dio;

  /// Dipakai pelanggan untuk mengirim pesanan baru (tanpa login)
  Future<Pemesanan> store({
    required int produkId,
    required String namaLengkap,
    required String email,
    required String noHandphone,
    required String alamatLengkap,
    required String kota,
    required String kodePos,
  }) async {
    final response = await _dio.post(ApiConstants.pemesanan, data: {
      'produk_id': produkId,
      'nama_lengkap': namaLengkap,
      'email': email,
      'no_handphone': noHandphone,
      'alamat_lengkap': alamatLengkap,
      'kota': kota,
      'kode_pos': kodePos,
    });
    return Pemesanan.fromJson(response.data);
  }

  /// Dipakai admin (butuh login) untuk melihat semua pesanan
  Future<List<Pemesanan>> getAll() async {
    final response = await _dio.get(ApiConstants.pemesanan);
    final List data = response.data;
    return data.map((json) => Pemesanan.fromJson(json)).toList();
  }

  /// Dipakai pelanggan (butuh login) untuk melihat riwayat pesanan miliknya sendiri
  Future<List<Pemesanan>> getRiwayat() async {
    final response = await _dio.get(ApiConstants.riwayatPemesanan);
    final List data = response.data;
    return data.map((json) => Pemesanan.fromJson(json)).toList();
  }

  /// Dipakai admin untuk mengubah status pesanan
  Future<Pemesanan> updateStatus(int id, String status) async {
    final response = await _dio.patch(
      ApiConstants.pemesananStatus(id),
      data: {'status': status},
    );
    return Pemesanan.fromJson(response.data);
  }
}
