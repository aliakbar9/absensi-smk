import 'dart:io';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:geolocator/geolocator.dart';
import 'package:intl/intl.dart';
import '../../services/api_services.dart';
import '../../utils/constants.dart';
import '../../widgets/custom_bottom_nav.dart';
import '../home/history_page.dart';

class AbsenGuruForm extends StatefulWidget {
  final String userName;
  final String type; // Masuk atau Pulang
  const AbsenGuruForm({super.key, required this.userName, required this.type});

  @override
  State<AbsenGuruForm> createState() => _AbsenGuruFormState();
}

class _AbsenGuruFormState extends State<AbsenGuruForm> {
  File? _image;
  final _picker = ImagePicker();
  String _locationText = "Mendapatkan Lokasi...";
  Position? _currentPosition;
  double? _distanceInMeters;
  double _radiusLimit = 100; 
  bool _isLoading = false;
  bool _isFetchingConfig = true;
  
  final TextEditingController _keteranganController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadConfigAndPosition();
  }

  Future<void> _loadConfigAndPosition() async {
    setState(() => _isFetchingConfig = true);
    
    final configRes = await ApiService.getPresensiConfig();
    double? schoolLat;
    double? schoolLong;
    
    if (configRes['success'] && configRes['data'] != null) {
      final data = configRes['data'];
      schoolLat = double.tryParse(data['latitude'].toString());
      schoolLong = double.tryParse(data['longitude'].toString());
      _radiusLimit = double.tryParse(data['radius'].toString()) ?? 100.0;
    }

    await _determinePosition(schoolLat, schoolLong);
    
    if (mounted) setState(() => _isFetchingConfig = false);
  }

  Future<void> _determinePosition(double? schoolLat, double? schoolLong) async {
    bool serviceEnabled;
    LocationPermission permission;

    try {
      serviceEnabled = await Geolocator.isLocationServiceEnabled();
      if (!serviceEnabled) {
        setState(() => _locationText = "GPS Tidak Aktif");
        return;
      }

      permission = await Geolocator.checkPermission();
      if (permission == LocationPermission.denied) {
        permission = await Geolocator.requestPermission();
        if (permission == LocationPermission.denied) {
          setState(() => _locationText = "Izin Lokasi Ditolak");
          return;
        }
      }

      Position position = await Geolocator.getCurrentPosition(
        locationSettings: const LocationSettings(accuracy: LocationAccuracy.high),
      );
      
      double? distance;
      if (schoolLat != null && schoolLong != null) {
        distance = Geolocator.distanceBetween(position.latitude, position.longitude, schoolLat, schoolLong);
      }
      
      if (mounted) {
        setState(() {
          _currentPosition = position;
          _distanceInMeters = distance;
          _locationText = "${position.latitude.toStringAsFixed(6)}, ${position.longitude.toStringAsFixed(6)}";
        });
      }
    } catch (e) {
      if (mounted) setState(() => _locationText = "Gagal mengambil lokasi");
    }
  }

  Future<void> _submitAbsensi() async {
    if (_image == null && widget.type == "Masuk") {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text("Foto selfie wajib diambil sebagai bukti kehadiran"), backgroundColor: Colors.orange)
      );
      return;
    }

    if (_distanceInMeters != null && _distanceInMeters! > _radiusLimit) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text("Gagal: Anda berada ${_distanceInMeters!.toInt()}m dari sekolah. Batas maksimal ${_radiusLimit.toInt()}m."),
          backgroundColor: Colors.red,
        )
      );
      return;
    }

    setState(() => _isLoading = true);

    Map<String, dynamic> result;
    if (widget.type == "Masuk") {
      result = await ApiService.submitPresensiGuru(
        status: 'hadir',
        latitude: _currentPosition?.latitude.toString(),
        longitude: _currentPosition?.longitude.toString(),
        keterangan: _keteranganController.text,
        imagePath: _image?.path,
      );
    } else {
      result = await ApiService.submitPulangGuru(
        latitude: _currentPosition?.latitude.toString() ?? "",
        longitude: _currentPosition?.longitude.toString() ?? "",
        imagePath: _image?.path,
      );
    }

    if (mounted) setState(() => _isLoading = false);

    if (result['success']) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(result['message']), backgroundColor: Colors.green, behavior: SnackBarBehavior.floating)
      );
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (c) => HistoryPage(userName: widget.userName)));
    } else {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(result['message']), backgroundColor: Colors.red, behavior: SnackBarBehavior.floating)
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final bool isMasuk = widget.type == "Masuk";
    final Color themeColor = isMasuk ? kPrimaryColor : kSecondaryColor;

    return Scaffold(
      backgroundColor: const Color(0xFFF4F7F5),
      body: Column(
        children: [
          _buildFormHeader(themeColor),
          Expanded(
            child: _isLoading 
              ? const Center(child: CircularProgressIndicator(color: kPrimaryColor))
              : SingleChildScrollView(
                  physics: const BouncingScrollPhysics(),
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _buildPhotoSection(themeColor),
                      const SizedBox(height: 25),
                      _buildStatusCard(themeColor),
                      const SizedBox(height: 20),
                      _buildInputLabel("Keterangan (Opsional)"),
                      _buildKeteranganField(themeColor),
                      const SizedBox(height: 40),
                      _buildSubmitButton(themeColor, isMasuk),
                      const SizedBox(height: 20),
                    ],
                  ),
                ),
          ),
        ],
      ),
      bottomNavigationBar: CustomBottomNav(currentIndex: 0, userName: widget.userName),
    );
  }

  Widget _buildFormHeader(Color color) {
    return Container(
      padding: const EdgeInsets.fromLTRB(10, 50, 20, 25),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: const BorderRadius.only(bottomLeft: Radius.circular(35), bottomRight: Radius.circular(35)),
        boxShadow: [BoxShadow(color: color.withValues(alpha: 0.1), blurRadius: 10, offset: const Offset(0, 5))],
      ),
      child: Row(
        children: [
          IconButton(
            icon: const Icon(Icons.arrow_back_ios_new_rounded, color: Color(0xFF2E3E5C), size: 20),
            onPressed: () => Navigator.pop(context),
          ),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text("Form ${widget.type}", style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w800, color: Color(0xFF2E3E5C))),
                Text(DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(DateTime.now()), style: const TextStyle(fontSize: 12, color: Colors.grey)),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPhotoSection(Color color) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        _buildInputLabel("Ambil Foto Selfie"),
        const SizedBox(height: 10),
        GestureDetector(
          onTap: () async {
            final p = await _picker.pickImage(source: ImageSource.camera, imageQuality: 30);
            if (p != null) setState(() => _image = File(p.path));
          },
          child: Container(
            height: 250,
            width: double.infinity,
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(25),
              border: Border.all(color: color.withValues(alpha: 0.2), width: 2),
              boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.05), blurRadius: 15, offset: const Offset(0, 8))],
            ),
            child: _image == null 
              ? Column(
                  mainAxisAlignment: MainAxisAlignment.center, 
                  children: [
                    Container(
                      padding: const EdgeInsets.all(20),
                      decoration: BoxDecoration(color: color.withValues(alpha: 0.1), shape: BoxShape.circle),
                      child: Icon(Icons.camera_enhance_rounded, size: 45, color: color),
                    ),
                    const SizedBox(height: 15),
                    Text("Ambil Bukti Kehadiran", style: TextStyle(fontSize: 14, color: Colors.grey[600], fontWeight: FontWeight.bold))
                  ]
                )
              : Stack(
                  children: [
                    ClipRRect(
                      borderRadius: BorderRadius.circular(23), 
                      child: Image.file(_image!, width: double.infinity, height: double.infinity, fit: BoxFit.cover)
                    ),
                    Positioned(
                      right: 15,
                      top: 15,
                      child: GestureDetector(
                        onTap: () => setState(() => _image = null),
                        child: CircleAvatar(
                          backgroundColor: Colors.black.withValues(alpha: 0.5),
                          child: const Icon(Icons.close_rounded, color: Colors.white),
                        ),
                      ),
                    )
                  ],
                ),
          ),
        ),
      ],
    );
  }

  Widget _buildStatusCard(Color color) {
    bool inRange = (_distanceInMeters ?? 9999) <= _radiusLimit;
    
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(25),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.03), blurRadius: 15, offset: const Offset(0, 5))],
      ),
      child: Column(
        children: [
          _buildStatusRow(
            Icons.location_on_rounded, 
            "Lokasi Anda", 
            _isFetchingConfig ? "Mencari GPS..." : _locationText, 
            _currentPosition != null ? Colors.green : Colors.orange
          ),
          const Padding(padding: EdgeInsets.symmetric(vertical: 12), child: Divider(height: 1, thickness: 0.5)),
          _buildStatusRow(
            Icons.radar_rounded, 
            "Jarak ke Sekolah", 
            _distanceInMeters == null ? "--" : "${_distanceInMeters!.toInt()} Meter", 
            inRange ? Colors.green : Colors.red,
            subtitle: inRange ? "Sesuai Radius" : "Diluar Radius (${_radiusLimit.toInt()}m)"
          ),
        ],
      ),
    );
  }

  Widget _buildStatusRow(IconData icon, String label, String value, Color statusColor, {String? subtitle}) {
    return Row(
      children: [
        Container(
          padding: const EdgeInsets.all(10),
          decoration: BoxDecoration(color: statusColor.withValues(alpha: 0.1), borderRadius: BorderRadius.circular(12)),
          child: Icon(icon, color: statusColor, size: 20),
        ),
        const SizedBox(width: 15),
        Expanded(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(label, style: const TextStyle(fontSize: 11, color: Colors.grey)),
              Text(value, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C))),
              if (subtitle != null)
                Text(subtitle, style: TextStyle(fontSize: 10, color: statusColor, fontWeight: FontWeight.w600)),
            ],
          ),
        ),
      ],
    );
  }

  Widget _buildInputLabel(String label) {
    return Padding(
      padding: const EdgeInsets.only(left: 5, bottom: 8),
      child: Text(label, style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: Color(0xFF2E3E5C))),
    );
  }

  Widget _buildKeteranganField(Color color) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(20),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.02), blurRadius: 10, offset: const Offset(0, 4))],
      ),
      child: TextField(
        controller: _keteranganController,
        maxLines: 3,
        decoration: InputDecoration(
          hintText: "Misal: Sedang piket, rapat, dll...",
          hintStyle: TextStyle(color: Colors.grey[400], fontSize: 13),
          border: OutlineInputBorder(borderRadius: BorderRadius.circular(20), borderSide: BorderSide.none),
          filled: true,
          fillColor: Colors.white,
          contentPadding: const EdgeInsets.all(18),
        ),
      ),
    );
  }

  Widget _buildSubmitButton(Color color, bool isMasuk) {
    bool canSubmit = !(_distanceInMeters != null && _distanceInMeters! > _radiusLimit);

    return SizedBox(
      width: double.infinity,
      height: 60,
      child: ElevatedButton(
        onPressed: canSubmit ? _submitAbsensi : null,
        style: ElevatedButton.styleFrom(
          backgroundColor: color,
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
          elevation: 5,
          shadowColor: color.withValues(alpha: 0.4),
          disabledBackgroundColor: Colors.grey[400],
        ),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(isMasuk ? Icons.verified_user_rounded : Icons.logout_rounded, color: Colors.white),
            const SizedBox(width: 12),
            Text(
              isMasuk ? "KIRIM ABSEN MASUK" : "KIRIM ABSEN PULANG",
              style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold, letterSpacing: 0.5),
            ),
          ],
        ),
      ),
    );
  }
}
