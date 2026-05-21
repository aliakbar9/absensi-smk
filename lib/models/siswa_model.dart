class Siswa {
  final int id;
  final String nis;
  final String nama;
  final String email;
  final String? jenisKelamin;
  final String? alamat;
  final String? noHp;
  final String? foto;
  final String kelas;
  final String jurusan;

  Siswa({
    required this.id,
    required this.nis,
    required this.nama,
    required this.email,
    this.jenisKelamin,
    this.alamat,
    this.noHp,
    this.foto,
    required this.kelas,
    required this.jurusan,
  });

  factory Siswa.fromJson(Map<String, dynamic> json) {
    return Siswa(
      id: json['id'],
      nis: json['nis'] ?? '',
      nama: json['nama'] ?? '',
      email: json['email'] ?? '',
      jenisKelamin: json['jenis_kelamin'],
      alamat: json['alamat'],
      noHp: json['no_hp'],
      foto: json['foto'],
      kelas: json['kelas'] != null ? json['kelas']['nama_kelas'] : '',
      jurusan: json['jurusan'] != null ? json['jurusan']['nama_jurusan'] : '',
    );
  }
}
