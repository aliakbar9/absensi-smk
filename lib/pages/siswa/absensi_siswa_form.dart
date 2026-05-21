import 'package:flutter/material.dart';
import '../../services/api_services.dart';
import '../../widgets/common_header.dart';
import '../../widgets/custom_bottom_nav.dart';
import 'presensi_siswa_list.dart';

class AbsensiSiswaForm extends StatefulWidget {
  final String userName;
  const AbsensiSiswaForm({super.key, required this.userName});

  @override
  State<AbsensiSiswaForm> createState() => _AbsensiSiswaFormState();
}

class _AbsensiSiswaFormState extends State<AbsensiSiswaForm> {
  List<dynamic> mapelList = [];
  List<dynamic> kelasList = [];
  List<dynamic> jurusanList = [];

  String? selectedMapel;
  int? selectedMapelId;
  String? selectedKelas;
  int? selectedKelasId;
  String? selectedJurusan;
  int? selectedJurusanId;

  bool isLoading = true;
  bool isHoliday = false;
  String? holidayName;

  @override
  void initState() {
    super.initState();
    _loadInitialData();
  }

  Future<void> _loadInitialData() async {
    setState(() => isLoading = true);
    try {
      final configRes = await ApiService.getPresensiConfig();
      final jurusan = await ApiService.getJurusan();
      final mapel = await ApiService.getMapel();
      
      if (mounted) {
        setState(() {
          isHoliday = configRes['is_holiday'] ?? false;
          holidayName = configRes['holiday_name'];
          jurusanList = jurusan;
          mapelList = mapel;
          isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() => isLoading = false);
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Error koneksi: $e"), backgroundColor: Colors.red)
        );
      }
    }
  }

  Future<void> _loadKelas(int jurusanId) async {
    final kelas = await ApiService.getKelas(jurusanId);
    if (mounted) {
      setState(() {
        kelasList = kelas;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF8F9FA),
      body: Column(
        children: [
          CommonHeader(userName: widget.userName),
          Expanded(
            child: isLoading 
              ? const Center(child: CircularProgressIndicator())
              : SingleChildScrollView(
                  padding: const EdgeInsets.all(25),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (isHoliday)
                        Container(
                          margin: const EdgeInsets.only(bottom: 20),
                          padding: const EdgeInsets.all(15),
                          decoration: BoxDecoration(
                            color: Colors.red[50],
                            borderRadius: BorderRadius.circular(15),
                            border: Border.all(color: Colors.red.shade200),
                          ),
                          child: Row(
                            children: [
                              const Icon(Icons.info_outline, color: Colors.red),
                              const SizedBox(width: 15),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    const Text("Hari Libur Sekolah", style: TextStyle(fontWeight: FontWeight.bold, color: Colors.red)),
                                    Text(holidayName ?? "Hari ini adalah hari libur.", style: TextStyle(fontSize: 12, color: Colors.red[700])),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      const Text(
                        "Pilih Data Absensi",
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF2E3E5C),
                        ),
                      ),
                      const SizedBox(height: 5),
                      const Text(
                        "Tentukan mata pelajaran dan kelas yang akan diabsen.",
                        style: TextStyle(fontSize: 13, color: Colors.grey),
                      ),
                      const SizedBox(height: 25),
                      
                      _buildModernDropdown(
                        label: "Mata Pelajaran",
                        icon: Icons.book_rounded,
                        value: selectedMapel,
                        items: mapelList.map((e) => e['nama_mata_pelajaran'].toString()).toList(),
                        onChanged: (val) {
                          if (val != null) {
                            setState(() {
                              selectedMapel = val;
                              selectedMapelId = mapelList.firstWhere((e) => e['nama_mata_pelajaran'] == val)['id'];
                            });
                          }
                        },
                        hint: "Pilih Mata Pelajaran",
                      ),
                      
                      _buildModernDropdown(
                        label: "Jurusan",
                        icon: Icons.school_rounded,
                        value: selectedJurusan,
                        items: jurusanList.map((e) => e['nama_jurusan'].toString()).toList(),
                        onChanged: (val) {
                          if (val != null) {
                            setState(() {
                              selectedJurusan = val;
                              selectedKelas = null;
                              selectedKelasId = null;
                              kelasList = []; 
                              selectedJurusanId = jurusanList.firstWhere((e) => e['nama_jurusan'] == val)['id'];
                            });
                            if (selectedJurusanId != null) _loadKelas(selectedJurusanId!);
                          }
                        },
                        hint: "Pilih Jurusan",
                      ),

                      _buildModernDropdown(
                        label: "Kelas",
                        icon: Icons.meeting_room_rounded,
                        value: selectedKelas,
                        items: kelasList.map((e) => e['nama_kelas'].toString()).toList(),
                        onChanged: (val) {
                          if (val != null) {
                            setState(() {
                              selectedKelas = val;
                              selectedKelasId = kelasList.firstWhere((e) => e['nama_kelas'] == val)['id'];
                            });
                          }
                        },
                        hint: selectedJurusan == null ? "Pilih Jurusan dulu" : "Pilih Kelas",
                      ),

                      const SizedBox(height: 30),
                      
                      SizedBox(
                        width: double.infinity,
                        height: 55,
                        child: ElevatedButton(
                          onPressed: isHoliday ? () {
                            ScaffoldMessenger.of(context).showSnackBar(
                              SnackBar(content: Text("Tidak bisa absen di hari libur: $holidayName"), backgroundColor: Colors.red)
                            );
                          } : () {
                            if (selectedMapelId == null || selectedKelasId == null || selectedJurusanId == null) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(content: Text("Harap lengkapi semua pilihan!"))
                              );
                              return;
                            }
                            Navigator.push(
                              context,
                              MaterialPageRoute(
                                builder: (c) => PresensiSiswaList(
                                  userName: widget.userName,
                                  mapel: selectedMapel!,
                                  mapelId: selectedMapelId!,
                                  kelasId: selectedKelasId!,
                                  jurusanId: selectedJurusanId!,
                                  pengajar: widget.userName
                                )
                              )
                            );
                          },
                          style: ElevatedButton.styleFrom(
                            backgroundColor: isHoliday ? Colors.grey : const Color(0xFF2E5AAC),
                            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(15)),
                            elevation: 5,
                            shadowColor: isHoliday ? Colors.transparent : const Color(0xFF2E5AAC).withValues(alpha: 0.3),
                          ),
                          child: Row(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(isHoliday ? "LIBUR SEKOLAH" : "Buka Daftar Siswa", 
                                style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Colors.white)
                              ),
                              const SizedBox(width: 10),
                              Icon(isHoliday ? Icons.event_busy_rounded : Icons.arrow_forward_rounded, color: Colors.white),
                            ],
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
          )
        ],
      ),
      bottomNavigationBar: CustomBottomNav(currentIndex: 0, userName: widget.userName),
    );
  }

  Widget _buildModernDropdown({
    required String label,
    required IconData icon,
    required String? value,
    required List<String> items,
    required Function(String?) onChanged,
    required String hint,
  }) {
    return Container(
      margin: const EdgeInsets.only(bottom: 20),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, 
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C))
          ),
          const SizedBox(height: 8),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 15),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(15),
              border: Border.all(color: Colors.grey.withValues(alpha: 0.2)),
            ),
            child: DropdownButtonHideUnderline(
              child: DropdownButton<String>(
                isExpanded: true,
                value: value,
                hint: Text(hint, style: const TextStyle(fontSize: 14, color: Colors.grey)),
                icon: const Icon(Icons.keyboard_arrow_down_rounded, color: Color(0xFF2E5AAC)),
                items: items.map((item) => DropdownMenuItem(
                  value: item,
                  child: Text(item, style: const TextStyle(fontSize: 14, color: Color(0xFF2E3E5C))),
                )).toList(),
                onChanged: onChanged,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
