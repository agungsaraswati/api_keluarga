class AnggotaKeluarga {
  final String nama;
  final String namaLengkap;
  final String hubungan;
  final String tanggalLahir;
  final String fotoProfil;
  final String telepon;
  final String email;
  final String? nik;

  AnggotaKeluarga({
    required this.nama,
    required this.namaLengkap,
    required this.hubungan,
    required this.tanggalLahir,
    required this.fotoProfil,
    required this.telepon,
    required this.email,
    this.nik,
  });
}
