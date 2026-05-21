import 'package:flutter/material.dart';
import '../services/api_services.dart';

class AbsensiScreen extends StatefulWidget {
  const AbsensiScreen({super.key});

  @override
  State<AbsensiScreen> createState() => _AbsensiScreenState();
}

class _AbsensiScreenState extends State<AbsensiScreen> {
  List<dynamic> jurusanList = [];
  List<dynamic> kelasList = [];
  List<dynamic> mapelList = [];

  int? selectedJurusan;
  int? selectedKelas;
  int? selectedMapel;

  @override
  void initState() {
    super.initState();
    loadJurusan();
    loadMapel();
  }

  void loadJurusan() async {
    final data = await ApiService.getJurusan();
    debugPrint("Data Jurusan: $data");
    if (mounted) {
      setState(() {
        jurusanList = data;
      });
    }
  }

  void loadKelas(int jurusanId) async {
    debugPrint("Memanggil loadKelas untuk Jurusan ID: $jurusanId");
    final data = await ApiService.getKelas(jurusanId);
    debugPrint("Data Kelas diterima: $data");
    if (mounted) {
      setState(() {
        kelasList = data;
        selectedKelas = null; // Reset kelas saat jurusan berubah
      });
    }
  }

  void loadMapel() async {
    final data = await ApiService.getMapel();
    if (mounted) {
      setState(() {
        mapelList = data;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text("Absensi")),
      body: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            /// DROPDOWN JURUSAN
            DropdownButtonFormField<int>(
              hint: const Text("Pilih Jurusan"),
              initialValue: selectedJurusan,
              items: jurusanList.map((item) {
                return DropdownMenuItem<int>(
                  // Menggunakan int.tryParse jika id datang sebagai String dari database
                  value: int.tryParse(item['id'].toString()),
                  child: Text(item['nama_jurusan'].toString()),
                );
              }).toList(),
              onChanged: (value) {
                setState(() {
                  selectedJurusan = value;
                });
                if (value != null) {
                  loadKelas(value);
                }
              },
            ),

            const SizedBox(height: 15),

            /// DROPDOWN KELAS
            DropdownButtonFormField<int>(
              hint: const Text("Pilih Kelas"),
              initialValue: selectedKelas,
              items: kelasList.map((item) {
                return DropdownMenuItem<int>(
                  value: int.tryParse(item['id'].toString()),
                  child: Text(item['nama_kelas'].toString()),
                );
              }).toList(),
              onChanged: (value) {
                setState(() {
                  selectedKelas = value;
                });
              },
            ),

            const SizedBox(height: 15),

            /// DROPDOWN MAPEL
            DropdownButtonFormField<int>(
              hint: const Text("Pilih Mata Pelajaran"),
              initialValue: selectedMapel,
              items: mapelList.map((item) {
                return DropdownMenuItem<int>(
                  value: int.tryParse(item['id'].toString()),
                  child: Text(item['nama_mata_pelajaran'].toString()),
                );
              }).toList(),
              onChanged: (value) {
                setState(() {
                  selectedMapel = value;
                });
              },
            ),
          ],
        ),
      ),
    );
  }
}
