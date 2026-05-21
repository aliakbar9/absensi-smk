class Kelas {
  final int id;
  final int jurusanId;
  final String namaKelas;

  Kelas({required this.id, required this.jurusanId, required this.namaKelas});

  factory Kelas.fromJson(Map<String, dynamic> json) {
    return Kelas(
      id: json['id'] is String ? int.parse(json['id']) : json['id'],
      jurusanId: json['jurusan_id'] is String ? int.parse(json['jurusan_id']) : (json['jurusan_id'] ?? 0),
      namaKelas: json['nama_kelas'] ?? '',
    );
  }
}
