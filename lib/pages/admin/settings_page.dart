import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import '../../services/api_services.dart';

class SettingsPage extends StatefulWidget {
  const SettingsPage({super.key});

  @override
  State<SettingsPage> createState() => _SettingsPageState();
}

class _SettingsPageState extends State<SettingsPage> {
  final _formKey = GlobalKey<FormState>();
  bool isLoading = true;

  // Controllers
  final latController = TextEditingController();
  final lngController = TextEditingController();
  final radiusController = TextEditingController();
  final startMasukController = TextEditingController();
  final endMasukController = TextEditingController();
  final startPulangController = TextEditingController();
  final endPulangController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadCurrentSettings();
  }

  Future<void> _loadCurrentSettings() async {
    final res = await ApiService.getPresensiConfig();
    if (res['success'] == true && res['data'] != null) {
      final data = res['data'];
      setState(() {
        latController.text = data['latitude']?.toString() ?? '';
        lngController.text = data['longitude']?.toString() ?? '';
        radiusController.text = data['radius']?.toString() ?? '';
        startMasukController.text = data['start_masuk'] ?? '';
        endMasukController.text = data['end_masuk'] ?? '';
        startPulangController.text = data['start_pulang'] ?? '';
        endPulangController.text = data['end_pulang'] ?? '';
        isLoading = false;
      });
    } else {
      if (mounted) setState(() => isLoading = false);
    }
  }

  Future<void> _getCurrentLocation() async {
    LocationPermission permission = await Geolocator.checkPermission();
    if (permission == LocationPermission.denied) {
      permission = await Geolocator.requestPermission();
    }
    
    if (permission == LocationPermission.always || permission == LocationPermission.whileInUse) {
      try {
        Position position = await Geolocator.getCurrentPosition();
        if (mounted) {
          setState(() {
            latController.text = position.latitude.toString();
            lngController.text = position.longitude.toString();
          });
        }
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text("Gagal mengambil lokasi: $e"), backgroundColor: Colors.red),
          );
        }
      }
    }
  }

  Future<void> _saveSettings() async {
    if (!_formKey.currentState!.validate()) return;

    setState(() => isLoading = true);
    final data = {
      "latitude": latController.text,
      "longitude": lngController.text,
      "radius": radiusController.text,
      "start_masuk": startMasukController.text,
      "end_masuk": endMasukController.text,
      "start_pulang": startPulangController.text,
      "end_pulang": endPulangController.text,
    };

    final res = await ApiService.updateSettings(data);
    if (mounted) {
      setState(() => isLoading = false);
      if (res['success'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text("Pengaturan Berhasil Disimpan"), backgroundColor: Colors.green),
        );
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text("Gagal: ${res['message']}"), backgroundColor: Colors.red),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: const Color(0xFFF5F5F5),
      appBar: AppBar(
        title: const Text("Pengaturan Lokasi & Jam", style: TextStyle(fontWeight: FontWeight.bold)),
        backgroundColor: const Color(0xFF4C9F38),
        foregroundColor: Colors.white,
        elevation: 0,
      ),
      body: isLoading 
        ? const Center(child: CircularProgressIndicator(color: Color(0xFF4C9F38)))
        : SingleChildScrollView(
            padding: const EdgeInsets.all(20),
            child: Form(
              key: _formKey,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  _buildSectionTitle("Lokasi Geofencing (SMK)"),
                  const SizedBox(height: 15),
                  Row(
                    children: [
                      Expanded(child: _buildTextField(latController, "Latitude", Icons.location_on)),
                      const SizedBox(width: 10),
                      Expanded(child: _buildTextField(lngController, "Longitude", Icons.location_on)),
                    ],
                  ),
                  const SizedBox(height: 5),
                  SizedBox(
                    width: double.infinity,
                    child: OutlinedButton.icon(
                      onPressed: _getCurrentLocation,
                      icon: const Icon(Icons.my_location, size: 18),
                      label: const Text("Gunakan Lokasi Saat Ini"),
                      style: OutlinedButton.styleFrom(
                        foregroundColor: Colors.blue,
                        side: const BorderSide(color: Colors.blue),
                        padding: const EdgeInsets.symmetric(vertical: 12),
                      ),
                    ),
                  ),
                  const SizedBox(height: 15),
                  _buildTextField(radiusController, "Radius Absensi (Meter)", Icons.radar, isNumber: true),
                  
                  const SizedBox(height: 25),
                  _buildSectionTitle("Jam Operasional"),
                  const SizedBox(height: 15),
                  Container(
                    padding: const EdgeInsets.all(15),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: Colors.grey.withValues(alpha: 0.2)),
                    ),
                    child: Column(
                      children: [
                        const Text("Sesi Presensi Masuk", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                        const SizedBox(height: 10),
                        Row(
                          children: [
                            Expanded(child: _buildTextField(startMasukController, "Mulai", Icons.access_time)),
                            const SizedBox(width: 10),
                            Expanded(child: _buildTextField(endMasukController, "Batas", Icons.timer_off_outlined)),
                          ],
                        ),
                        const Divider(),
                        const Text("Sesi Presensi Pulang", style: TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                        const SizedBox(height: 10),
                        Row(
                          children: [
                            Expanded(child: _buildTextField(startPulangController, "Mulai", Icons.exit_to_app)),
                            const SizedBox(width: 10),
                            Expanded(child: _buildTextField(endPulangController, "Batas", Icons.timer_off_outlined)),
                          ],
                        ),
                      ],
                    ),
                  ),
                  
                  const SizedBox(height: 35),
                  SizedBox(
                    width: double.infinity,
                    height: 55,
                    child: ElevatedButton(
                      onPressed: _saveSettings,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color(0xFF4C9F38),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        elevation: 2,
                      ),
                      child: const Text("SIMPAN PENGATURAN", style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 16)),
                    ),
                  ),
                  const SizedBox(height: 20),
                ],
              ),
            ),
          ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Text(
      title,
      style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C)),
    );
  }

  Widget _buildTextField(TextEditingController controller, String label, IconData icon, {bool isNumber = false}) {
    return TextFormField(
      controller: controller,
      keyboardType: isNumber ? TextInputType.number : TextInputType.text,
      style: const TextStyle(fontSize: 14),
      decoration: InputDecoration(
        labelText: label,
        labelStyle: const TextStyle(fontSize: 12),
        prefixIcon: Icon(icon, color: const Color(0xFF4C9F38), size: 20),
        filled: true,
        fillColor: Colors.white,
        contentPadding: const EdgeInsets.symmetric(horizontal: 15, vertical: 15),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide(color: Colors.grey.withValues(alpha: 0.3)),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide(color: Colors.grey.withValues(alpha: 0.3)),
        ),
      ),
      validator: (v) => v!.isEmpty ? "Wajib" : null,
    );
  }
}
