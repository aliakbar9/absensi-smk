import 'package:flutter/material.dart';
import '../../models/siswa_model.dart';
import '../../services/api_services.dart';

class SiswaManagementPage extends StatefulWidget {
  const SiswaManagementPage({super.key});

  @override
  State<SiswaManagementPage> createState() => _SiswaManagementPageState();
}

class _SiswaManagementPageState extends State<SiswaManagementPage> {
  List<Siswa> allSiswa = [];
  List<Siswa> filteredSiswa = [];
  bool isLoading = true;
  TextEditingController searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _fetchSiswa();
  }

  Future<void> _fetchSiswa() async {
    setState(() => isLoading = true);
    final res = await ApiService.getAllSiswa();
    if (mounted) {
      setState(() {
        allSiswa = res.map((item) => Siswa.fromJson(item)).toList();
        filteredSiswa = allSiswa;
        isLoading = false;
      });
    }
  }

  void _filterSiswa(String query) {
    setState(() {
      filteredSiswa = allSiswa
          .where((s) =>
              s.nama.toLowerCase().contains(query.toLowerCase()) ||
              s.nis.toLowerCase().contains(query.toLowerCase()))
          .toList();
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F5F5),
      appBar: AppBar(
        title: const Text("Manajemen Siswa", style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: const Color(0xFF4C9F38),
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: Column(
        children: [
          _buildSearchBar(),
          Expanded(
            child: isLoading
                ? const Center(child: CircularProgressIndicator(color: Color(0xFF4C9F38)))
                : filteredSiswa.isEmpty
                    ? _buildEmptyState()
                    : RefreshIndicator(
                        onRefresh: _fetchSiswa,
                        child: ListView.builder(
                          padding: const EdgeInsets.all(15),
                          itemCount: filteredSiswa.length,
                          itemBuilder: (context, index) => _buildSiswaCard(filteredSiswa[index]),
                        ),
                      ),
          ),
        ],
      ),
      floatingActionButton: FloatingActionButton(
        backgroundColor: const Color(0xFF4C9F38),
        onPressed: () {
          // Future: Tambah Siswa Manual
        },
        child: const Icon(Icons.add, color: Colors.white),
      ),
    );
  }

  // Correction for filteredSiswa.length
  // (I will fix it in the next write_file if I made a mistake, but I'll write it correctly now)

  Widget _buildSearchBar() {
    return Container(
      padding: const EdgeInsets.all(15),
      color: const Color(0xFF4C9F38),
      child: TextField(
        controller: searchController,
        onChanged: _filterSiswa,
        decoration: InputDecoration(
          hintText: "Cari nama atau NIS...",
          prefixIcon: const Icon(Icons.search),
          fillColor: Colors.white,
          filled: true,
          contentPadding: const EdgeInsets.symmetric(vertical: 0),
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: BorderSide.none,
          ),
        ),
      ),
    );
  }

  Widget _buildSiswaCard(Siswa siswa) {
    return Card(
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(color: Colors.grey.withValues(alpha: 0.1)),
      ),
      child: ListTile(
        contentPadding: const EdgeInsets.all(12),
        leading: CircleAvatar(
          radius: 25,
          backgroundColor: const Color(0xFFE8F5E9),
          backgroundImage: siswa.foto != null ? NetworkImage(siswa.foto!) : null,
          child: siswa.foto == null
              ? const Icon(Icons.person, color: Color(0xFF4C9F38))
              : null,
        ),
        title: Text(
          siswa.nama,
          style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C)),
        ),
        subtitle: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text("NIS: ${siswa.nis}", style: const TextStyle(fontSize: 12)),
            Text("${siswa.kelas} - ${siswa.jurusan}",
                style: const TextStyle(fontSize: 12, color: Color(0xFF4C9F38), fontWeight: FontWeight.w600)),
          ],
        ),
        trailing: const Icon(Icons.arrow_forward_ios_rounded, size: 14, color: Colors.grey),
        onTap: () {
          // Future: Detail Siswa / Edit
        },
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(Icons.person_off_rounded, size: 80, color: Colors.grey[300]),
          const SizedBox(height: 15),
          Text("Data siswa tidak ditemukan", style: TextStyle(color: Colors.grey[600], fontSize: 16)),
        ],
      ),
    );
  }
}
