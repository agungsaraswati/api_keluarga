import 'dart:convert';
import 'dart:async';
import 'package:http/http.dart' as http;
import 'package:crypto/crypto.dart' as crypto; // <-- TAMBAHKAN IMPORT INI
import '../models/anggota_model.dart';

class AnggotaService {
  // Set your Laravel API base URL here. Example: http://10.0.2.2:8000/api
  // For Android emulator use 10.0.2.2, for iOS simulator use localhost, or replace with your real IP/domain.
  final String baseUrl;
  final List<String> fallbackHosts;

  AnggotaService({required this.baseUrl, this.fallbackHosts = const []});

  // --- KUNCI RAHASIA (SESUAI SLIDE) ---
  final String _apiKey =
      "ZMNBUSJUCjyNjRPK3A3oYXDUFPrgLuWoKqQvXcEWPx6Q8KzhIgbzcjW7btWvr8L7";
  final String _hashKey = "R4h4s14";

  // --- Helper pribadi untuk membuat signature ---
  String _createSignature(String kriteria) {
    // Normalisasi: lowercase dan trim supaya 'Ibu','ibu','IBU' menghasilkan hash sama
    String normalized = kriteria.trim().toLowerCase();
    // 1. Gabungkan Kriteria + HashKey
    String stringToSign = normalized + _hashKey;

    // 2. Ubah string menjadi bytes
    var bytes = utf8.encode(stringToSign);

    // 3. Lakukan hash sha256
    var digest = crypto.sha256.convert(bytes);

    // 4. Convert ke Hex dan UpperCase
    String hexHash = digest.toString().toUpperCase();

    return hexHash;
  }

  Future<List<AnggotaModel>> fetchAnggota() async {
    // Build list of endpoints to try (primary then fallbacks)
    final candidates = <String>[];
    final primary = baseUrl.endsWith('/')
        ? baseUrl.substring(0, baseUrl.length - 1)
        : baseUrl;
    candidates.add(primary);
    for (final fb in fallbackHosts) {
      final f = fb.endsWith('/') ? fb.substring(0, fb.length - 1) : fb;
      if (!candidates.contains(f)) candidates.add(f);
    }

    Exception? lastError;
    for (final endpoint in candidates) {
      // FUNGSI LAMA INI MENGGUNAKAN PATH /keluarga (index)
      // (Asumsi /anggota adalah /keluarga)
      final uri = Uri.parse('$endpoint/keluarga');
      print('AnggotaService: trying GET $uri');
      try {
        final response =
            await http.get(uri).timeout(const Duration(seconds: 30));

        print('AnggotaService: status=${response.statusCode} for $uri');
        final bodySnippet = response.body.length > 200
            ? '${response.body.substring(0, 200)}...'
            : response.body;
        print('AnggotaService: bodySnippet=$bodySnippet');

        if (response.statusCode == 200) {
          final data = json.decode(response.body);
          final List items = data is List ? data : (data['data'] ?? []);
          return items.map((e) => AnggotaModel.fromJson(e)).toList();
        } else {
          lastError = Exception(
            'Failed to load anggota: ${response.statusCode} - $bodySnippet',
          );
          // try next candidate
        }
      } on TimeoutException catch (e) {
        lastError = Exception(
          'Request to $uri timed out after 30s. ${e.message ?? ''}',
        );
        // try next candidate
      } on Exception catch (e) {
        lastError = Exception('Request to $uri failed: ${e.toString()}');
        // try next candidate
      }
    }

    // If we get here, all candidates failed
    throw lastError ?? Exception('Unknown error fetching anggota');
  }

  // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
  // +++ FUNGSI BARU (POST DENGAN SIGNING) DITAMBAHKAN DI SINI +++
  // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

  /**
   * Mengambil data keluarga berdasarkan kriteria dengan API-KEY dan signing.
   */
  Future<List<AnggotaModel>> fetchKeluargaWithSigning(String kriteria) async {
    // --- 1. Siapkan data request ---
    String hashcode = _createSignature(kriteria);

    Map<String, String> headers = {
      'Content-Type': 'application/json; charset=UTF-8',
      'Accept': 'application/json',
      'API-KEY': _apiKey, // Ambil dari konstanta di atas
    };

    Map<String, String> body = {
      'Kriteria': kriteria,
      'hashcode': hashcode,
    };

    // --- 2. Ambil logic kandidat URL dari fungsi fetchAnggota ---
    final candidates = <String>[];
    final primary = baseUrl.endsWith('/')
        ? baseUrl.substring(0, baseUrl.length - 1)
        : baseUrl;
    candidates.add(primary);
    for (final fb in fallbackHosts) {
      final f = fb.endsWith('/') ? fb.substring(0, fb.length - 1) : fb;
      if (!candidates.contains(f)) candidates.add(f);
    }

    Exception? lastError;
    // --- 3. Loop mencoba semua host ---
    for (final endpoint in candidates) {
      // GANTI PATH ke endpoint baru Anda di Laravel
      final uri = Uri.parse('$endpoint/keluarga/get-data');

      print('AnggotaService (Signing): trying POST $uri');
      print('AnggotaService (Signing): body=${jsonEncode(body)}');

      try {
        final response = await http
            .post(
              // <-- UBAH KE POST
              uri,
              headers: headers,
              body: jsonEncode(body), // <-- Kirim headers dan body
            )
            .timeout(const Duration(seconds: 30));

        print(
            'AnggotaService (Signing): status=${response.statusCode} for $uri');
        final bodySnippet = response.body.length > 200
            ? '${response.body.substring(0, 200)}...'
            : response.body;
        print('AnggotaService (Signing): bodySnippet=$bodySnippet');

        // --- 4. Proses Respon ---
        if (response.statusCode == 200) {
          // 200: Sukses
          final data = json.decode(response.body);
          // Respon Laravel Anda: {'message': '...', 'data': [...]}
          final List items = data['data'] ?? [];
          return items.map((e) => AnggotaModel.fromJson(e)).toList();
        } else if (response.statusCode == 403) {
          // 403: API-KEY salah
          lastError = Exception(
              'Autentikasi Gagal (403): API-KEY salah. Cek di service.');
          // Jika 403, tidak perlu coba host lain. Errornya pasti sama.
          break;
        } else if (response.statusCode == 402) {
          // 402: Hashcode salah
          lastError = Exception(
              'Validasi Gagal (402): Hashcode salah. Cek logic signing.');
          // Jika 402, tidak perlu coba host lain. Errornya pasti sama.
          break;
        } else {
          // Error server lainnya
          lastError = Exception(
            'Gagal memuat data: ${response.statusCode} - $bodySnippet',
          );
          // Coba host selanjutnya
        }
      } on TimeoutException catch (e) {
        lastError = Exception(
          'Request ke $uri timeout (30s). ${e.message ?? ''}',
        );
        // Coba host selanjutnya
      } on Exception catch (e) {
        lastError = Exception('Request ke $uri gagal: ${e.toString()}');
        // Coba host selanjutnya
      }
    }

    // 5. Gagal setelah mencoba semua kandidat
    throw lastError ?? Exception('Unknown error fetching data with signing');
  }
}
