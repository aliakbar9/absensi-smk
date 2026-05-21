import 'package:flutter/material.dart';
import '../../services/api_services.dart';
import '../auth/login_page.dart';

import 'siswa_management_page.dart';

class AdminDashboard extends StatefulWidget {
  final String userName;
  const AdminDashboard({super.key, required this.userName});

  @override
  State<AdminDashboard> createState() => _AdminDashboardState();
}

class _AdminDashboardState extends State<AdminDashboard> {
  Map<String, dynamic> stats = {
    'total_siswa': '0',
    'total_guru': '0',
    'guru_hadir': '0',
    'guru_izin': '0',
    'is_holiday': false,
    'holiday_name': null,
  };
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchStats();
  }

  Future<void> _fetchStats() async {
    final res = await ApiService.getAdminStats();
    if (mounted && res['success'] == true) {
      setState(() {
        stats = {
          'total_siswa': res['data']['total_siswa'].toString(),
          'total_guru': res['data']['total_guru'].toString(),
          'guru_hadir': res['data']['guru_hadir'].toString(),
          'guru_izin': res['data']['guru_izin'].toString(),
          'is_holiday': res['data']['is_holiday'] ?? false,
          'holiday_name': res['data']['holiday_name'],
        };
        isLoading = false;
      });
    } else {
      if (mounted) setState(() => isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F5F5),
      appBar: AppBar(
        title: const Text("Admin Dashboard", style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: const Color(0xFF4C9F38),
        foregroundColor: Colors.white,
        elevation: 0,
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () {
              setState(() => isLoading = true);
              _fetchStats();
            },
          ),
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () {
              Navigator.pushAndRemoveUntil(
                context,
                MaterialPageRoute(builder: (context) => const LoginPage()),
                (route) => false,
              );
            },
          )
        ],
      ),
      body: RefreshIndicator(
        onRefresh: _fetchStats,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          physics: const AlwaysScrollableScrollPhysics(),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildHeader(),
              const SizedBox(height: 25),
              const Text(
                "Statistik Kehadiran Guru Hari Ini",
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C)),
              ),
              const SizedBox(height: 15),
              isLoading 
                ? const Center(child: CircularProgressIndicator())
                : GridView.count(
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
                    crossAxisCount: 2,
                    crossAxisSpacing: 15,
                    mainAxisSpacing: 15,
                    childAspectRatio: 1.3,
                    children: [
                      _buildStatCard("Total Siswa", stats['total_siswa'], Icons.people, Colors.blue),
                      _buildStatCard("Total Guru", stats['total_guru'], Icons.school, Colors.orange),
                      _buildStatCard("Guru Hadir", stats['guru_hadir'], Icons.check_circle, Colors.green),
                      _buildStatCard("Guru Izin/Sakit", stats['guru_izin'], Icons.info, Colors.red),
                    ],
                  ),
              const SizedBox(height: 30),
              const Text(
                "Menu Manajemen Data",
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C)),
              ),
              const SizedBox(height: 10),
              _buildMenuTile(Icons.assignment_ind_rounded, "Laporan Presensi Guru", () {}),
              _buildMenuTile(Icons.person_search_rounded, "Manajemen Siswa", () {
                Navigator.push(
                  context,
                  MaterialPageRoute(builder: (context) => const SiswaManagementPage()),
                );
              }),
              _buildMenuTile(Icons.school_rounded, "Manajemen Mata Pelajaran", () {}),
              _buildMenuTile(Icons.settings_suggest_rounded, "Pengaturan Lokasi & Jam", () {}),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildHeader() {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 15, offset: const Offset(0, 5))
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(2),
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              border: Border.all(color: const Color(0xFF4C9F38), width: 2),
            ),
            child: const CircleAvatar(
              radius: 25,
              backgroundColor: Color(0xFFE8F5E9),
              child: Icon(Icons.admin_panel_settings, color: Color(0xFF4C9F38), size: 30),
            ),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("Administrator,", style: TextStyle(color: Colors.grey, fontSize: 12)),
                Text(
                  widget.userName.isNotEmpty ? widget.userName : "Admin SMK",
                  style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C)),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatCard(String title, String value, IconData icon, Color color) {
    return Container(
      padding: const EdgeInsets.all(15),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(color: color.withValues(alpha: 0.1), blurRadius: 10, offset: const Offset(0, 4))
        ],
        border: Border(left: BorderSide(color: color, width: 5)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(icon, color: color, size: 28),
          const SizedBox(height: 8),
          Text(value, style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: color)),
          Text(title, style: const TextStyle(fontSize: 11, color: Colors.black54, fontWeight: FontWeight.w500)),
        ],
      ),
    );
  }

  Widget _buildMenuTile(IconData icon, String title, VoidCallback onTap) {
    return Card(
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(color: Colors.grey.withValues(alpha: 0.1)),
      ),
      child: ListTile(
        contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 5),
        leading: Container(
          padding: const EdgeInsets.all(10),
          decoration: BoxDecoration(
            color: const Color(0xFF4C9F38).withValues(alpha: 0.1),
            borderRadius: BorderRadius.circular(10),
          ),
          child: Icon(icon, color: const Color(0xFF4C9F38), size: 24),
        ),
        title: Text(title, style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C), fontSize: 14)),
        trailing: const Icon(Icons.arrow_forward_ios_rounded, size: 16, color: Colors.grey),
        onTap: onTap,
      ),
    );
  }
}
