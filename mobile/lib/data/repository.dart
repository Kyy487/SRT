import 'dart:typed_data';

import 'models.dart';

/// Kontrak data aplikasi. Ada dua implementasi:
///  - [ApiRepository]  -> backend Laravel (/api/v1)
///  - [MockRepository] -> data tiruan untuk demo / pengembangan UI
abstract class Repository {
  // --- sesi ---
  Future<Meta> meta();
  Future<AppUser?> restoreSession();
  Future<AppUser> login(String email, String password);
  Future<AppUser> register(Map<String, String> data);
  Future<AppUser> me();
  Future<void> logout();

  // --- verifikasi akun (warga) ---
  Future<VerificationInfo> verificationInfo();
  Future<void> submitVerification({
    required Map<String, String> fields,
    required String kkPath,
    required String ktpPath,
  });

  // --- warga ---
  Future<WargaDashboard> dashboard();
  Future<Family> family();
  Future<List<Letter>> letters({String? status});
  Future<Letter> createLetter({
    required String type,
    String? memberId,
    required String purpose,
    required String attachmentPath,
  });
  Future<Letter> letter(int id);
  Future<List<Complaint>> complaints({String? status});
  Future<Complaint> createComplaint({
    required String category,
    required String title,
    required String description,
    String? photoPath,
    double? lat,
    double? lng,
    String? locationText,
  });
  Future<Complaint> complaint(int id);
  Future<List<Guest>> guests();
  Future<Guest> createGuest(Map<String, String> data);
  Future<Guest> cancelGuest(int id, {String? note});
  Future<BillsResult> bills({String? filter});
  Future<Bill> bill(int id);
  Future<Bill> payBill({
    required int billId,
    required int amount,
    required DateTime paidAt,
    required String proofPath,
  });
  Future<List<Announcement>> announcements();
  Future<List<EventItem>> events();

  // --- pengurus ---
  Future<AdminDashboard> adminDashboard();
  Future<QueueData> queue();
  Future<Verification> verification(int id);
  Future<Verification> approveVerification(int id);
  Future<Verification> rejectVerification(int id, String notes);
  Future<Letter> adminLetter(int id);
  Future<Letter> processLetter(int id);
  Future<Letter> approveLetter(int id);
  Future<Letter> rejectLetter(int id, String reason);
  Future<Complaint> adminComplaint(int id);
  Future<Complaint> updateComplaintStatus(int id, String status, String? note);
  Future<Payment> payment(int id);
  Future<Payment> verifyPayment(int id);
  Future<Payment> rejectPayment(int id, String notes);
  Future<List<Family>> families({String? q, String? category});
  Future<Family> adminFamily(int id);
  Future<Analytics> analytics(String period);
  Future<List<ActivityItem>> activity();
  Future<List<Announcement>> adminAnnouncements();
  Future<Announcement> createAnnouncement({
    required String title,
    required String content,
    required String priority,
  });

  // --- berkas (butuh token, jadi tidak bisa lewat Image.network biasa) ---
  /// Ambil byte gambar dari path relatif API. null bila tidak tersedia.
  Future<Uint8List?> fileBytes(String path);

  /// Unduh lalu buka berkas (mis. PDF surat).
  Future<void> openFile(String path, String filename);
}
