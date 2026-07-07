class UserModel {
  final int id;
  final String name;
  final String email;
  final String role;

  UserModel({required this.id, required this.name, required this.email, this.role = 'pelanggan'});

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      role: json['role'] ?? 'pelanggan',
    );
  }

  bool get isAdmin => role == 'admin';
}
