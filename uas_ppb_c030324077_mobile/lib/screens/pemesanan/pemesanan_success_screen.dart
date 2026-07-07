import 'package:flutter/material.dart';
import 'pemesanan_form_screen.dart';

class PemesananSuccessScreen extends StatelessWidget {
  final String namaLengkap;
  final String namaProduk;

  const PemesananSuccessScreen({
    super.key,
    required this.namaLengkap,
    required this.namaProduk,
  });

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Pesanan Berhasil')),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.check_circle, color: Colors.green, size: 72),
              const SizedBox(height: 16),
              const Text(
                'Pesanan Berhasil Dikirim!',
                style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              Text(
                'Terima kasih, $namaLengkap. Pesanan untuk produk "$namaProduk" sedang menunggu diproses admin.',
                textAlign: TextAlign.center,
                style: const TextStyle(color: Colors.black54),
              ),
              const SizedBox(height: 24),
              ElevatedButton(
                onPressed: () {
                  Navigator.of(context).pushAndRemoveUntil(
                    MaterialPageRoute(builder: (_) => const PemesananFormScreen()),
                    (route) => false,
                  );
                },
                child: const Text('Pesan Produk Lain'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
