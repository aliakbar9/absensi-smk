import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../services/api_services.dart';
import '../../utils/constants.dart';
import '../../widgets/custom_bottom_nav.dart';
import 'history_detail_page.dart';
import 'student_history_detail_page.dart';

class HistoryPage extends StatefulWidget {
  final String userName;
  const HistoryPage({super.key, required this.userName});

  @override
  State<HistoryPage> createState() => _HistoryPageState();
}

class _HistoryPageState extends State<HistoryPage> {
  List<dynamic> _historyList = [];
  bool _isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchHistory();
  }

  Future<void> _fetchHistory() async {
    setState(() => _isLoading = true);
    try {
      final data = await ApiService.getHistoryGuru();
      if (!mounted) return;
      setState(() {
        _historyList = data;
        _isLoading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF4F7F5),
      body: Column(
        children: [
          _buildHeader(),
          Expanded(
            child: _isLoading
                ? const Center(child: CircularProgressIndicator(color: kPrimaryColor))
                : _historyList.isEmpty
                    ? _buildEmptyState()
                    : RefreshIndicator(
                        onRefresh: _fetchHistory,
                        color: kPrimaryColor,
                        child: ListView.builder(
                          padding: const EdgeInsets.fromLTRB(20, 10, 20, 20),
                          itemCount: _historyList.length,
                          itemBuilder: (context, index) {
                            final item = _historyList[index];
                            return _buildEnhancedHistoryItem(item);
                          },
                        ),
                      ),
          ),
        ],
      ),
      bottomNavigationBar: CustomBottomNav(currentIndex: 1, userName: widget.userName),
    );
  }

  Widget _buildHeader() {
    return Container(
      padding: const EdgeInsets.fromLTRB(25, 55, 10, 25),
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.only(
          bottomLeft: Radius.circular(30),
          bottomRight: Radius.circular(30),
        ),
      ),
      child: Row(
        children: [
          const Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  "Riwayat Presensi",
                  style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800, color: Color(0xFF2E3E5C)),
                ),
                SizedBox(height: 4),
                Text(
                  "Pantau kedisiplinan harian Anda",
                  style: TextStyle(fontSize: 12, color: Colors.grey),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEnhancedHistoryItem(Map<String, dynamic> item) {
    DateTime date = DateTime.parse(item['tanggal']);
    String formattedDate = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(date);
    String tipe = item['tipe'] ?? 'Masuk';
    String jam = item['jam'] ?? '--:--';
    String status = item['status'] ?? 'hadir';

    Color themeColor = kPrimaryColor;
    IconData icon = Icons.login_rounded;
    String label = "Presensi $tipe";

    if (tipe == 'Pulang') {
      themeColor = kSecondaryColor;
      icon = Icons.logout_rounded;
    } else if (status == 'terlambat') {
      themeColor = Colors.redAccent;
      icon = Icons.timer_off_rounded;
      label = "Presensi Masuk (TERLAMBAT)";
    } else if (status == 'sakit') {
      themeColor = Colors.orange;
      icon = Icons.local_hospital_rounded;
      label = "Status: SAKIT";
    } else if (status == 'izin') {
      themeColor = Colors.teal;
      icon = Icons.info_outline_rounded;
      label = "Status: IZIN";
    } else if (tipe == 'Absensi Siswa') {
      themeColor = Colors.deepPurple;
      icon = Icons.assignment_turned_in_rounded;
      label = "Input Absen Siswa";
    }

    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.03), blurRadius: 15, offset: const Offset(0, 5)),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          onTap: () {
            if (tipe == 'Absensi Siswa') {
              Navigator.push(context, MaterialPageRoute(builder: (c) => StudentHistoryDetailPage(absensiId: item['id'])));
            } else {
              Navigator.push(context, MaterialPageRoute(builder: (c) => HistoryDetailPage(data: item)));
            }
          },
          borderRadius: BorderRadius.circular(20),
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Row(
              children: [
                Container(
                  width: 50,
                  height: 50,
                  decoration: BoxDecoration(
                    color: themeColor.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(15),
                  ),
                  child: Icon(icon, color: themeColor, size: 24),
                ),
                const SizedBox(width: 15),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        label,
                        style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14, color: Color(0xFF2E3E5C)),
                      ),
                      const SizedBox(height: 5),
                      Row(
                        children: [
                          Icon(Icons.calendar_month_outlined, size: 12, color: Colors.grey[400]),
                          const SizedBox(width: 4),
                          Text(formattedDate, style: TextStyle(fontSize: 11, color: Colors.grey[600])),
                        ],
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                  decoration: BoxDecoration(
                    color: const Color(0xFFF8F9FA),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Text(
                    jam,
                    style: TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: themeColor),
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.history_toggle_off_rounded, size: 80, color: kPrimaryColor.withValues(alpha: 0.2)),
          const SizedBox(height: 20),
          const Text("Belum ada riwayat", style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C))),
          const SizedBox(height: 5),
          const Text("Riwayat Anda akan tampil di sini", style: TextStyle(fontSize: 13, color: Colors.grey)),
        ],
      ),
    );
  }
}
