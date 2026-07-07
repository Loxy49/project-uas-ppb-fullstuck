class Produk {
  final int id;
  final String kodeProduk;
  final String namaProduk;
  final String? deskripsi;
  final double harga;
  final int stok;

  Produk({
    required this.id,
    required this.kodeProduk,
    required this.namaProduk,
    this.deskripsi,
    required this.harga,
    required this.stok,
  });

  factory Produk.fromJson(Map<String, dynamic> json) {
    return Produk(
      id: json['id'],
      kodeProduk: json['kode_produk'],
      namaProduk: json['nama_produk'],
      deskripsi: json['deskripsi'],
      harga: double.parse(json['harga'].toString()),
      stok: json['stok'] is int ? json['stok'] : int.parse(json['stok'].toString()),
    );
  }

  String get displayLabel => '$kodeProduk - $namaProduk';
}
