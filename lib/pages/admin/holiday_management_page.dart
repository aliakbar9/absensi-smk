import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/holiday_model.dart';
import '../../services/api_services.dart';

class HolidayManagementPage extends StatefulWidget {
  const HolidayManagementPage({super.key});

  @override
  State<HolidayManagementPage> createState() => _HolidayManagementPageState();
}

class _HolidayManagementPageState extends State<HolidayManagementPage> {
  List<Holiday> holidays = [];
  bool isLoading = true;

  @override
  void initState() {
    super.initState();
    _fetchHolidays();
  }

  Future<void> _fetchHolidays() async {
    setState(() => isLoading = true);
    final data = await ApiService.getHolidays();
    setState(() {
      holidays = data.map((e) => Holiday.fromJson(e)).toList();
      isLoading = false;
    });
  }

  Future<void> _addHoliday() async {
    final TextEditingController nameController = TextEditingController();
    final TextEditingController descController = TextEditingController();
    DateTime startDate = DateTime.now();
    DateTime? endDate;

    await showDialog(
      context: context,
      builder: (context) => StatefulBuilder(
        builder: (context, setState) => AlertDialog(
          title: const Text("Tambah Hari Libur"),
          content: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              children: [
                TextField(
                  controller: nameController,
                  decoration: const InputDecoration(labelText: "Nama Libur (contoh: Idul Fitri)"),
                ),
                const SizedBox(height: 10),
                ListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text("Tanggal Mulai"),
                  subtitle: Text(DateFormat('dd MMMM yyyy').format(startDate)),
                  trailing: const Icon(Icons.calendar_today),
                  onTap: () async {
                    final picked = await showDatePicker(
                      context: context,
                      initialDate: startDate,
                      firstDate: DateTime(2024),
                      lastDate: DateTime(2026),
                    );
                    if (picked != null) {
                      setState(() => startDate = picked);
                    }
                  },
                ),
                ListTile(
                  contentPadding: EdgeInsets.zero,
                  title: const Text("Tanggal Akhir (Opsional)"),
                  subtitle: Text(endDate == null ? "Hanya satu hari" : DateFormat('dd MMMM yyyy').format(endDate!)),
                  trailing: endDate == null 
                      ? const Icon(Icons.add_circle_outline)
                      : IconButton(
                          icon: const Icon(Icons.clear, color: Colors.red),
                          onPressed: () => setState(() => endDate = null),
                        ),
                  onTap: () async {
                    final picked = await showDatePicker(
                      context: context,
                      initialDate: endDate ?? startDate.add(const Duration(days: 1)),
                      firstDate: startDate,
                      lastDate: DateTime(2026),
                    );
                    if (picked != null) {
                      setState(() => endDate = picked);
                    }
                  },
                ),
                TextField(
                  controller: descController,
                  decoration: const InputDecoration(labelText: "Keterangan (Opsional)"),
                ),
              ],
            ),
          ),
          actions: [
            TextButton(onPressed: () => Navigator.pop(context), child: const Text("Batal")),
            ElevatedButton(
              onPressed: () async {
                if (nameController.text.isEmpty) return;
                final res = await ApiService.addHoliday({
                  'nama_libur': nameController.text,
                  'tanggal': DateFormat('yyyy-MM-dd').format(startDate),
                  'tanggal_akhir': endDate != null ? DateFormat('yyyy-MM-dd').format(endDate!) : null,
                  'keterangan': descController.text,
                });
                if (!context.mounted) return;
                if (res['success']) {
                  Navigator.pop(context);
                  _fetchHolidays();
                } else {
                  ScaffoldMessenger.of(context).showSnackBar(
                    SnackBar(content: Text(res['message'] ?? "Gagal menambahkan")),
                  );
                }
              },
              child: const Text("Simpan"),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _deleteHoliday(int id) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text("Hapus Hari Libur?"),
        content: const Text("Aksi ini tidak dapat dibatalkan."),
        actions: [
          TextButton(onPressed: () => Navigator.pop(context, false), child: const Text("Batal")),
          TextButton(onPressed: () => Navigator.pop(context, true), child: const Text("Hapus", style: TextStyle(color: Colors.red))),
        ],
      ),
    );

    if (confirm == true) {
      final res = await ApiService.deleteHoliday(id);
      if (mounted) {
        if (res['success']) {
          _fetchHolidays();
        }
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text("Manajemen Hari Libur"),
        backgroundColor: const Color(0xFF4C9F38),
        foregroundColor: Colors.white,
      ),
      body: isLoading
          ? const Center(child: CircularProgressIndicator())
          : holidays.isEmpty
              ? const Center(child: Text("Belum ada hari libur yang terdaftar"))
              : ListView.builder(
                  padding: const EdgeInsets.all(10),
                  itemCount: holidays.length,
                  itemBuilder: (context, index) {
                    final h = holidays[index];
                    return Card(
                      child: ListTile(
                        leading: const CircleAvatar(
                          backgroundColor: Colors.redAccent,
                          child: Icon(Icons.calendar_month, color: Colors.white),
                        ),
                        title: Text(h.namaLibur, style: const TextStyle(fontWeight: FontWeight.bold)),
                        subtitle: Text(h.tanggalAkhir == null 
                            ? DateFormat('EEEE, dd MMMM yyyy').format(h.tanggal)
                            : "${DateFormat('dd MMM').format(h.tanggal)} - ${DateFormat('dd MMM yyyy').format(h.tanggalAkhir!)}"),
                        trailing: IconButton(
                          icon: const Icon(Icons.delete, color: Colors.red),
                          onPressed: () => _deleteHoliday(h.id),
                        ),
                      ),
                    );
                  },
                ),
      floatingActionButton: FloatingActionButton(
        onPressed: _addHoliday,
        backgroundColor: const Color(0xFF4C9F38),
        child: const Icon(Icons.add, color: Colors.white),
      ),
    );
  }
}
