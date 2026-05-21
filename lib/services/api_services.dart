import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  static const String baseUrl = "http://192.168.100.14:8000/api";

  // =========================
  // HELPER (Penyederhana)
  // =========================

  static Future<Map<String, dynamic>> _handleMultipartRequest({
    required String url,
    Map<String, String>? fields,
    String? imagePath,
  }) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");

      var request = http.MultipartRequest('POST', Uri.parse(url));
      request.headers.addAll({
        "Authorization": "Bearer $token",
        "Accept": "application/json",
      });

      if (fields != null) request.fields.addAll(fields);
      if (imagePath != null && imagePath.isNotEmpty) {
        request.files.add(await http.MultipartFile.fromPath('foto', imagePath));
      }

      var res = await request.send().timeout(const Duration(seconds: 30));
      var response = await http.Response.fromStream(res);

      if (response.body.isEmpty) return {"success": false, "message": "Server tidak merespon"};
      final decoded = jsonDecode(response.body);

      if (response.statusCode >= 200 && response.statusCode < 300) {
        return decoded;
      }
      return {"success": false, "message": decoded['message'] ?? "Gagal memproses data"};
    } catch (e) {
      return {"success": false, "message": "Koneksi bermasalah: $e"};
    }
  }

  static Future<Map<String, dynamic>> _handleGet(String url) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final res = await http.get(
        Uri.parse(url),
        headers: {"Authorization": "Bearer $token", "Accept": "application/json"},
      ).timeout(const Duration(seconds: 15));
      return jsonDecode(res.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }

  // =========================
  // AUTH & USER
  // =========================

  static Future<Map<String, dynamic>> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse("$baseUrl/login"),
        headers: {"Accept": "application/json", "Content-Type": "application/json"},
        body: jsonEncode({"email": email, "password": password}),
      ).timeout(const Duration(seconds: 10));

      final data = jsonDecode(response.body);
      if (response.statusCode == 200) {
        SharedPreferences prefs = await SharedPreferences.getInstance();
        await prefs.setString("token", data['token']);
        if (data['user'] != null) {
          await prefs.setString("name", data['user']['name']);
          await prefs.setString("role", data['user']['role'] ?? 'guru');
        }
        return {"success": true, "data": data};
      }
      return {"success": false, "message": data['message'] ?? "Login gagal"};
    } catch (e) {
      return {"success": false, "message": "Koneksi Gagal: $e"};
    }
  }

  static Future<Map<String, dynamic>> forgotPassword(String email) async {
    try {
      final response = await http.post(
        Uri.parse("$baseUrl/forgot-password"),
        headers: {"Accept": "application/json", "Content-Type": "application/json"},
        body: jsonEncode({"email": email}),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": "Koneksi Gagal"};
    }
  }

  static Future<Map<String, dynamic>> resetPassword(String email, String password, String confirmPassword) async {
    try {
      final response = await http.post(
        Uri.parse("$baseUrl/reset-password"),
        headers: {"Accept": "application/json", "Content-Type": "application/json"},
        body: jsonEncode({
          "email": email,
          "password": password,
          "password_confirmation": confirmPassword,
        }),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": "Koneksi Gagal"};
    }
  }

  static Future<Map<String, dynamic>> getUserProfile() => _handleGet("$baseUrl/user");

  static Future<Map<String, dynamic>> updateProfile(String name, String noHp) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final res = await http.post(
        Uri.parse("$baseUrl/user/update-profile"),
        headers: {"Authorization": "Bearer $token", "Accept": "application/json", "Content-Type": "application/json"},
        body: jsonEncode({"name": name, "no_hp": noHp}),
      );
      return jsonDecode(res.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }

  static Future<Map<String, dynamic>> updateProfilePhoto(String imagePath) =>
      _handleMultipartRequest(url: "$baseUrl/user/update-photo", imagePath: imagePath);

  // =========================
  // GURU (ABSENSI)
  // =========================

  static Future<Map<String, dynamic>> getPresensiConfig() => _handleGet("$baseUrl/presensi-guru/config");

  static Future<Map<String, dynamic>> submitPresensiGuru({
    required String status, String? latitude, String? longitude, String? keterangan, String? imagePath,
  }) => _handleMultipartRequest(
    url: "$baseUrl/presensi-guru",
    imagePath: imagePath,
    fields: {
      "status": status,
      "latitude": latitude ?? "",
      "longitude": longitude ?? "",
      "keterangan": keterangan ?? "",
    },
  );

  static Future<Map<String, dynamic>> submitPulangGuru({
    required String latitude, required String longitude, String? imagePath,
  }) => _handleMultipartRequest(
    url: "$baseUrl/presensi-guru/pulang",
    imagePath: imagePath,
    fields: {"latitude": latitude, "longitude": longitude},
  );

  static Future<Map<String, dynamic>> submitIzin({
    required String status, required String keterangan, required String imagePath,
  }) => _handleMultipartRequest(
    url: "$baseUrl/presensi-guru",
    imagePath: imagePath,
    fields: {"status": status, "keterangan": keterangan},
  );

  static Future<List<dynamic>> getHistoryGuru() async {
    final res = await _handleGet("$baseUrl/history-guru");
    return res['data'] ?? [];
  }

  // =========================
  // SISWA API
  // =========================

  static Future<List<dynamic>> getJurusan() async {
    final res = await _handleGet("$baseUrl/jurusan");
    return res['data'] ?? [];
  }

  static Future<List<dynamic>> getKelas(int jurusanId) async {
    final res = await _handleGet("$baseUrl/kelas/$jurusanId");
    return res['data'] ?? [];
  }

  static Future<List<dynamic>> getMapel() async {
    final res = await _handleGet("$baseUrl/mapel");
    return res['data'] ?? [];
  }

  static Future<List<dynamic>> getSiswa(int kelasId, int jurusanId) async {
    final res = await _handleGet("$baseUrl/siswa?kelas_id=$kelasId&jurusan_id=$jurusanId");
    return res['data'] ?? [];
  }

  static Future<Map<String, dynamic>> submitAbsensiSiswa({
    required int jurusanId,
    required int kelasId,
    required int mapelId,
    required List<Map<String, dynamic>> absensi,
  }) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final response = await http.post(
        Uri.parse("$baseUrl/absensi"),
        headers: {
          "Authorization": "Bearer $token",
          "Accept": "application/json",
          "Content-Type": "application/json"
        },
        body: jsonEncode({
          "jurusan_id": jurusanId,
          "kelas_id": kelasId,
          "mata_pelajaran_id": mapelId,
          "siswa": absensi,
        }),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }

  static Future<Map<String, dynamic>> getAbsensiDetail(int id) => _handleGet("$baseUrl/absensi/$id");

  // =========================
  // ADMIN API
  // =========================

  static Future<Map<String, dynamic>> getAdminStats() => _handleGet("$baseUrl/admin/stats");

  static Future<Map<String, dynamic>> updateSettings(Map<String, dynamic> settings) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final response = await http.post(
        Uri.parse("$baseUrl/admin/update-setting"),
        headers: {
          "Authorization": "Bearer $token",
          "Accept": "application/json",
          "Content-Type": "application/json"
        },
        body: jsonEncode(settings),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }

  static Future<List<dynamic>> getAllSiswa() async {
    final res = await _handleGet("$baseUrl/siswa");
    return res['data'] ?? [];
  }

  static Future<List<dynamic>> getHolidays() async {
    final res = await _handleGet("$baseUrl/admin/holidays");
    return res['data'] ?? [];
  }

  static Future<Map<String, dynamic>> addHoliday(Map<String, dynamic> data) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final response = await http.post(
        Uri.parse("$baseUrl/admin/holidays"),
        headers: {
          "Authorization": "Bearer $token",
          "Accept": "application/json",
          "Content-Type": "application/json"
        },
        body: jsonEncode(data),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }

  static Future<Map<String, dynamic>> deleteHoliday(int id) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString("token");
      final res = await http.delete(
        Uri.parse("$baseUrl/admin/holidays/$id"),
        headers: {"Authorization": "Bearer $token", "Accept": "application/json"},
      );
      return jsonDecode(res.body);
    } catch (e) {
      return {"success": false, "message": e.toString()};
    }
  }
}