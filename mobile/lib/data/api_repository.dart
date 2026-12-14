import 'dart:io';
import 'dart:typed_data';

import 'package:open_filex/open_filex.dart';
import 'package:path_provider/path_provider.dart';

import '../core/api/api_client.dart';
import '../core/format.dart';
import 'models.dart';
import 'repository.dart';

/// Implementasi nyata: bicara ke API Laravel (/api/v1).
class ApiRepository implements Repository {
  ApiRepository(this.api);
  final ApiClient api;

  Map<String, dynamic> _m(dynamic v) => v is Map ? Map<String, dynamic>.from(v) : <String, dynamic>{};

  /// Ambil semua halaman (maks 5 halaman) dari endpoint paginasi Laravel.
  Future<List<T>> _all<T>(
    String path,
    T Function(Map<String, dynamic>) parse, {
    Map<String, dynamic>? query,
  }) async {
    final out = <T>[];
    var page = 1;
    var last = 1;
    do {
      final r = await api.get(path, query: {...?query, 'page': page});
      final data = r['data'];
      if (data is List) {
        out.addAll(data.whereType<Map>().map((e) => parse(Map<String, dynamic>.from(e))));
      }
      last = (_m(r['meta'])['last_page'] as num?)?.toInt() ?? 1;
      page++;
    } while (page <= last && page <= 5);
    return out;
  }

  // ---------- sesi ----------
  @override
  Future<Meta> meta() async => Meta.fromJson(await api.get('/meta'));

  @override
  Future<AppUser?> restoreSession() async {
    await api.loadToken();
    if (api.token == null) return null;
    try {
      return await me();
    } on ApiException catch (e) {
      if (e.isUnauthorized) {
        await api.clearToken();
        return null;
      }
      rethrow;
    }
  }

  @override
  Future<AppUser> login(String email, String password) async {
    final r = await api.post('/auth/login', data: {
      'email': email,
      'password': password,
      'device_name': 'srt-mobile',
    });
    await api.saveToken(r['token'] as String);
    return AppUser.fromJson(_m(r['user']));
  }

  @override
  Future<AppUser> register(Map<String, String> data) async {
    final r = await api.post('/auth/register', data: {...data, 'device_name': 'srt-mobile'});
    await api.saveToken(r['token'] as String);
    return AppUser.fromJson(_m(r['user']));
  }

  @override
  Future<AppUser> me() async => AppUser.fromJson(_m((await api.get('/me'))['user']));

  @override
  Future<void> logout() async {
    try {
      await api.post('/auth/logout');
    } catch (_) {
      // token mungkin sudah tidak valid; abaikan
    }
    await api.clearToken();
  }

  // ---------- verifikasi ----------
  @override
  Future<VerificationInfo> verificationInfo() async =>
      VerificationInfo.fromJson(await api.get('/verification'));

  @override
  Future<void> submitVerification({
    required Map<String, String> fields,
    required String kkPath,
    required String ktpPath,
  }) async {
    await api.postMultipart('/verification', fields: fields, files: {'kk_photo': kkPath, 'ktp_photo': ktpPath});
  }

  // ---------- warga ----------
  @override
  Future<WargaDashboard> dashboard() async => WargaDashboard.fromJson(await api.get('/dashboard'));

  @override
  Future<Family> family() async => Family.fromJson(_m((await api.get('/family'))['family']));

  @override
  Future<List<Letter>> letters({String? status}) =>
      _all('/letters', Letter.fromJson, query: {if (status != null) 'status': status});

  @override
  Future<Letter> createLetter({
    required String type,
    String? memberId,
    required String purpose,
    required String attachmentPath,
  }) async {
    final r = await api.postMultipart('/letters', fields: {
      'letter_type': type,
      if (memberId != null) 'family_member_id': memberId,
      'purpose_description': purpose,
    }, files: {
      'attachment': attachmentPath,
    });
    return Letter.fromJson(_m(r['letter']));
  }

  @override
  Future<Letter> letter(int id) async => Letter.fromJson(_m((await api.get('/letters/$id'))['letter']));

  @override
  Future<List<Complaint>> complaints({String? status}) =>
      _all('/complaints', Complaint.fromJson, query: {if (status != null) 'status': status});

  @override
  Future<Complaint> createComplaint({
    required String category,
    required String title,
    required String description,
    String? photoPath,
    double? lat,
    double? lng,
    String? locationText,
  }) async {
    final r = await api.postMultipart('/complaints', fields: {
      'category': category,
      'title': title,
      'description': description,
      if (lat != null) 'latitude': lat,
      if (lng != null) 'longitude': lng,
      if (locationText != null && locationText.isNotEmpty) 'location_text': locationText,
    }, files: {
      if (photoPath != null) 'photo': photoPath,
    });
    return Complaint.fromJson(_m(r['complaint']));
  }

  @override
  Future<Complaint> complaint(int id) async =>
      Complaint.fromJson(_m((await api.get('/complaints/$id'))['complaint']));

  @override
  Future<List<Guest>> guests() => _all('/guests', Guest.fromJson);

  @override
  Future<Guest> createGuest(Map<String, String> data) async =>
      Guest.fromJson(_m((await api.post('/guests', data: data))['guest']));

  @override
  Future<Guest> cancelGuest(int id, {String? note}) async =>
      Guest.fromJson(_m((await api.post('/guests/$id/cancel', data: {'note': note}))['guest']));

  @override
  Future<BillsResult> bills({String? filter}) async {
    final bills = <Bill>[];
    var outstanding = 0;
    var page = 1;
    var last = 1;
    do {
      final r = await api.get('/dues', query: {if (filter != null) 'filter': filter, 'page': page});
      bills.addAll((r['data'] as List? ?? const []).whereType<Map>().map((e) => Bill.fromJson(Map<String, dynamic>.from(e))));
      outstanding = (r['outstanding_total'] as num?)?.toInt() ?? outstanding;
      last = (_m(r['meta'])['last_page'] as num?)?.toInt() ?? 1;
      page++;
    } while (page <= last && page <= 5);
    return BillsResult(bills, outstanding);
  }

  @override
  Future<Bill> bill(int id) async => Bill.fromJson(_m((await api.get('/dues/$id'))['bill']));

  @override
  Future<Bill> payBill({
    required int billId,
    required int amount,
    required DateTime paidAt,
    required String proofPath,
  }) async {
    final r = await api.postMultipart('/dues/$billId/pay', fields: {
      'paid_amount': amount,
      'paid_at': tglApi(paidAt),
    }, files: {
      'proof': proofPath,
    });
    return Bill.fromJson(_m(r['bill']));
  }

  @override
  Future<List<Announcement>> announcements() => _all('/announcements', Announcement.fromJson);

  @override
  Future<List<EventItem>> events() async {
    final r = await api.get('/events');
    return (r['data'] as List? ?? const []).whereType<Map>().map((e) => EventItem.fromJson(Map<String, dynamic>.from(e))).toList();
  }

  // ---------- pengurus ----------
  @override
  Future<AdminDashboard> adminDashboard() async => AdminDashboard.fromJson(await api.get('/admin/dashboard'));

  @override
  Future<QueueData> queue() async => QueueData.fromJson(await api.get('/admin/queue'));

  @override
  Future<Verification> verification(int id) async =>
      Verification.fromJson(_m((await api.get('/admin/verifications/$id'))['verification']));

  @override
  Future<Verification> approveVerification(int id) async =>
      Verification.fromJson(_m((await api.post('/admin/verifications/$id/approve'))['verification']));

  @override
  Future<Verification> rejectVerification(int id, String notes) async => Verification.fromJson(
      _m((await api.post('/admin/verifications/$id/reject', data: {'admin_notes': notes}))['verification']));

  @override
  Future<Letter> adminLetter(int id) async => Letter.fromJson(_m((await api.get('/admin/letters/$id'))['letter']));

  @override
  Future<Letter> processLetter(int id) async =>
      Letter.fromJson(_m((await api.post('/admin/letters/$id/process'))['letter']));

  @override
  Future<Letter> approveLetter(int id) async =>
      Letter.fromJson(_m((await api.post('/admin/letters/$id/approve'))['letter']));

  @override
  Future<Letter> rejectLetter(int id, String reason) async =>
      Letter.fromJson(_m((await api.post('/admin/letters/$id/reject', data: {'rejection_reason': reason}))['letter']));

  @override
  Future<Complaint> adminComplaint(int id) async =>
      Complaint.fromJson(_m((await api.get('/admin/complaints/$id'))['complaint']));

  @override
  Future<Complaint> updateComplaintStatus(int id, String status, String? note) async => Complaint.fromJson(
      _m((await api.post('/admin/complaints/$id/status', data: {'status': status, 'note': note}))['complaint']));

  @override
  Future<Payment> payment(int id) async => Payment.fromJson(_m((await api.get('/admin/dues/payments/$id'))['payment']));

  @override
  Future<Payment> verifyPayment(int id) async =>
      Payment.fromJson(_m((await api.post('/admin/dues/payments/$id/verify'))['payment']));

  @override
  Future<Payment> rejectPayment(int id, String notes) async => Payment.fromJson(
      _m((await api.post('/admin/dues/payments/$id/reject', data: {'admin_notes': notes}))['payment']));

  @override
  Future<List<Family>> families({String? q, String? category}) => _all('/admin/families', Family.fromJson,
      query: {if (q != null && q.isNotEmpty) 'q': q, if (category != null) 'category': category});

  @override
  Future<Family> adminFamily(int id) async => Family.fromJson(_m((await api.get('/admin/families/$id'))['family']));

  @override
  Future<Analytics> analytics(String period) async =>
      Analytics.fromJson(await api.get('/admin/analytics', query: {'period': period}));

  @override
  Future<List<ActivityItem>> activity() => _all('/admin/activity', ActivityItem.fromJson);

  @override
  Future<List<Announcement>> adminAnnouncements() => _all('/admin/announcements', Announcement.fromJson);

  @override
  Future<Announcement> createAnnouncement({
    required String title,
    required String content,
    required String priority,
  }) async =>
      Announcement.fromJson(_m((await api.post('/admin/announcements', data: {
        'title': title,
        'content': content,
        'priority': priority,
      }))['announcement']));

  // ---------- berkas ----------
  @override
  Future<Uint8List?> fileBytes(String path) async {
    try {
      final b = await api.bytes(path);
      return b.isEmpty ? null : b;
    } on ApiException {
      return null;
    }
  }

  @override
  Future<void> openFile(String path, String filename) async {
    final dir = await getTemporaryDirectory();
    final safe = filename.replaceAll(RegExp(r'[^A-Za-z0-9._-]'), '_');
    final file = File('${dir.path}/$safe');
    await api.download(path, file.path);
    await OpenFilex.open(file.path);
  }
}
