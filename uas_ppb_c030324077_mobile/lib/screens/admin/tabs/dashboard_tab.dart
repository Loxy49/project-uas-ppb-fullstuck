import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../providers/produk_provider.dart';
import '../../../providers/pemesanan_provider.dart';

class DashboardTab extends StatefulWidget {
  const DashboardTab({super.key});

  @override
  State<DashboardTab> createState() => _DashboardTabState();
}

class _DashboardTabState extends State<DashboardTab> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<ProdukProvider>().fetchProduks();
      context.read<PemesananProvider>().fetchAll();
    });
  }

  Widget _statCard(String label, String value, Color color) {
    return Expanded(
      child: Card(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: const TextStyle(color: Colors.black54, fontSize: 13)),
              const SizedBox(height: 8),
              Text(
                value,
                style: TextStyle(fontSize: 26, fontWeight: FontWeight.bold, color: color),
              ),
            ],
          ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    return Consumer2<ProdukProvider, PemesananProvider>(
      builder: (context, produkProvider, pemesananProvider, _) {
        final totalProduk = produkProvider.produks.length;
        final totalPesanan = pemesananProvider.pemesanans.length;
        final menunggu = pemesananProvider.pemesanans.where((p) => p.status == 'menunggu').length;

        return RefreshIndicator(
          onRefresh: () async {
            await produkProvider.fetchProduks();
            await pemesananProvider.fetchAll();
          },
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Row(
                children: [
                  _statCard('Total Produk', '$totalProduk', const Color(0xFF1565C0)),
                  const SizedBox(width: 12),
                  _statCard('Total Pesanan', '$totalPesanan', const Color(0xFF0288D1)),
                ],
              ),
              const SizedBox(height: 12),
              _statCard('Pesanan Menunggu', '$menunggu', Colors.amber.shade800),
              const SizedBox(height: 20),
              const Text('Pesanan Terbaru', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
              const SizedBox(height: 8),
              if (pemesananProvider.pemesanans.isEmpty)
                const Padding(
                  padding: EdgeInsets.symmetric(vertical: 24),
                  child: Center(child: Text('Belum ada pesanan.')),
                )
              else
                ...pemesananProvider.pemesanans.take(5).map(
                  (p) => Card(
                    child: ListTile(
                      title: Text(p.namaLengkap),
                      subtitle: Text(p.produk?.namaProduk ?? '-'),
                      trailing: Chip(label: Text(p.status)),
                    ),
                  ),
                ),
            ],
          ),
        );
      },
    );
  }
}
