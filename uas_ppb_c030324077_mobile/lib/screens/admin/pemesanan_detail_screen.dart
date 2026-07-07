import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../models/pemesanan.dart';
import '../../providers/pemesanan_provider.dart';

class PemesananDetailScreen extends StatefulWidget {
  final Pemesanan pemesanan;

  const PemesananDetailScreen({super.key, required this.pemesanan});

  @override
  State<PemesananDetailScreen> createState() => _PemesananDetailScreenState();
}

class _PemesananDetailScreenState extends State<PemesananDetailScreen> {
  late String _status;
  bool _saving = false;

  static const _statusOptions = ['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

  @override
  void initState() {
    super.initState();
    _status = widget.pemesanan.status;
  }

  Future<void> _saveStatus() async {
    setState(() => _saving = true);
    try {
      await context.read<PemesananProvider>().updateStatus(widget.pemesanan.id, _status);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Status pesanan berhasil diperbarui')),
      );
      Navigator.of(context).pop();
    } catch (_) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Gagal memperbarui status')),
      );
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  Widget _row(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 130,
            child: Text(label, style: const TextStyle(color: Colors.black54)),
          ),
          Expanded(child: Text(value)),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final p = widget.pemesanan;
    return Scaffold(
      appBar: AppBar(title: const Text('Detail Pesanan')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Card(
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _row('Nama Lengkap', p.namaLengkap),
                    _row('Email', p.email),
                    _row('No. Handphone', p.noHandphone),
                    _row('Alamat Lengkap', p.alamatLengkap),
                    _row('Kota', p.kota),
                    _row('Kode Pos', p.kodePos),
                    _row('Produk', '${p.produk?.namaProduk ?? '-'} (${p.produk?.kodeProduk ?? '-'})'),
                    _row(
                      'Tanggal Pesan',
                      p.createdAt != null ? DateFormat('d MMM yyyy, HH:mm').format(p.createdAt!) : '-',
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 20),
            const Text('Ubah Status', style: TextStyle(fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            DropdownButtonFormField<String>(
              value: _status,
              decoration: const InputDecoration(border: OutlineInputBorder()),
              items: _statusOptions
                  .map((s) => DropdownMenuItem(value: s, child: Text(s.toUpperCase())))
                  .toList(),
              onChanged: (value) => setState(() => _status = value!),
            ),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: _saving ? null : _saveStatus,
              style: ElevatedButton.styleFrom(padding: const EdgeInsets.symmetric(vertical: 14)),
              child: _saving
                  ? const SizedBox(
                      height: 20, width: 20,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Text('Simpan'),
            ),
          ],
        ),
      ),
    );
  }
}
