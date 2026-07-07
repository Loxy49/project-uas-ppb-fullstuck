import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../models/produk.dart';
import '../../providers/produk_provider.dart';
import '../../providers/pemesanan_provider.dart';
import '../../providers/auth_provider.dart';
import '../admin/login_screen.dart';
import '../admin/admin_home_screen.dart';
import '../customer/login_screen.dart';
import '../customer/register_screen.dart';
import '../customer/riwayat_screen.dart';
import 'pemesanan_success_screen.dart';

class PemesananFormScreen extends StatefulWidget {
  const PemesananFormScreen({super.key});

  @override
  State<PemesananFormScreen> createState() => _PemesananFormScreenState();
}

class _PemesananFormScreenState extends State<PemesananFormScreen> {
  final _formKey = GlobalKey<FormState>();

  final _namaController = TextEditingController();
  final _emailController = TextEditingController();
  final _hpController = TextEditingController();
  final _alamatController = TextEditingController();
  final _kotaController = TextEditingController();
  final _kodePosController = TextEditingController();

  Produk? _selectedProduk;
  bool _prefilled = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) async {
      context.read<ProdukProvider>().fetchProduks();
      await context.read<AuthProvider>().tryAutoLogin();
      _maybePrefill();
    });
  }

  void _maybePrefill() {
    if (_prefilled) return;
    final user = context.read<AuthProvider>().user;
    if (user != null && !user.isAdmin) {
      _namaController.text = user.name;
      _emailController.text = user.email;
      _prefilled = true;
    }
  }

  @override
  void dispose() {
    _namaController.dispose();
    _emailController.dispose();
    _hpController.dispose();
    _alamatController.dispose();
    _kotaController.dispose();
    _kodePosController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedProduk == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Pilih kode produk terlebih dahulu')),
      );
      return;
    }

    final provider = context.read<PemesananProvider>();
    final success = await provider.submitPemesanan(
      produkId: _selectedProduk!.id,
      namaLengkap: _namaController.text.trim(),
      email: _emailController.text.trim(),
      noHandphone: _hpController.text.trim(),
      alamatLengkap: _alamatController.text.trim(),
      kota: _kotaController.text.trim(),
      kodePos: _kodePosController.text.trim(),
    );

    if (!mounted) return;

    if (success) {
      Navigator.of(context).pushReplacement(
        MaterialPageRoute(
          builder: (_) => PemesananSuccessScreen(
            namaLengkap: _namaController.text.trim(),
            namaProduk: _selectedProduk!.namaProduk,
          ),
        ),
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(provider.errorMessage ?? 'Terjadi kesalahan')),
      );
    }
  }

  Future<void> _logout() async {
    await context.read<AuthProvider>().logout();
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(content: Text('Berhasil logout')),
    );
  }

  List<Widget> _buildActions(AuthProvider auth) {
    if (auth.isLoggedIn && !auth.user!.isAdmin) {
      // Pelanggan sedang login
      return [
        IconButton(
          icon: const Icon(Icons.receipt_long_outlined),
          tooltip: 'Riwayat Pesanan',
          onPressed: () {
            Navigator.of(context).push(
              MaterialPageRoute(builder: (_) => const RiwayatScreen()),
            );
          },
        ),
        PopupMenuButton<String>(
          icon: const Icon(Icons.account_circle_outlined),
          onSelected: (value) {
            if (value == 'logout') _logout();
          },
          itemBuilder: (context) => [
            PopupMenuItem(
              enabled: false,
              child: Text('Halo, ${auth.user!.name}', style: const TextStyle(fontWeight: FontWeight.bold)),
            ),
            const PopupMenuItem(value: 'logout', child: Text('Logout')),
          ],
        ),
      ];
    }

    // Belum login (tamu)
    return [
      PopupMenuButton<String>(
        icon: const Icon(Icons.person_outline),
        tooltip: 'Akun',
        onSelected: (value) {
          if (value == 'login') {
            Navigator.of(context).push(MaterialPageRoute(builder: (_) => const CustomerLoginScreen()));
          } else if (value == 'register') {
            Navigator.of(context).push(MaterialPageRoute(builder: (_) => const RegisterScreen()));
          } else if (value == 'admin') {
            Navigator.of(context).push(MaterialPageRoute(builder: (_) => const LoginScreen()));
          }
        },
        itemBuilder: (context) => [
          const PopupMenuItem(value: 'login', child: Text('Masuk Akun')),
          const PopupMenuItem(value: 'register', child: Text('Daftar Akun')),
          const PopupMenuDivider(),
          const PopupMenuItem(value: 'admin', child: Text('Login Admin')),
        ],
      ),
    ];
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Pesan Produk'),
        actions: _buildActions(context.watch<AuthProvider>()),
      ),
      body: Consumer<ProdukProvider>(
        builder: (context, produkProvider, _) {
          if (produkProvider.loading) {
            return const Center(child: CircularProgressIndicator());
          }
          if (produkProvider.errorMessage != null) {
            return Center(child: Text(produkProvider.errorMessage!));
          }

          return SingleChildScrollView(
            padding: const EdgeInsets.all(16),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  _buildField(_namaController, 'Nama Lengkap*'),
                  _buildField(_emailController, 'Email*', keyboardType: TextInputType.emailAddress),
                  _buildField(_hpController, 'Nomor Handphone*', keyboardType: TextInputType.phone),
                  _buildField(_alamatController, 'Alamat Lengkap*', maxLines: 2),
                  Row(
                    children: [
                      Expanded(child: _buildField(_kotaController, 'Kota*')),
                      const SizedBox(width: 12),
                      Expanded(child: _buildField(_kodePosController, 'Kode Pos*')),
                    ],
                  ),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<Produk>(
                    value: _selectedProduk,
                    decoration: const InputDecoration(
                      labelText: 'Kode Produk*',
                    ),
                    items: produkProvider.produks
                        .map((p) => DropdownMenuItem(value: p, child: Text(p.displayLabel)))
                        .toList(),
                    onChanged: (value) => setState(() => _selectedProduk = value),
                    validator: (value) => value == null ? 'Pilih produk' : null,
                  ),
                  const SizedBox(height: 24),
                  Consumer<PemesananProvider>(
                    builder: (context, pemesananProvider, _) {
                      return ElevatedButton(
                        onPressed: pemesananProvider.submitting ? null : _submit,
                        child: pemesananProvider.submitting
                            ? const SizedBox(
                                height: 20, width: 20,
                                child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                              )
                            : const Text('Pesan Sekarang'),
                      );
                    },
                  ),
                  if (!(context.watch<AuthProvider>().isLoggedIn))
                    Padding(
                      padding: const EdgeInsets.only(top: 12),
                      child: Center(
                        child: TextButton(
                          onPressed: () {
                            Navigator.of(context).push(
                              MaterialPageRoute(builder: (_) => const CustomerLoginScreen()),
                            );
                          },
                          child: const Text('Punya akun? Masuk supaya pesananmu tercatat'),
                        ),
                      ),
                    ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildField(TextEditingController controller, String label,
      {TextInputType? keyboardType, int maxLines = 1}) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: TextFormField(
        controller: controller,
        keyboardType: keyboardType,
        maxLines: maxLines,
        decoration: InputDecoration(labelText: label),
        validator: (value) => (value == null || value.trim().isEmpty) ? '$label wajib diisi' : null,
      ),
    );
  }
}

