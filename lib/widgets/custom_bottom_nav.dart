import 'package:flutter/material.dart';
import '../utils/constants.dart';
import '../pages/home/home_page.dart';
import '../pages/home/history_page.dart';
import '../pages/home/profile_page.dart';

class CustomBottomNav extends StatelessWidget {
  final int currentIndex;
  final String? userName; // Dibuat nullable agar lebih aman
  const CustomBottomNav({super.key, required this.currentIndex, this.userName});

  @override
  Widget build(BuildContext context) {
    // Pastikan ada nilai default jika userName null
    final String safeName = userName ?? "User";

    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withValues(alpha: 0.05),
            blurRadius: 10,
            offset: const Offset(0, -5),
          ),
        ],
      ),
      child: BottomNavigationBar(
        currentIndex: currentIndex,
        selectedItemColor: kPrimaryColor,
        unselectedItemColor: Colors.grey,
        backgroundColor: Colors.white,
        type: BottomNavigationBarType.fixed,
        elevation: 0,
        selectedLabelStyle: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12),
        unselectedLabelStyle: const TextStyle(fontSize: 12),
        onTap: (i) {
          if (i == currentIndex) return; // Jangan pindah jika sudah di halaman yang sama

          if (i == 0) {
            Navigator.pushAndRemoveUntil(
              context,
              MaterialPageRoute(builder: (c) => HomePage(userName: safeName)),
              (route) => false,
            );
          } else if (i == 1) {
            Navigator.pushReplacement(
              context,
              MaterialPageRoute(builder: (c) => HistoryPage(userName: safeName)),
            );
          } else if (i == 2) {
            Navigator.pushReplacement(
              context,
              MaterialPageRoute(builder: (c) => ProfilePage(userName: safeName)),
            );
          }
        },
        items: const [
          BottomNavigationBarItem(icon: Icon(Icons.home_rounded), label: "Home"),
          BottomNavigationBarItem(icon: Icon(Icons.history_rounded), label: "Riwayat"),
          BottomNavigationBarItem(icon: Icon(Icons.person_rounded), label: "Profil"),
        ],
      ),
    );
  }
}
