class Holiday {
  final int id;
  final String namaLibur;
  final DateTime tanggal;
  final DateTime? tanggalAkhir;
  final String? keterangan;

  Holiday({
    required this.id,
    required this.namaLibur,
    required this.tanggal,
    this.tanggalAkhir,
    this.keterangan,
  });

  factory Holiday.fromJson(Map<String, dynamic> json) {
    return Holiday(
      id: json['id'],
      namaLibur: json['nama_libur'],
      tanggal: DateTime.parse(json['tanggal']),
      tanggalAkhir: json['tanggal_akhir'] != null 
          ? DateTime.parse(json['tanggal_akhir']) 
          : null,
      keterangan: json['keterangan'],
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'nama_libur': namaLibur,
      'tanggal': tanggal.toIso8601String().split('T')[0],
      'tanggal_akhir': tanggalAkhir?.toIso8601String().split('T')[0],
      'keterangan': keterangan,
    };
  }
}
