/// Konfigurasi build-time.
///
///   flutter run                                   -> mode demo (data tiruan, tanpa server)
///   flutter run --dart-define=USE_MOCK=false \
///               --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
class Config {
  /// true = pakai MockRepository (tidak butuh backend).
  static const bool useMock = bool.fromEnvironment('USE_MOCK', defaultValue: true);

  /// Emulator Android memakai 10.0.2.2 untuk menjangkau localhost komputer.
  static const String baseUrl = String.fromEnvironment(
    'API_BASE_URL',
    defaultValue: 'http://10.0.2.2:8000/api/v1',
  );

  /// Rekening iuran yang ditampilkan di layar Bayar Iuran.
  /// TODO: pindahkan ke backend (endpoint /meta) bila rekening bisa berubah.
  static const String bankAccount = 'BCA 123 456 7890';
  static const String bankHolder = 'a.n. Kas RT 03 / RW 05';

  /// Kontak darurat di layar Layanan.
  /// TODO: ganti dengan nomor RT sebenarnya.
  static const List<(String, String)> emergencyContacts = [
    ('Ketua RT', '0812-0000-0001'),
    ('Ronda / Keamanan', '0812-0000-0002'),
    ('Ambulans', '119'),
  ];
}
