import 'package:flutter/material.dart';
import '../../services/api_services.dart';
import '../../widgets/custom_bottom_nav.dart';
import '../home/history_page.dart';

class PresensiSiswaList extends StatefulWidget {
  final String userName;
  final String mapel;
  final int mapelId;
  final int kelasId;
  final int jurusanId;
  final String pengajar;

  const PresensiSiswaList({
    super.key, 
    required this.userName, 
    required this.mapel, 
    required this.mapelId,
    required this.kelasId,
    required this.jurusanId,
    required this.pengajar
  });

  @override
  State<PresensiSiswaList> createState() => _PresensiSiswaListState();
}

class _PresensiSiswaListState extends State<PresensiSiswaList> {
  List<dynamic> siswaList = [];
  Map<int, String> attendance = {}; 
  bool isLoading = true;
  bool isSaving = false;

  @override
  void initState() {
    super.initState();
    _fetchSiswa();
  }

  Future<void> _fetchSiswa() async {
    final data = await ApiService.getSiswa(widget.kelasId, widget.jurusanId);
    if (mounted) {
      setState(() {
        siswaList = data;
        // Default set semua hadir untuk mempercepat input
        for (var s in data) {
          attendance[s['id']] = 'H';
        }
        isLoading = false;
      });
    }
  }

  Future<void> _saveAbsensi() async {
    if (isSaving) return;
    
    setState(() => isSaving = true);
    final Map<String, String> statusMap = {'H': 'hadir', 'I': 'izin', 'S': 'sakit', 'A': 'alfa'};
    List<Map<String, dynamic>> dataAbsensi = attendance.entries.map((e) => {
      "siswa_id": e.key, 
      "status": statusMap[e.value] ?? 'hadir'
    }).toList();

    final res = await ApiService.submitAbsensiSiswa(
      jurusanId: widget.jurusanId,
      kelasId: widget.kelasId,
      mapelId: widget.mapelId,
      absensi: dataAbsensi
    );

    setState(() => isSaving = false);
    
    if (mounted) {
      if (res['success'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Berhasil! Data absensi telah tersimpan."), backgroundColor: Colors.green)
        );
        Navigator.pushAndRemoveUntil(
          context, 
          MaterialPageRoute(builder: (c) => HistoryPage(userName: widget.userName)), 
          (route) => route.isFirst
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Gagal: ${res['message']}"), backgroundColor: Colors.red)
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    final primaryColor = const Color(0xFF4C9F38);
    
    return Scaffold(
      backgroundColor: const Color(0xFFF8F9FA),
      appBar: AppBar(
        title: const Text("Presensi Siswa", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
        centerTitle: true,
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF2E3E5C),
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new_rounded, size: 20),
          onPressed: () => Navigator.pop(context),
        ),
      ),
      body: Column(
        children: [
          // Header Info
          Container(
            width: double.infinity,
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 15),
            decoration: BoxDecoration(
              color: Colors.white,
              border: Border(bottom: BorderSide(color: Colors.grey.withValues(alpha: 0.1))),
            ),
            child: Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: primaryColor.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Icon(Icons.class_rounded, color: primaryColor, size: 24),
                ),
                const SizedBox(width: 15),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(widget.mapel, 
                        style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Color(0xFF2E3E5C))
                      ),
                      Text("Pengajar: ${widget.pengajar}", 
                        style: const TextStyle(fontSize: 12, color: Colors.grey)
                      ),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: const Color(0xFF2E5AAC).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text("${siswaList.length} Siswa", 
                    style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Color(0xFF2E5AAC))
                  ),
                )
              ],
            ),
          ),

          Expanded(
            child: isLoading 
              ? const Center(child: CircularProgressIndicator())
              : siswaList.isEmpty 
                ? const Center(child: Text("Tidak ada data siswa."))
                : ListView.builder(
                    padding: const EdgeInsets.all(20),
                    itemCount: siswaList.length,
                    itemBuilder: (context, index) {
                      final siswa = siswaList[index];
                      final id = siswa['id'];
                      final String nama = siswa['nama'] ?? "Siswa ${index + 1}";
                      final String nis = siswa['nis'] ?? "-";
                      
                      return _buildStudentCard(id, nama, nis, index + 1);
                    },
                  ),
          ),

          // Bottom Action
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              boxShadow: [
                BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 10, offset: const Offset(0, -5))
              ],
            ),
            child: SizedBox(
              width: double.infinity,
              height: 55,
              child: ElevatedButton(
                onPressed: isSaving ? null : _saveAbsensi,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF2E5AAC),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                  elevation: 0,
                ),
                child: isSaving 
                  ? const CircularProgressIndicator(color: Colors.white)
                  : const Text("Simpan Semua Data", 
                      style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white)
                    ),
              ),
            ),
          ),
        ],
      ),
      bottomNavigationBar: CustomBottomNav(currentIndex: 0, userName: widget.userName),
    );
  }

  Widget _buildStudentCard(int id, String name, String nis, int no) {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(15),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.02), blurRadius: 10, offset: const Offset(0, 4))
        ],
        border: Border.all(color: Colors.grey.withValues(alpha: 0.1)),
      ),
      child: Column(
        children: [
          Row(
            children: [
              CircleAvatar(
                radius: 18,
                backgroundColor: const Color(0xFFF1F5F9),
                child: Text(no.toString(), 
                  style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: Color(0xFF64748B))
                ),
              ),
              const SizedBox(width: 15),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(name, 
                      style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14, color: Color(0xFF2E3E5C))
                    ),
                    Text("NIS: $nis", style: const TextStyle(fontSize: 11, color: Colors.grey)),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 15),
          const Divider(height: 1),
          const SizedBox(height: 15),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              _statusButton(id, 'H', 'Hadir', Colors.green),
              _statusButton(id, 'I', 'Izin', Colors.blue),
              _statusButton(id, 'S', 'Sakit', Colors.orange),
              _statusButton(id, 'A', 'Alfa', Colors.red),
            ],
          ),
        ],
      ),
    );
  }

  Widget _statusButton(int id, String code, String label, Color color) {
    bool isSelected = attendance[id] == code;
    
    return GestureDetector(
      onTap: () => setState(() => attendance[id] = code),
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 200),
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? color : Colors.white,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(color: isSelected ? color : Colors.grey.withValues(alpha: 0.3)),
          boxShadow: isSelected ? [
            BoxShadow(color: color.withValues(alpha: 0.3), blurRadius: 8, offset: const Offset(0, 4))
          ] : [],
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 12, 
            fontWeight: FontWeight.bold, 
            color: isSelected ? Colors.white : Colors.grey[600]
          ),
        ),
      ),
    );
  }
}
