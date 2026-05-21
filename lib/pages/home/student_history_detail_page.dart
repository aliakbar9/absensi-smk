import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../services/api_services.dart';
import '../../utils/constants.dart';

class StudentHistoryDetailPage extends StatefulWidget {
  final int absensiId;
  const StudentHistoryDetailPage({super.key, required this.absensiId});

  @override
  State<StudentHistoryDetailPage> createState() => _StudentHistoryDetailPageState();
}

class _StudentHistoryDetailPageState extends State<StudentHistoryDetailPage> {
  Map<String, dynamic>? _data;
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchDetail();
  }

  Future<void> _fetchDetail() async {
    final res = await ApiService.getAbsensiDetail(widget.absensiId);
    if (mounted) {
      setState(() {
        if (res['success'] == true) {
          _data = res['data'];
        }
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (_data == null) return const Scaffold(body: Center(child: Text("Data tidak ditemukan")));

    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        title: const Text("Detail Absensi", style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: kPrimaryColor,
        iconTheme: const IconThemeData(color: Colors.white),
        elevation: 0,
      ),
      body: Column(
        children: [
          _buildHeaderCard(),
          _buildSummaryCard(),
          const Padding(
            padding: EdgeInsets.symmetric(horizontal: 20, vertical: 10),
            child: Row(
              children: [
                Icon(Icons.people, size: 20, color: Colors.grey),
                SizedBox(width: 8),
                Text("Daftar Siswa", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
              ],
            ),
          ),
          Expanded(
            child: ListView.builder(
              padding: const EdgeInsets.symmetric(horizontal: 20),
              itemCount: (_data!['details'] as List).length,
              itemBuilder: (context, index) {
                final detail = _data!['details'][index];
                return _buildStudentItem(detail, index + 1);
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildHeaderCard() {
    DateTime date = DateTime.parse(_data!['tanggal'] ?? DateTime.now().toString());
    String formattedDate = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(date);

    // Pastikan mengambil field yang benar dari relasi mata_pelajaran
    String mapel = _data!['mata_pelajaran']?['nama_mata_pelajaran'] ?? '-';
    String guru = _data!['user']?['name'] ?? '-';
    String kelas = _data!['kelas']?['nama_kelas'] ?? '-';

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: const BoxDecoration(
        color: kPrimaryColor,
        borderRadius: BorderRadius.only(bottomLeft: Radius.circular(30), bottomRight: Radius.circular(30)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(mapel, style: const TextStyle(color: Colors.white, fontSize: 20, fontWeight: FontWeight.bold)),
          const SizedBox(height: 10),
          _buildInfoRow(Icons.person, "Guru: $guru"),
          _buildInfoRow(Icons.class_, "Kelas: $kelas"),
          _buildInfoRow(Icons.calendar_today, formattedDate),
        ],
      ),
    );
  }

  Widget _buildInfoRow(IconData icon, String text) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 4),
      child: Row(
        children: [
          Icon(icon, color: Colors.white70, size: 14),
          const SizedBox(width: 8),
          Text(text, style: const TextStyle(color: Colors.white70, fontSize: 13)),
        ],
      ),
    );
  }

  Widget _buildSummaryCard() {
    final details = _data!['details'] as List;
    int h = details.where((e) => e['status'] == 'hadir').length;
    int i = details.where((e) => e['status'] == 'izin').length;
    int s = details.where((e) => e['status'] == 'sakit').length;
    int a = details.where((e) => e['status'] == 'alfa').length;

    return Container(
      margin: const EdgeInsets.all(20),
      padding: const EdgeInsets.all(15),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10)],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          _buildSummaryItem("Hadir", h, Colors.green),
          _buildSummaryItem("Izin", i, Colors.blue),
          _buildSummaryItem("Sakit", s, Colors.orange),
          _buildSummaryItem("Alfa", a, Colors.red),
        ],
      ),
    );
  }

  Widget _buildSummaryItem(String label, int count, Color color) {
    return Column(
      children: [
        Text(count.toString(), style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: color)),
        Text(label, style: const TextStyle(fontSize: 11, color: Colors.grey)),
      ],
    );
  }

  Widget _buildStudentItem(Map<String, dynamic> detail, int no) {
    String status = (detail['status'] ?? 'hadir').toLowerCase();
    Color color;
    if (status == 'hadir') {
      color = Colors.green;
    } else if (status == 'izin') {
      color = Colors.blue;
    } else if (status == 'sakit') {
      color = Colors.orange;
    } else {
      color = Colors.red;
    }

    // AMBIL NAMA SISWA (Pengecekan Ganda)
    String nama = detail['siswa']?['nama'] ?? detail['siswa']?['nama_siswa'] ?? 'Siswa Tidak Diketahui';

    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(10),
        border: Border.all(color: Colors.grey[200]!),
      ),
      child: Row(
        children: [
          CircleAvatar(
            radius: 12,
            backgroundColor: kPrimaryColor.withValues(alpha: 0.1),
            child: Text(no.toString(), style: const TextStyle(fontSize: 10, color: kPrimaryColor)),
          ),
          const SizedBox(width: 12),
          Expanded(child: Text(nama, style: const TextStyle(fontWeight: FontWeight.w500, fontSize: 13))),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
            decoration: BoxDecoration(color: color.withValues(alpha: 0.1), borderRadius: BorderRadius.circular(12)),
            child: Text(status.toUpperCase(), style: TextStyle(color: color, fontSize: 9, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
    );
  }
}
