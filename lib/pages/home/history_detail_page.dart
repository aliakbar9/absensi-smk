import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:geocoding/geocoding.dart';
import '../../services/api_services.dart';

class HistoryDetailPage extends StatefulWidget {
  final Map<String, dynamic> data;
  const HistoryDetailPage({super.key, required this.data});

  @override
  State<HistoryDetailPage> createState() => _HistoryDetailPageState();
}

class _HistoryDetailPageState extends State<HistoryDetailPage> {
  String _address = "Mencari lokasi...";

  @override
  void initState() {
    super.initState();
    _getAddress();
  }

  Future<void> _getAddress() async {
    try {
      if (widget.data['lat'] != null && widget.data['long'] != null) {
        List<Placemark> placemarks = await placemarkFromCoordinates(
          double.parse(widget.data['lat'].toString()),
          double.parse(widget.data['long'].toString()),
        );

        if (placemarks.isNotEmpty) {
          Placemark place = placemarks[0];
          setState(() {
            _address = "${place.street}, ${place.subLocality}, ${place.locality}";
          });
        }
      } else {
        setState(() {
          _address = "-";
        });
      }
    } catch (e) {
      setState(() {
        _address = "Lokasi tidak diketahui";
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    DateTime date = DateTime.parse(widget.data['tanggal']);
    String formattedDate = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(date);

    final String? fileName = widget.data['foto'];
    final String imageUrl = "${ApiService.baseUrl}/get-foto/$fileName";

    return Scaffold(
      appBar: AppBar(
        title: const Text("Detail Presensi", style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: const Color(0xFF4C9F38),
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            _buildInfoCard(formattedDate),
            const SizedBox(height: 20),
            const Text("Foto Presensi", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
            const SizedBox(height: 10),
            _buildImage(imageUrl, fileName),
            const SizedBox(height: 20),
            _buildDetailRow("Tipe Presensi", widget.data['tipe'] ?? "-"),
            _buildDetailRow("Jam", widget.data['jam'] ?? "-"),
            _buildDetailRow("Status", widget.data['status']?.toString().toUpperCase() ?? "-"),
            _buildDetailRow("Keterangan", widget.data['keterangan'] ?? "-"),
            _buildDetailRow("Lokasi", _address), // Menampilkan alamat, bukan koordinat
          ],
        ),
      ),
    );
  }

  Widget _buildImage(String imageUrl, String? fileName) {
    return Container(
      height: 300,
      width: double.infinity,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(15),
        color: Colors.grey[200],
        border: Border.all(color: Colors.grey[300]!),
      ),
      child: fileName != null 
        ? ClipRRect(
            borderRadius: BorderRadius.circular(15),
            child: Image.network(
              imageUrl,
              fit: BoxFit.cover,
              errorBuilder: (context, error, stackTrace) => const Icon(Icons.broken_image, size: 50, color: Colors.grey),
            ),
          )
        : const Center(child: Text("Tidak ada foto")),
    );
  }

  Widget _buildInfoCard(String date) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: const Color(0xFF4C9F38),
        borderRadius: BorderRadius.circular(15),
      ),
      child: Column(
        children: [
          const Text("Tanggal", style: TextStyle(color: Colors.white70)),
          Text(date, style: const TextStyle(color: Colors.white, fontSize: 18, fontWeight: FontWeight.bold)),
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 10),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, style: const TextStyle(color: Colors.grey, fontSize: 12)),
          const SizedBox(height: 5),
          Text(value, style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w500)),
          const Divider(),
        ],
      ),
    );
  }
}
