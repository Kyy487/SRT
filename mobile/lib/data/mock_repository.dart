import 'dart:typed_data';

import '../core/api/api_client.dart';
import 'models.dart';
import 'repository.dart';

/// Data tiruan di memori. Dipakai saat `USE_MOCK=true` (default) supaya
/// seluruh UI bisa dicoba tanpa backend.
///
/// Akun demo (kata sandi bebas, asal tidak kosong):
///   warga@srt.test     -> warga terverifikasi
///   pengurus@srt.test  -> pengurus RT
///   baru@srt.test      -> warga yang belum verifikasi
class MockRepository implements Repository {
  MockRepository() {
    _seed();
  }

  AppUser? _session;
  String _baruStatus = 'unverified';
  int _seq = 100;

  final _family = const Family(
    id: 1,
    noKk: '3273 •••• •••• 0001',
    head: 'Budi Santoso',
    addressBlock: 'Jl. Mawar No. 12 · RT 03 / RW 05',
    occupancyLabel: 'Warga Tetap',
    bansos: false,
    membersCount: 4,
    usersCount: 2,
    members: [
      Member(id: 1, fullName: 'Budi Santoso', nik: '3273••••••••0001', genderLabel: 'Laki-laki', birthDate: null, age: 42, relationshipLabel: 'Kepala Keluarga', occupation: 'Karyawan swasta'),
      Member(id: 2, fullName: 'Sari Lestari', nik: '3273••••••••0002', genderLabel: 'Perempuan', birthDate: null, age: 39, relationshipLabel: 'Istri', occupation: 'Guru'),
      Member(id: 3, fullName: 'Raka Pratama', nik: '3273••••••••0003', genderLabel: 'Laki-laki', birthDate: null, age: 14, relationshipLabel: 'Anak', occupation: 'Pelajar'),
      Member(id: 4, fullName: 'Naya Pratama', nik: '3273••••••••0004', genderLabel: 'Perempuan', birthDate: null, age: 8, relationshipLabel: 'Anak', occupation: 'Pelajar'),
    ],
  );

  late AppUser _warga;
  late AppUser _pengurus;
  late AppUser _baru;
  late List<Letter> _letters;
  late List<Complaint> _complaints;
  late List<Bill> _bills;
  late List<Payment> _payments;
  late List<Guest> _guests;
  late List<Announcement> _announcements;
  late List<EventItem> _events;
  late List<Verification> _verifs;
  late List<ActivityItem> _activity;
  late List<Family> _families;

  Future<void> _wait() => Future<void>.delayed(const Duration(milliseconds: 250));
  DateTime _ago(Duration d) => DateTime.now().subtract(d);

  void _seed() {
    _warga = AppUser(id: 1, name: 'Budi Santoso', email: 'warga@srt.test', phone: '6281200000001', role: 'warga', jabatanLabel: null, verificationStatus: 'approved', verificationLabel: 'Terverifikasi', family: _family);
    _pengurus = const AppUser(id: 2, name: 'Pak Hendra', email: 'pengurus@srt.test', phone: '6281200000002', role: 'pengurus', jabatanLabel: 'Ketua RT', verificationStatus: 'approved', verificationLabel: 'Terverifikasi', family: null);
    _baru = AppUser(id: 3, name: 'Warga Baru', email: 'baru@srt.test', phone: '6281200000003', role: 'warga', jabatanLabel: null, verificationStatus: 'unverified', verificationLabel: 'Belum Verifikasi', family: _family);

    _letters = [
      Letter(id: 1, type: 'domisili', typeLabel: 'Surat Keterangan Domisili', status: 'selesai', statusLabel: 'Selesai', purpose: 'Melamar pekerjaan', number: '012/RT03/XII/2026', verifyUrl: 'https://srt.example/verify/abc123', hasPdf: true, hasAttachment: true, approvedAt: _ago(const Duration(days: 4)), createdAt: _ago(const Duration(days: 4, hours: 5)), applicantName: 'Budi Santoso', applicantAddress: 'Jl. Mawar No. 12'),
      Letter(id: 2, type: 'ktp_kk', typeLabel: 'Pengantar KTP/KK Baru', status: 'diproses', statusLabel: 'Diproses', purpose: 'KTP baru anak', hasAttachment: true, createdAt: _ago(const Duration(days: 2)), applicantName: 'Budi Santoso', applicantAddress: 'Jl. Mawar No. 12'),
      Letter(id: 3, type: 'usaha', typeLabel: 'Surat Keterangan Usaha', status: 'menunggu_verifikasi', statusLabel: 'Menunggu Verifikasi', purpose: 'Pengajuan KUR', hasAttachment: true, createdAt: _ago(const Duration(hours: 5)), applicantName: 'Andi Pratama', applicantAddress: 'Jl. Mawar No. 14'),
      Letter(id: 4, type: 'skck', typeLabel: 'Pengantar SKCK', status: 'ditolak', statusLabel: 'Ditolak', purpose: 'Melamar kerja', rejectionReason: 'Foto KK kurang jelas. Mohon unggah ulang.', hasAttachment: true, createdAt: _ago(const Duration(days: 9)), applicantName: 'Budi Santoso', applicantAddress: 'Jl. Mawar No. 12'),
    ];

    _complaints = [
      Complaint(id: 1, category: 'infrastruktur', categoryLabel: 'Infrastruktur', title: 'Lampu jalan mati Gang 3', description: 'Sudah 3 malam lampu mati, jalan gelap dan rawan. Mohon segera diperbaiki.', status: 'diproses', statusLabel: 'Diproses', locationText: 'Gang 3, RT 03', createdAt: _ago(const Duration(days: 1)), reporterName: 'Budi Santoso', reporterAddress: 'Jl. Mawar No. 12', updates: [ComplaintUpdate('baru', null, 'Budi Santoso', _ago(const Duration(days: 1))), ComplaintUpdate('diproses', 'Sedang dikoordinasikan dengan PLN.', 'Pak Hendra', _ago(const Duration(hours: 20)))], transitions: const [Option('selesai', 'Selesai'), Option('ditolak', 'Ditolak')]),
      Complaint(id: 2, category: 'kebersihan', categoryLabel: 'Kebersihan', title: 'Sampah menumpuk di pos ronda', description: 'Sampah belum diangkut seminggu.', status: 'baru', statusLabel: 'Baru', createdAt: _ago(const Duration(hours: 3)), reporterName: 'Sari Lestari', reporterAddress: 'Jl. Mawar No. 12', updates: [ComplaintUpdate('baru', null, 'Sari Lestari', _ago(const Duration(hours: 3)))], transitions: const [Option('diproses', 'Diproses'), Option('ditolak', 'Ditolak')]),
      Complaint(id: 3, category: 'keamanan', categoryLabel: 'Keamanan', title: 'Suara bising malam hari', description: 'Ada kumpul-kumpul sampai larut malam.', status: 'selesai', statusLabel: 'Selesai', createdAt: _ago(const Duration(days: 10)), reporterName: 'Budi Santoso', reporterAddress: 'Jl. Mawar No. 12', updates: [ComplaintUpdate('selesai', 'Sudah ditegur dan disepakati jam malam.', 'Pak Hendra', _ago(const Duration(days: 8)))]),
    ];

    final dec = Bill(id: 1, type: 'sampah', typeLabel: 'Iuran Sampah', periodLabel: 'Desember 2026', amount: 15000, paid: 0, outstanding: 15000, dueDate: DateTime.now().add(const Duration(days: 3)), status: 'belum_bayar', statusLabel: 'Belum Bayar', familyHead: 'Budi Santoso', familyAddress: 'Jl. Mawar No. 12');
    final kas = Bill(id: 2, type: 'kas', typeLabel: 'Kas RT', periodLabel: 'Desember 2026', amount: 10000, paid: 5000, outstanding: 5000, dueDate: DateTime.now().add(const Duration(days: 3)), status: 'sebagian', statusLabel: 'Dibayar Sebagian', familyHead: 'Budi Santoso', familyAddress: 'Jl. Mawar No. 12');
    final nov = Bill(id: 3, type: 'sampah', typeLabel: 'Iuran Sampah', periodLabel: 'November 2026', amount: 15000, paid: 15000, outstanding: 0, dueDate: _ago(const Duration(days: 28)), status: 'lunas', statusLabel: 'Lunas', familyHead: 'Budi Santoso', familyAddress: 'Jl. Mawar No. 12');
    _bills = [dec, kas, nov];

    _payments = [
      Payment(id: 1, paidAmount: 15000, paidAt: _ago(const Duration(days: 30)), status: 'verified', statusLabel: 'Terverifikasi', hasProof: true, createdAt: _ago(const Duration(days: 30)), bill: nov),
      Payment(id: 2, paidAmount: 15000, paidAt: _ago(const Duration(hours: 4)), status: 'pending', statusLabel: 'Menunggu Verifikasi', hasProof: true, createdAt: _ago(const Duration(hours: 4)), bill: const Bill(id: 9, type: 'sampah', typeLabel: 'Iuran Sampah', periodLabel: 'Desember 2026', amount: 15000, paid: 0, outstanding: 15000, dueDate: null, status: 'belum_bayar', statusLabel: 'Belum Bayar', hasPending: true, familyHead: 'Sari Lestari', familyAddress: 'Jl. Melati No. 3')),
    ];

    _guests = [
      Guest(id: 1, name: 'Rina Wulandari', phone: '6281211112222', count: 2, address: 'Bandung', purpose: 'Kunjungan keluarga', visitAt: DateTime.now().add(const Duration(days: 1)), leaveAt: DateTime.now().add(const Duration(days: 3)), plate: 'D 1234 AB', notes: null, status: 'dilaporkan', statusLabel: 'Dilaporkan'),
      Guest(id: 2, name: 'Dodi Prakoso', phone: '6281233334444', count: 1, address: 'Cimahi', purpose: 'Rekan kerja', visitAt: _ago(const Duration(days: 10)), leaveAt: null, plate: null, notes: null, status: 'selesai', statusLabel: 'Selesai'),
    ];

    _announcements = [
      Announcement(id: 1, title: 'Kerja bakti Minggu pagi', content: 'Seluruh warga diharapkan hadir pukul 06.30 membawa alat kebersihan.', priority: 'penting', priorityLabel: 'Penting', publishedAt: _ago(const Duration(days: 2)), author: 'Pak Hendra'),
      Announcement(id: 2, title: 'Iuran Desember dibuka', content: 'Pembayaran iuran bulan Desember dapat dilakukan melalui aplikasi.', priority: 'normal', priorityLabel: 'Normal', publishedAt: _ago(const Duration(days: 3)), author: 'Pak Hendra'),
    ];

    _events = [
      EventItem(id: 1, title: 'Rapat warga RW 05', categoryLabel: 'Rapat', location: 'Balai warga', start: DateTime.now().add(const Duration(days: 6, hours: 2)), end: DateTime.now().add(const Duration(days: 6, hours: 4))),
      EventItem(id: 2, title: 'Posyandu balita', categoryLabel: 'Posyandu', location: 'Pos RT 03', start: DateTime.now().add(const Duration(days: 12)), end: DateTime.now().add(const Duration(days: 12, hours: 3))),
    ];

    _verifs = [
      Verification(id: 1, status: 'pending', statusLabel: 'Menunggu', createdAt: _ago(const Duration(minutes: 10)), nikLast4: '0004', gender: 'P', birthDate: '1995-03-12', relationship: 'kepala_keluarga', requesterName: 'Rina Wulandari', requesterEmail: 'rina@email.com', requesterPhone: '6285711112222', noKk: '3273 •••• •••• 0007', addressBlock: 'Jl. Melati No. 5'),
    ];

    _activity = [
      ActivityItem(1, 'verification.approve', 'Menyetujui verifikasi akun Dewi Anggraeni', 'Pak Hendra', _ago(const Duration(hours: 2))),
      ActivityItem(2, 'letter.approve', 'Menerbitkan surat 012/RT03/XII/2026', 'Bu Ratna', _ago(const Duration(hours: 5))),
      ActivityItem(3, 'dues.verify', 'Memverifikasi pembayaran iuran Sari L.', 'Pak Joko', _ago(const Duration(days: 1))),
      ActivityItem(4, 'complaint.transition', 'Mengubah status pengaduan #1 menjadi diproses', 'Pak Hendra', _ago(const Duration(days: 1))),
    ];

    _families = [
      _family,
      const Family(id: 2, noKk: '3273 •••• •••• 0002', head: 'Andi Pratama', addressBlock: 'Jl. Mawar No. 14', occupancyLabel: 'Warga Tetap', bansos: false, membersCount: 3, usersCount: 1),
      const Family(id: 3, noKk: '3273 •••• •••• 0003', head: 'Dewi Anggraeni', addressBlock: 'Jl. Melati No. 3', occupancyLabel: 'Kontrak', bansos: false, membersCount: 2, usersCount: 1),
      const Family(id: 4, noKk: '3273 •••• •••• 0007', head: 'Rina Wulandari', addressBlock: 'Jl. Melati No. 5', occupancyLabel: 'Kos', bansos: false, membersCount: 1, usersCount: 1),
      const Family(id: 5, noKk: '3273 •••• •••• 0009', head: 'Joko Susilo', addressBlock: 'Jl. Kenanga No. 8', occupancyLabel: 'Warga Tetap', bansos: true, membersCount: 5, usersCount: 1),
    ];
  }

  // ---------- sesi ----------
  @override
  Future<Meta> meta() async => const Meta(
        letterTypes: [Option('domisili', 'Surat Keterangan Domisili'), Option('ktp_kk', 'Pengantar KTP/KK Baru'), Option('skck', 'Pengantar SKCK'), Option('usaha', 'Surat Keterangan Usaha'), Option('kematian', 'Surat Keterangan Kematian')],
        complaintCategories: [Option('infrastruktur', 'Infrastruktur'), Option('kebersihan', 'Kebersihan'), Option('keamanan', 'Keamanan'), Option('sosial', 'Sosial'), Option('lain', 'Lain-lain')],
        genders: [Option('L', 'Laki-laki'), Option('P', 'Perempuan')],
        relationships: [Option('kepala_keluarga', 'Kepala Keluarga'), Option('istri', 'Istri'), Option('anak', 'Anak'), Option('famili_lain', 'Famili Lain')],
        occupancyStatuses: [Option('tetap', 'Warga Tetap'), Option('kontrak', 'Kontrak'), Option('kos', 'Kos')],
        announcementPriorities: [Option('normal', 'Normal'), Option('penting', 'Penting'), Option('darurat', 'Darurat')],
      );

  @override
  Future<AppUser?> restoreSession() async => null;

  @override
  Future<AppUser> login(String email, String password) async {
    await _wait();
    if (password.isEmpty) throw ApiException('Email atau kata sandi salah.', status: 422);
    final e = email.toLowerCase();
    if (e.contains('pengurus')) return _session = _pengurus;
    if (e.contains('baru')) return _session = _currentBaru();
    return _session = _warga;
  }

  AppUser _currentBaru() => AppUser(
        id: _baru.id,
        name: _baru.name,
        email: _baru.email,
        phone: _baru.phone,
        role: 'warga',
        jabatanLabel: null,
        verificationStatus: _baruStatus,
        verificationLabel: _baruStatus == 'pending' ? 'Menunggu Verifikasi' : (_baruStatus == 'approved' ? 'Terverifikasi' : 'Belum Verifikasi'),
        family: _family,
      );

  @override
  Future<AppUser> register(Map<String, String> data) async {
    await _wait();
    return _session = _currentBaru();
  }

  @override
  Future<AppUser> me() async {
    await _wait();
    final s = _session;
    if (s == null) throw ApiException('Unauthenticated.', status: 401);
    if (s.email == _baru.email) return _session = _currentBaru();
    return s;
  }

  @override
  Future<void> logout() async {
    _session = null;
  }

  // ---------- verifikasi ----------
  @override
  Future<VerificationInfo> verificationInfo() async {
    await _wait();
    final label = _baruStatus == 'pending' ? 'Menunggu Verifikasi' : 'Belum Verifikasi';
    return VerificationInfo(_baruStatus, label, null);
  }

  @override
  Future<void> submitVerification({required Map<String, String> fields, required String kkPath, required String ktpPath}) async {
    await _wait();
    _baruStatus = 'pending';
  }

  // ---------- warga ----------
  @override
  Future<WargaDashboard> dashboard() async {
    await _wait();
    final out = _bills.where((b) => !b.isPaid).fold<int>(0, (a, b) => a + b.outstanding);
    return WargaDashboard(
      user: _warga,
      outstandingTotal: out,
      nextBill: _bills.firstWhere((b) => !b.isPaid, orElse: () => _bills.first),
      openComplaints: _complaints.where((c) => c.status == 'baru' || c.status == 'diproses').length,
      activeLetters: _letters.where((l) => l.status == 'menunggu_verifikasi' || l.status == 'diproses').length,
      todayGuests: 0,
      recentLetters: _letters.take(5).toList(),
      announcements: _announcements.take(3).toList(),
      events: _events,
    );
  }

  @override
  Future<Family> family() async {
    await _wait();
    return _family;
  }

  @override
  Future<List<Letter>> letters({String? status}) async {
    await _wait();
    return _letters.where((l) => l.applicantName == 'Budi Santoso' && (status == null || l.status == status)).toList();
  }

  @override
  Future<Letter> createLetter({required String type, String? memberId, required String purpose, required String attachmentPath}) async {
    await _wait();
    final meta = await this.meta();
    final label = meta.letterTypes.firstWhere((o) => o.value == type, orElse: () => Option(type, type)).label;
    final l = Letter(id: ++_seq, type: type, typeLabel: label, status: 'menunggu_verifikasi', statusLabel: 'Menunggu Verifikasi', purpose: purpose, hasAttachment: true, createdAt: DateTime.now(), applicantName: 'Budi Santoso', applicantAddress: 'Jl. Mawar No. 12');
    _letters.insert(0, l);
    return l;
  }

  @override
  Future<Letter> letter(int id) async {
    await _wait();
    return _letters.firstWhere((l) => l.id == id);
  }

  @override
  Future<List<Complaint>> complaints({String? status}) async {
    await _wait();
    return _complaints.where((c) => status == null || c.status == status).toList();
  }

  @override
  Future<Complaint> createComplaint({required String category, required String title, required String description, String? photoPath, double? lat, double? lng, String? locationText}) async {
    await _wait();
    final meta = await this.meta();
    final label = meta.complaintCategories.firstWhere((o) => o.value == category, orElse: () => Option(category, category)).label;
    final c = Complaint(id: ++_seq, category: category, categoryLabel: label, title: title, description: description, status: 'baru', statusLabel: 'Baru', locationText: locationText, lat: lat, lng: lng, hasPhoto: photoPath != null, createdAt: DateTime.now(), reporterName: 'Budi Santoso', reporterAddress: 'Jl. Mawar No. 12', updates: [ComplaintUpdate('baru', null, 'Budi Santoso', DateTime.now())], transitions: const [Option('diproses', 'Diproses'), Option('ditolak', 'Ditolak')]);
    _complaints.insert(0, c);
    return c;
  }

  @override
  Future<Complaint> complaint(int id) async {
    await _wait();
    return _complaints.firstWhere((c) => c.id == id);
  }

  @override
  Future<List<Guest>> guests() async {
    await _wait();
    return List.of(_guests);
  }

  @override
  Future<Guest> createGuest(Map<String, String> d) async {
    await _wait();
    final g = Guest(id: ++_seq, name: d['guest_name'] ?? '', phone: d['guest_phone'] ?? '', count: int.tryParse(d['guest_count'] ?? '1') ?? 1, address: d['guest_address'] ?? '', purpose: d['purpose'] ?? '', visitAt: DateTime.tryParse((d['visit_at'] ?? '').replaceFirst(' ', 'T')), leaveAt: DateTime.tryParse((d['leave_at'] ?? '').replaceFirst(' ', 'T')), plate: d['vehicle_plate'], notes: d['notes'], status: 'dilaporkan', statusLabel: 'Dilaporkan');
    _guests.insert(0, g);
    return g;
  }

  @override
  Future<Guest> cancelGuest(int id, {String? note}) async {
    await _wait();
    final i = _guests.indexWhere((g) => g.id == id);
    final o = _guests[i];
    final g = Guest(id: o.id, name: o.name, phone: o.phone, count: o.count, address: o.address, purpose: o.purpose, visitAt: o.visitAt, leaveAt: o.leaveAt, plate: o.plate, notes: o.notes, status: 'dibatalkan', statusLabel: 'Dibatalkan');
    _guests[i] = g;
    return g;
  }

  @override
  Future<BillsResult> bills({String? filter}) async {
    await _wait();
    final list = _bills.where((b) => filter == 'unpaid' ? !b.isPaid : (filter == 'paid' ? b.isPaid : true)).toList();
    final out = _bills.where((b) => !b.isPaid).fold<int>(0, (a, b) => a + b.outstanding);
    return BillsResult(list, out);
  }

  @override
  Future<Bill> bill(int id) async {
    await _wait();
    final b = _bills.firstWhere((b) => b.id == id);
    return Bill(id: b.id, type: b.type, typeLabel: b.typeLabel, periodLabel: b.periodLabel, amount: b.amount, paid: b.paid, outstanding: b.outstanding, dueDate: b.dueDate, status: b.status, statusLabel: b.statusLabel, hasPending: b.hasPending, familyHead: b.familyHead, familyAddress: b.familyAddress, payments: _payments.where((p) => p.bill?.id == b.id).toList());
  }

  @override
  Future<Bill> payBill({required int billId, required int amount, required DateTime paidAt, required String proofPath}) async {
    await _wait();
    final i = _bills.indexWhere((b) => b.id == billId);
    final o = _bills[i];
    final updated = Bill(id: o.id, type: o.type, typeLabel: o.typeLabel, periodLabel: o.periodLabel, amount: o.amount, paid: o.paid, outstanding: o.outstanding, dueDate: o.dueDate, status: o.status, statusLabel: o.statusLabel, hasPending: true, familyHead: o.familyHead, familyAddress: o.familyAddress);
    _bills[i] = updated;
    _payments.insert(0, Payment(id: ++_seq, paidAmount: amount, paidAt: paidAt, status: 'pending', statusLabel: 'Menunggu Verifikasi', hasProof: true, createdAt: DateTime.now(), bill: updated));
    return bill(billId);
  }

  @override
  Future<List<Announcement>> announcements() async {
    await _wait();
    return List.of(_announcements);
  }

  @override
  Future<List<EventItem>> events() async {
    await _wait();
    return List.of(_events);
  }

  // ---------- pengurus ----------
  @override
  Future<AdminDashboard> adminDashboard() async {
    await _wait();
    final q = await queue();
    return AdminDashboard(
      user: _pengurus,
      families: _families.length * 8,
      citizens: 128,
      pendingVerifications: q.counts['verifikasi'] ?? 0,
      pendingLetters: q.counts['surat'] ?? 0,
      pendingComplaints: q.counts['pengaduan'] ?? 0,
      pendingPayments: q.counts['iuran'] ?? 0,
      todayGuests: 1,
      unpaidTotal: 1200000,
      monthBilled: 4300000,
      monthPaid: 3100000,
    );
  }

  @override
  Future<QueueData> queue() async {
    final items = <QueueItem>[
      for (final v in _verifs.where((v) => v.status == 'pending')) QueueItem('verifikasi', v.id, v.requesterName, 'Verifikasi akun', v.createdAt),
      for (final l in _letters.where((l) => l.status == 'menunggu_verifikasi' || l.status == 'diproses')) QueueItem('surat', l.id, l.typeLabel, '${l.applicantName} · Surat', l.createdAt),
      for (final c in _complaints.where((c) => c.status == 'baru')) QueueItem('pengaduan', c.id, c.title, '${c.categoryLabel} · Pengaduan', c.createdAt),
      for (final p in _payments.where((p) => p.status == 'pending')) QueueItem('iuran', p.id, '${p.bill?.typeLabel} · ${p.bill?.periodLabel}', '${p.bill?.familyHead} · Bukti iuran', p.createdAt),
    ]..sort((a, b) => (b.createdAt ?? DateTime(2000)).compareTo(a.createdAt ?? DateTime(2000)));
    final counts = <String, int>{};
    for (final i in items) {
      counts[i.type] = (counts[i.type] ?? 0) + 1;
    }
    return QueueData(counts, items);
  }

  @override
  Future<Verification> verification(int id) async {
    await _wait();
    return _verifs.firstWhere((v) => v.id == id);
  }

  Verification _setVerif(int id, String status, String label, String? notes) {
    final i = _verifs.indexWhere((v) => v.id == id);
    final o = _verifs[i];
    final v = Verification(id: o.id, status: status, statusLabel: label, adminNotes: notes, createdAt: o.createdAt, nikLast4: o.nikLast4, gender: o.gender, birthDate: o.birthDate, relationship: o.relationship, requesterName: o.requesterName, requesterEmail: o.requesterEmail, requesterPhone: o.requesterPhone, noKk: o.noKk, addressBlock: o.addressBlock);
    _verifs[i] = v;
    return v;
  }

  @override
  Future<Verification> approveVerification(int id) async {
    await _wait();
    return _setVerif(id, 'approved', 'Disetujui', null);
  }

  @override
  Future<Verification> rejectVerification(int id, String notes) async {
    await _wait();
    return _setVerif(id, 'rejected', 'Ditolak', notes);
  }

  @override
  Future<Letter> adminLetter(int id) => letter(id);

  Letter _setLetter(int id, String status, String label, {String? number, String? reason}) {
    final i = _letters.indexWhere((l) => l.id == id);
    final o = _letters[i];
    final l = Letter(id: o.id, type: o.type, typeLabel: o.typeLabel, status: status, statusLabel: label, purpose: o.purpose, number: number ?? o.number, verifyUrl: number != null ? 'https://srt.example/verify/mock$id' : o.verifyUrl, hasPdf: number != null || o.hasPdf, hasAttachment: o.hasAttachment, rejectionReason: reason, approvedAt: number != null ? DateTime.now() : o.approvedAt, createdAt: o.createdAt, memberName: o.memberName, applicantName: o.applicantName, applicantAddress: o.applicantAddress);
    _letters[i] = l;
    return l;
  }

  @override
  Future<Letter> processLetter(int id) async {
    await _wait();
    return _setLetter(id, 'diproses', 'Diproses');
  }

  @override
  Future<Letter> approveLetter(int id) async {
    await _wait();
    return _setLetter(id, 'selesai', 'Selesai', number: '0${13 + id}/RT03/XII/2026');
  }

  @override
  Future<Letter> rejectLetter(int id, String reason) async {
    await _wait();
    return _setLetter(id, 'ditolak', 'Ditolak', reason: reason);
  }

  @override
  Future<Complaint> adminComplaint(int id) => complaint(id);

  @override
  Future<Complaint> updateComplaintStatus(int id, String status, String? note) async {
    await _wait();
    final i = _complaints.indexWhere((c) => c.id == id);
    final o = _complaints[i];
    final label = {'diproses': 'Diproses', 'selesai': 'Selesai', 'ditolak': 'Ditolak'}[status] ?? status;
    final next = status == 'diproses' ? const [Option('selesai', 'Selesai'), Option('ditolak', 'Ditolak')] : const <Option>[];
    final c = Complaint(id: o.id, category: o.category, categoryLabel: o.categoryLabel, title: o.title, description: o.description, status: status, statusLabel: label, locationText: o.locationText, lat: o.lat, lng: o.lng, hasPhoto: o.hasPhoto, createdAt: o.createdAt, reporterName: o.reporterName, reporterAddress: o.reporterAddress, updates: [...o.updates, ComplaintUpdate(status, note, 'Pak Hendra', DateTime.now())], transitions: next);
    _complaints[i] = c;
    return c;
  }

  @override
  Future<Payment> payment(int id) async {
    await _wait();
    return _payments.firstWhere((p) => p.id == id);
  }

  Payment _setPayment(int id, String status, String label, String? notes) {
    final i = _payments.indexWhere((p) => p.id == id);
    final o = _payments[i];
    final p = Payment(id: o.id, paidAmount: o.paidAmount, paidAt: o.paidAt, status: status, statusLabel: label, adminNotes: notes, hasProof: o.hasProof, createdAt: o.createdAt, bill: o.bill);
    _payments[i] = p;
    return p;
  }

  @override
  Future<Payment> verifyPayment(int id) async {
    await _wait();
    return _setPayment(id, 'verified', 'Terverifikasi', null);
  }

  @override
  Future<Payment> rejectPayment(int id, String notes) async {
    await _wait();
    return _setPayment(id, 'rejected', 'Ditolak', notes);
  }

  @override
  Future<List<Family>> families({String? q, String? category}) async {
    await _wait();
    return _families.where((f) {
      final okQ = q == null || q.isEmpty || f.head.toLowerCase().contains(q.toLowerCase()) || f.addressBlock.toLowerCase().contains(q.toLowerCase());
      final okC = category == null || (category == 'bansos' ? f.bansos : true);
      return okQ && okC;
    }).toList();
  }

  @override
  Future<Family> adminFamily(int id) async {
    await _wait();
    final f = _families.firstWhere((f) => f.id == id);
    return f.members.isNotEmpty ? f : Family(id: f.id, noKk: f.noKk, head: f.head, addressBlock: f.addressBlock, occupancyLabel: f.occupancyLabel, bansos: f.bansos, membersCount: f.membersCount, usersCount: f.usersCount, members: [Member(id: 90 + f.id, fullName: f.head, nik: '3273••••••••00${f.id}0', genderLabel: 'Laki-laki', birthDate: null, age: 40, relationshipLabel: 'Kepala Keluarga')]);
  }

  @override
  Future<Analytics> analytics(String period) async {
    await _wait();
    return const Analytics(
      periodLabel: 'Bulan Ini',
      families: 41,
      members: 128,
      bansos: 4,
      age: [LabelCount('Balita', 9), LabelCount('Anak', 24), LabelCount('Produktif', 82), LabelCount('Lansia', 13)],
      lettersTotal: 25,
      letterStatus: [LabelCount('Menunggu Verifikasi', 4), LabelCount('Diproses', 3), LabelCount('Selesai', 16), LabelCount('Ditolak', 2)],
      letterTypes: [LabelCount('Domisili', 12), LabelCount('KTP/KK', 9), LabelCount('Usaha', 4)],
      billed: 4300000,
      paid: 3100000,
      outstanding: 1200000,
      collectionRate: 72.1,
      complaintsTotal: 16,
      complaintStatus: [LabelCount('Baru', 2), LabelCount('Diproses', 5), LabelCount('Selesai', 9), LabelCount('Ditolak', 0)],
      complaintCategories: [LabelCount('Infrastruktur', 8), LabelCount('Kebersihan', 5), LabelCount('Keamanan', 3)],
      guestsTotal: 14,
    );
  }

  @override
  Future<List<ActivityItem>> activity() async {
    await _wait();
    return List.of(_activity);
  }

  @override
  Future<List<Announcement>> adminAnnouncements() async {
    await _wait();
    return List.of(_announcements);
  }

  @override
  Future<Announcement> createAnnouncement({required String title, required String content, required String priority}) async {
    await _wait();
    final a = Announcement(id: ++_seq, title: title, content: content, priority: priority, priorityLabel: priority == 'penting' ? 'Penting' : (priority == 'darurat' ? 'Darurat' : 'Normal'), publishedAt: DateTime.now(), author: 'Pak Hendra');
    _announcements.insert(0, a);
    return a;
  }

  // ---------- berkas ----------
  @override
  Future<Uint8List?> fileBytes(String path) async => null;

  @override
  Future<void> openFile(String path, String filename) async {
    throw ApiException('Mode demo: unduhan berkas tidak tersedia.');
  }
}
