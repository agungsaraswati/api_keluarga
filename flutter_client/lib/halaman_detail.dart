import 'package:flutter/material.dart';
import 'anggota_keluarga.dart';

class HalamanDetail extends StatelessWidget {
  final AnggotaKeluarga anggota;

  const HalamanDetail({super.key, required this.anggota});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Detail ${anggota.hubungan}'),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: CircleAvatar(
                radius: 60,
                backgroundImage: anggota.fotoProfil.startsWith('http')
                    ? NetworkImage(anggota.fotoProfil) as ImageProvider
                    : AssetImage(anggota.fotoProfil),
                backgroundColor: Colors.grey[300],
              ),
            ),
            const SizedBox(height: 20),
            _buildDetailItem('Nama', anggota.nama),
            _buildDetailItem('Nama Lengkap', anggota.namaLengkap),
            _buildDetailItem('Hubungan', anggota.hubungan),
            _buildDetailItem('Tanggal Lahir', anggota.tanggalLahir),
            _buildDetailItem('Telepon', anggota.telepon),
            _buildDetailItem('Email', anggota.email),
            if (anggota.nik != null) _buildDetailItem('NIK', anggota.nik!),
          ],
        ),
      ),
    );
  }

  Widget _buildDetailItem(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: const TextStyle(
              fontSize: 14,
              color: Colors.grey,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            value,
            style: const TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.bold,
            ),
          ),
          const Divider(),
        ],
      ),
    );
  }
}
