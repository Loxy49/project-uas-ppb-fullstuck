import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../../providers/pemesanan_provider.dart';
import '../../../models/pemesanan.dart';
import '../pemesanan_detail_screen.dart';

class PesananTab extends StatefulWidget {
  const PesananTab({super.key});

  @override
  State<PesananTab> createState() => _PesananTabState();
}

class _PesananTabState extends State<PesananTab> {
  String _statusFilter = '';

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

  @override
  Widget build(BuildContext context) {
    return Consumer<PemesananProvider>(
      builder: (context, provider, _) {
        if (provider.loading && provider.pemesanans.isEmpty) {
          return const Center(child: CircularProgressIndicator());
        }
        if (provider.errorMessage != null && provider.pemesanans.isEmpty) {
          return Center(child: Text(provider.errorMessage!));
        }

        final list = _statusFilter.isEmpty
            ? provider.pemesanans
            : provider.pemesanans.where((p) => p.status == _statusFilter).toList();

        return Column(
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(12, 12, 12, 0),
              child: SizedBox(
                height: 40,
                child: ListView(
                  scrollDirection: Axis.horizontal,
                  children: [
                    _filterChip('', 'Semua'),
                    _filterChip('menunggu', 'Menunggu'),
                    _filterChip('diproses', 'Diproses'),
                    _filterChip('dikirim', 'Dikirim'),
                    _filterChip('selesai', 'Selesai'),
                    _filterChip('dibatalkan', 'Dibatalkan'),
                  ],
                ),
              ),
            ),
            Expanded(
              child: list.isEmpty
                  ? const Center(child: Text('Tidak ada pesanan.'))
                  : RefreshIndicator(
                      onRefresh: () => provider.fetchAll(),
                      child: ListView.separated(
                        padding: const EdgeInsets.all(12),
                        itemCount: list.length,
                        separatorBuilder: (_, __) => const SizedBox(height: 8),
                        itemBuilder: (context, index) {
                          final Pemesanan p = list[index];
                          return Card(
                            child: ListTile(
                              title: Text(p.namaLengkap),
                              subtitle: Text(
                                '${p.produk?.namaProduk ?? '-'} • ${p.kota}\n'
                                '${p.createdAt != null ? DateFormat('d MMM yyyy, HH:mm').format(p.createdAt!) : ''}',
                              ),
                              isThreeLine: true,
                              trailing: Chip(
                                label: Text(p.status, style: const TextStyle(color: Colors.white, fontSize: 12)),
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
                    ),
            ),
          ],
        );
      },
    );
  }

  Widget _filterChip(String value, String label) {
    final selected = _statusFilter == value;
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: ChoiceChip(
        label: Text(label),
        selected: selected,
        onSelected: (_) => setState(() => _statusFilter = value),
      ),
    );
  }
}
