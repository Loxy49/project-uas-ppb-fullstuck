import 'produk.dart';

class Pemesanan {
  final int id;
  final String namaLengkap;
  final String email;
  final String noHandphone;
  final String alamatLengkap;
  final String kota;
  final String kodePos;
  final String status;
  final Produk? produk;
  final DateTime? createdAt;

  Pemesanan({
    required this.id,
    required this.namaLengkap,
    required this.email,
    required this.noHandphone,
    required this.alamatLengkap,
    required this.kota,
    required this.kodePos,
    required this.status,
    this.produk,
    this.createdAt,
  });

  factory Pemesanan.fromJson(Map<String, dynamic> json) {
    return Pemesanan(
      id: json['id'],
      namaLengkap: json['nama_lengkap'],
      email: json['email'],
      noHandphone: json['no_handphone'],
      alamatLengkap: json['alamat_lengkap'],
      kota: json['kota'],
      kodePos: json['kode_pos'],
      status: json['status'],
      produk: json['produk'] != null ? Produk.fromJson(json['produk']) : null,
      createdAt: json['created_at'] != null ? DateTime.tryParse(json['created_at']) : null,
    );
  }
}
