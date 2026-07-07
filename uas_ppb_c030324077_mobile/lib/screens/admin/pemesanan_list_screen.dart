import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../providers/auth_provider.dart';
import '../../providers/pemesanan_provider.dart';
import '../../models/pemesanan.dart';
import '../pemesanan/pemesanan_form_screen.dart';
import 'pemesanan_detail_screen.dart';

class PemesananListScreen extends StatefulWidget {
  const PemesananListScreen({super.key});

  @override
  State<PemesananListScreen> createState() => _PemesananListScreenState();
}

class _PemesananListScreenState extends State<PemesananListScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<PemesananProvider>().fetchAll();
    });
  }

  Color _statusColor(String status) {
    switch (status) {
      case 'menunggu':
        return Colors.orange;
      case 'diproses':
        return Colors.blue;
      case 'dikirim':
        return Colors.purple;
      case 'selesai':
        return Colors.green;
      case 'dibatalkan':
        return Colors.red;
      default:
        return Colors.grey;
    }
  }

  Future<void> _logout() async {
    await context.read<AuthProvider>().logout();
    if (!mounted) return;
    Navigator.of(context).pushAndRemoveUntil(
      MaterialPageRoute(builder: (_) => const PemesananFormScreen()),
      (route) => false,
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Daftar Pesanan'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            tooltip: 'Logout',
            onPressed: _logout,
          ),
        ],
      ),
      body: Consumer<PemesananProvider>(
        builder: (context, provider, _) {
          if (provider.loading) {
            return const Center(child: CircularProgressIndicator());
          }
          if (provider.errorMessage != null) {
            return Center(child: Text(provider.errorMessage!));
          }
          if (provider.pemesanans.isEmpty) {
            return const Center(child: Text('Belum ada pesanan.'));
          }

          return RefreshIndicator(
            onRefresh: () => provider.fetchAll(),
            child: ListView.separated(
              padding: const EdgeInsets.all(12),
              itemCount: provider.pemesanans.length,
              separatorBuilder: (_, __) => const SizedBox(height: 8),
              itemBuilder: (context, index) {
                final Pemesanan p = provider.pemesanans[index];
                return Card(
                  child: ListTile(
                    title: Text(p.namaLengkap),
                    subtitle: Text(
                      '${p.produk?.namaProduk ?? '-'} • ${p.kota}\n'
                      '${p.createdAt != null ? DateFormat('d MMM yyyy, HH:mm').format(p.createdAt!) : ''}',
                    ),
                    isThreeLine: true,
                    trailing: Chip(
                      label: Text(
                        p.status,
                        style: const TextStyle(color: Colors.white, fontSize: 12),
                      ),
                      backgroundColor: _statusColor(p.status),
                    ),
                    onTap: () {
                      Navigator.of(context).push(
                        MaterialPageRoute(builder: (_) => PemesananDetailScreen(pemesanan: p)),
                      );
                    },
                  ),
                );
              },
            ),
          );
        },
      ),
    );
  }
}
