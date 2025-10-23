class AnggotaModel {
  final String nama_lengkap;
  final String hubungan;
  final String tanggal_lahir;
  final String? telepon;
  final String? email;
  final String? nik;
  final String? fotoProfil;

  AnggotaModel({
    required this.nama_lengkap,
    required this.hubungan,
    required this.tanggal_lahir,
    this.telepon,
    this.email,
    this.nik,
    this.fotoProfil,
  });

  factory AnggotaModel.fromJson(Map<String, dynamic> json) {
    return AnggotaModel(
      nama_lengkap: json['nama_lengkap'] as String,
      hubungan: json['hubungan'] as String,
      tanggal_lahir: json['tanggal_lahir'] as String,
      telepon: json['telepon'] as String?,
      email: json['email'] as String?,
      nik: json['nik'] as String?,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'nama_lengkap': nama_lengkap,
      'hubungan': hubungan,
      'tanggal_lahir': tanggal_lahir,
      'telepon': telepon,
      'email': email,
      'nik': nik,
    };
  }
}
