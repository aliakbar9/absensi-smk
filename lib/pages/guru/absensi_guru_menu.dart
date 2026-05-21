import 'dart:async';
import 'package:flutter/material.dart';
import '../../services/api_services.dart';
import '../../utils/constants.dart';
import '../../widgets/custom_bottom_nav.dart';
import 'absen_guru_form.dart';
import 'absen_izin_form.dart';
import 'package:intl/intl.dart';

class AbsensiGuruMenu extends StatefulWidget {
  final String userName;
  const AbsensiGuruMenu({super.key, required this.userName});

  @override
  State<AbsensiGuruMenu> createState() => _AbsensiGuruMenuState();
}

class _AbsensiGuruMenuState extends State<AbsensiGuruMenu> {
  Map<String, dynamic>? config;
  bool isLoading = true;
  bool isHoliday = false;
  String? holidayName;
  bool alreadyAbsent = false;
  bool alreadyPulang = false;
  String? jamMasuk;
  String? jamPulang;
  int deviceTimeOffset = 0;
  Timer? _timer;

  @override
  void initState() {
    super.initState();
    _loadConfig();
    _timer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (mounted) {
        setState(() {});
      }
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  Future<void> _loadConfig() async {
    setState(() => isLoading = true);
    final res = await ApiService.getPresensiConfig();
    if (mounted) {
      setState(() {
        config = res['data'];
        isHoliday = res['is_holiday'] ?? false;
        holidayName = res['holiday_name'];
        alreadyAbsent = res['already_absent'] ?? false;
        alreadyPulang = res['already_pulang'] ?? false;
        jamMasuk = res['jam_masuk'];
        jamPulang = res['jam_pulang'];
        if (res['server_time'] != null) {
          DateTime serverTime = DateTime.parse(res['server_time']);
          deviceTimeOffset = serverTime.difference(DateTime.now()).inMilliseconds;
        }
        isLoading = false;
      });
    }
  }

  bool _isTimeInRange(String? start, String? end) {
    if (start == null || end == null) return false;
    try {
      DateTime now = DateTime.now().add(Duration(milliseconds: deviceTimeOffset));
      int parseToMinutes(String t) {
        List<String> parts = t.split(':');
        return (int.parse(parts[0]) * 60) + int.parse(parts[1]);
      }
      int nowMins = (now.hour * 60) + now.minute;
      int startMins = parseToMinutes(start);
      int endMins = parseToMinutes(end);

      if (endMins < startMins) {
        return nowMins >= startMins || nowMins <= endMins;
      } else {
        return nowMins >= startMins && nowMins <= endMins;
      }
    } catch (e) {
      return false;
    }
  }

  String _formatTimeRange(String? start, String? end) {
    if (start == null || end == null) return "--:--";
    return "${start.substring(0, 5)} - ${end.substring(0, 5)}";
  }

  @override
  Widget build(BuildContext context) {
    bool bolehMasuk = _isTimeInRange(config?['start_masuk'], config?['end_masuk']) && !isHoliday && !alreadyAbsent;
    bool bolehPulang = _isTimeInRange(config?['start_pulang'], config?['end_pulang']) && !isHoliday && alreadyAbsent && !alreadyPulang;

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAF9),
      body: Column(
        children: [
          _buildAppBar(),
          Expanded(
            child: isLoading
                ? const Center(child: CircularProgressIndicator(color: kPrimaryColor))
                : RefreshIndicator(
                    onRefresh: _loadConfig,
                    color: kPrimaryColor,
                    child: ListView(
                      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                      children: [
                        _buildStatusSummary(),
                        if (isHoliday) _buildHolidayCard(),
                        const SizedBox(height: 10),
                        _buildActionCard(
                          "Presensi Masuk",
                          alreadyAbsent ? "Selesai pada jam $jamMasuk WIB" : "Jadwal: ${_formatTimeRange(config?['start_masuk'], config?['end_masuk'])}",
                          Icons.login_rounded,
                          kPrimaryColor,
                          enabled: bolehMasuk,
                          statusLabel: alreadyAbsent ? "SELESAI" : (_isTimeInRange(config?['start_masuk'], config?['end_masuk']) ? "BUKA" : "TUTUP"),
                          onTap: () => Navigator.push(context, MaterialPageRoute(builder: (c) => AbsenGuruForm(userName: widget.userName, type: "Masuk"))).then((_) => _loadConfig()),
                        ),
                        const SizedBox(height: 15),
                        _buildActionCard(
                          "Presensi Pulang",
                          alreadyPulang ? "Selesai pada jam $jamPulang WIB" : (alreadyAbsent ? "Jadwal: ${_formatTimeRange(config?['start_pulang'], config?['end_pulang'])}" : "Lakukan absen masuk terlebih dahulu"),
                          Icons.logout_rounded,
                          kSecondaryColor,
                          enabled: bolehPulang,
                          statusLabel: alreadyPulang ? "SELESAI" : (alreadyAbsent && _isTimeInRange(config?['start_pulang'], config?['end_pulang']) ? "BUKA" : "TUTUP"),
                          onTap: () => Navigator.push(context, MaterialPageRoute(builder: (c) => AbsenGuruForm(userName: widget.userName, type: "Pulang"))).then((_) => _loadConfig()),
                        ),
                        const SizedBox(height: 15),
                        _buildActionCard(
                          "Izin & Sakit",
                          alreadyAbsent ? "Data laporan hari ini sudah tersimpan" : "Laporkan jika Anda berhalangan hadir",
                          Icons.assignment_late_rounded,
                          Colors.orange,
                          enabled: !alreadyAbsent && !isHoliday,
                          statusLabel: alreadyAbsent ? "TERKUNCI" : "TERSEDIA",
                          onTap: () => Navigator.push(context, MaterialPageRoute(builder: (c) => AbsenIzinForm(userName: widget.userName))).then((_) => _loadConfig()),
                        ),
                        const SizedBox(height: 30),
                      ],
                    ),
                  ),
          ),
        ],
      ),
      bottomNavigationBar: CustomBottomNav(currentIndex: 0, userName: widget.userName),
    );
  }

  Widget _buildAppBar() {
    DateTime now = DateTime.now().add(Duration(milliseconds: deviceTimeOffset));
    String time = DateFormat('HH:mm').format(now);
    String date = DateFormat('EEEE, d MMMM yyyy', 'id_ID').format(now);

    return Container(
      padding: const EdgeInsets.fromLTRB(25, 55, 25, 25),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: const BorderRadius.only(bottomLeft: Radius.circular(35), bottomRight: Radius.circular(35)),
        boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 20, offset: const Offset(0, 10))],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("SMK DARUN NAJAH LUMAJANG", style: TextStyle(fontSize: 11, fontWeight: FontWeight.w900, color: kPrimaryColor, letterSpacing: 1.2)),
                const SizedBox(height: 6),
                Text(widget.userName, style: const TextStyle(fontSize: 22, fontWeight: FontWeight.w800, color: Color(0xFF2E3E5C))),
                Text(date, style: TextStyle(fontSize: 12, color: Colors.grey[600], fontWeight: FontWeight.w500)),
              ],
            ),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
            decoration: BoxDecoration(color: kPrimaryColor.withValues(alpha: 0.1), borderRadius: BorderRadius.circular(18)),
            child: Row(
              children: [
                const Icon(Icons.timer_outlined, size: 18, color: kPrimaryColor),
                const SizedBox(width: 8),
                Text(time, style: const TextStyle(color: kPrimaryColor, fontWeight: FontWeight.w900, fontSize: 18)),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatusSummary() {
    return Container(
      margin: const EdgeInsets.symmetric(vertical: 15),
      padding: const EdgeInsets.all(22),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [kPrimaryColor, kPrimaryColor.withValues(alpha: 0.85)],
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
        ),
        borderRadius: BorderRadius.circular(28),
        boxShadow: [BoxShadow(color: kPrimaryColor.withValues(alpha: 0.35), blurRadius: 20, offset: const Offset(0, 10))],
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceAround,
        children: [
          _buildSummaryItem(Icons.login_rounded, "JAM MASUK", jamMasuk ?? "Belum Absen"),
          Container(height: 40, width: 1, color: Colors.white24),
          _buildSummaryItem(Icons.logout_rounded, "JAM PULANG", jamPulang ?? "Belum Absen"),
        ],
      ),
    );
  }

  Widget _buildSummaryItem(IconData icon, String label, String value) {
    return Column(
      children: [
        Row(
          children: [
            Icon(icon, color: Colors.white70, size: 14),
            const SizedBox(width: 6),
            Text(label, style: const TextStyle(color: Colors.white70, fontSize: 11, fontWeight: FontWeight.w700, letterSpacing: 0.5)),
          ],
        ),
        const SizedBox(height: 8),
        Text(value, style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w900, fontSize: 24)),
      ],
    );
  }

  Widget _buildHolidayCard() {
    return Container(
      margin: const EdgeInsets.only(bottom: 15),
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.red[50],
        borderRadius: BorderRadius.circular(22),
        border: Border.all(color: Colors.red.shade100, width: 1.5),
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(10),
            decoration: BoxDecoration(color: Colors.red[100], shape: BoxShape.circle),
            child: const Icon(Icons.event_busy_rounded, color: Colors.red, size: 20),
          ),
          const SizedBox(width: 15),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text("SISTEM LIBUR", style: TextStyle(color: Colors.red, fontWeight: FontWeight.w900, fontSize: 11, letterSpacing: 0.5)),
                Text(holidayName?.toUpperCase() ?? 'HARI MINGGU', style: TextStyle(color: Colors.red[800], fontWeight: FontWeight.w700, fontSize: 14)),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildActionCard(String title, String desc, IconData icon, Color color, {required bool enabled, required String statusLabel, required VoidCallback onTap}) {
    bool isDone = statusLabel == "SELESAI";
    bool isOpen = statusLabel == "BUKA" || statusLabel == "TERSEDIA";

    return AnimatedOpacity(
      duration: const Duration(milliseconds: 300),
      opacity: enabled ? 1.0 : 0.7,
      child: Container(
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(25),
          boxShadow: [BoxShadow(color: Colors.black.withValues(alpha: 0.03), blurRadius: 15, offset: const Offset(0, 5))],
        ),
        child: Material(
          color: Colors.transparent,
          child: InkWell(
            onTap: enabled ? onTap : null,
            borderRadius: BorderRadius.circular(25),
            child: Padding(
              padding: const EdgeInsets.all(22),
              child: Row(
                children: [
                  Container(
                    padding: const EdgeInsets.all(14),
                    decoration: BoxDecoration(
                      color: (enabled ? color : Colors.grey).withValues(alpha: 0.12),
                      borderRadius: BorderRadius.circular(18),
                    ),
                    child: Icon(icon, color: enabled ? color : Colors.grey[400], size: 30),
                  ),
                  const SizedBox(width: 20),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(title, style: TextStyle(fontWeight: FontWeight.w800, fontSize: 17, color: enabled ? const Color(0xFF2E3E5C) : Colors.grey[400])),
                        const SizedBox(height: 5),
                        Text(desc, style: TextStyle(fontSize: 12, color: Colors.grey[500], fontWeight: FontWeight.w500, height: 1.2)),
                      ],
                    ),
                  ),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 7),
                    decoration: BoxDecoration(
                      color: isOpen ? Colors.green[50] : (isDone ? Colors.blue[50] : Colors.grey[100]),
                      borderRadius: BorderRadius.circular(12),
                    ),
                    child: Text(
                      statusLabel,
                      style: TextStyle(
                        fontSize: 10,
                        fontWeight: FontWeight.w900,
                        color: isOpen ? Colors.green : (isDone ? Colors.blue : Colors.grey[600]),
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }
}
