class Jurusan {
  final int id;
  final String namaJurusan;

  Jurusan({required this.id, required this.namaJurusan});

  factory Jurusan.fromJson(Map<String, dynamic> json) {
    return Jurusan(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      namaJurusan: json['nama_jurusan'] ?? '',
    );
  }
}
