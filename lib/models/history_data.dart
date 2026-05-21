class HistoryData {
  static List<Map<String, String>> records = [
    {"teacher": "Haikal Arrizky S.Pd", "title": "Matematika / X Tkj 1"},
    {"teacher": "Haikal Arrizky S.Pd", "title": "Bahasa Inggris / XI Tkj 1"},
  ];

  static void addRecord(String teacher, String title) {
    records.insert(0, {"teacher": teacher, "title": title});
  }
}
