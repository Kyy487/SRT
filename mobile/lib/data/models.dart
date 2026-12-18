import '../core/format.dart';

// ---------- helper parsing ----------
int _i(dynamic v) => v is int ? v : (v is num ? v.toInt() : int.tryParse('${v ?? ''}') ?? 0);
String _s(dynamic v, [String d = '']) => v?.toString() ?? d;
String? _sn(dynamic v) => v?.toString();
bool _b(dynamic v) => v == true || v == 1 || v == '1';
double? _d(dynamic v) => v == null ? null : (v is num ? v.toDouble() : double.tryParse(v.toString()));
List<Map<String, dynamic>> _list(dynamic v) =>
    v is List ? v.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList() : <Map<String, dynamic>>[];

class Option {
  final String value;
  final String label;
  const Option(this.value, this.label);
  factory Option.fromJson(Map<String, dynamic> j) => Option(_s(j['value']), _s(j['label']));
}

List<Option> _opts(dynamic v) => _list(v).map(Option.fromJson).toList();

class Meta {
  final List<Option> letterTypes;
  final List<Option> complaintCategories;
  final List<Option> genders;
  final List<Option> relationships;
  final List<Option> occupancyStatuses;
  final List<Option> announcementPriorities;
  final String publicApiName;
  final String publicApiUrl;
  final String publicApiSource;
  final double rtOfficeLat;
  final double rtOfficeLng;
  final int slaTargetDays;
  final int guestReportHours;
  const Meta({
    required this.letterTypes,
    required this.complaintCategories,
    required this.genders,
    required this.relationships,
    required this.occupancyStatuses,
    required this.announcementPriorities,
    this.publicApiName = '',
    this.publicApiUrl = '',
    this.publicApiSource = '',
    this.rtOfficeLat = 0,
    this.rtOfficeLng = 0,
    this.slaTargetDays = 2,
    this.guestReportHours = 24,
  });
  factory Meta.fromJson(Map<String, dynamic> j) {
    final publicApi = j['public_api'] is Map ? Map<String, dynamic>.from(j['public_api']) : const <String, dynamic>{};
    final geo = j['geo'] is Map ? Map<String, dynamic>.from(j['geo']) : const <String, dynamic>{};
    final sla = j['sla'] is Map ? Map<String, dynamic>.from(j['sla']) : const <String, dynamic>{};
    return Meta(
      letterTypes: _opts(j['letter_types']),
      complaintCategories: _opts(j['complaint_categories']),
      genders: _opts(j['genders']),
      relationships: _opts(j['relationships']),
      occupancyStatuses: _opts(j['occupancy_statuses']),
      announcementPriorities: _opts(j['announcement_priorities']),
      publicApiName: _s(publicApi['name']),
      publicApiUrl: _s(publicApi['url']),
      publicApiSource: _s(publicApi['source']),
      rtOfficeLat: _d(geo['rt_office_lat']) ?? 0,
      rtOfficeLng: _d(geo['rt_office_lng']) ?? 0,
      slaTargetDays: _i(sla['target_days'] ?? 2),
      guestReportHours: _i(sla['guest_report_hours'] ?? 24),
    );
  }
}

class LabelCount {
  final String label;
  final int count;
  const LabelCount(this.label, this.count);
  factory LabelCount.fromJson(Map<String, dynamic> j) => LabelCount(_s(j['label']), _i(j['count']));
}

// ---------- user & keluarga ----------
class Member {
  final int id;
  final String fullName;
  final String nik;
  final String genderLabel;
  final DateTime? birthDate;
  final int age;
  final String relationshipLabel;
  final String? occupation;
  const Member({
    required this.id,
    required this.fullName,
    required this.nik,
    required this.genderLabel,
    required this.birthDate,
    required this.age,
    required this.relationshipLabel,
    this.occupation,
  });
  factory Member.fromJson(Map<String, dynamic> j) => Member(
        id: _i(j['id']),
        fullName: _s(j['full_name']),
        nik: _s(j['nik']),
        genderLabel: _s(j['gender_label']),
        birthDate: parseDt(j['birth_date']),
        age: _i(j['age']),
        relationshipLabel: _s(j['relationship_label']),
        occupation: _sn(j['occupation']),
      );
}

class Family {
  final int id;
  final String noKk;
  final String head;
  final String addressBlock;
  final String occupancyLabel;
  final bool bansos;
  final int membersCount;
  final int usersCount;
  final List<Member> members;
  const Family({
    required this.id,
    required this.noKk,
    required this.head,
    required this.addressBlock,
    required this.occupancyLabel,
    required this.bansos,
    this.membersCount = 0,
    this.usersCount = 0,
    this.members = const [],
  });
  factory Family.fromJson(Map<String, dynamic> j) {
    final m = _list(j['members']).map(Member.fromJson).toList();
    return Family(
      id: _i(j['id']),
      noKk: _s(j['no_kk']),
      head: _s(j['head_of_family_name']),
      addressBlock: _s(j['address_block']),
      occupancyLabel: _s(j['occupancy_label']),
      bansos: _b(j['is_bansos_recipient']),
      membersCount: j['members_count'] != null ? _i(j['members_count']) : m.length,
      usersCount: _i(j['users_count']),
      members: m,
    );
  }
}

class AppUser {
  final int id;
  final String name;
  final String email;
  final String phone;
  final String role;
  final String? jabatanLabel;
  final String verificationStatus;
  final String verificationLabel;
  final Family? family;
  const AppUser({
    required this.id,
    required this.name,
    required this.email,
    required this.phone,
    required this.role,
    required this.jabatanLabel,
    required this.verificationStatus,
    required this.verificationLabel,
    required this.family,
  });
  bool get isPengurus => role == 'pengurus';
  bool get isApproved => verificationStatus == 'approved';
  factory AppUser.fromJson(Map<String, dynamic> j) => AppUser(
        id: _i(j['id']),
        name: _s(j['name']),
        email: _s(j['email']),
        phone: _s(j['phone_whatsapp']),
        role: _s(j['role']),
        jabatanLabel: _sn(j['jabatan_label']),
        verificationStatus: _s(j['verification_status']),
        verificationLabel: _s(j['verification_label']),
        family: j['family'] is Map ? Family.fromJson(Map<String, dynamic>.from(j['family'])) : null,
      );
}

// ---------- surat ----------
class Letter {
  final int id;
  final String type;
  final String typeLabel;
  final String status;
  final String statusLabel;
  final String purpose;
  final String? number;
  final String? verifyUrl;
  final bool hasPdf;
  final bool hasAttachment;
  final String? rejectionReason;
  final DateTime? approvedAt;
  final DateTime? createdAt;
  final String? memberName;
  final String? applicantName;
  final String? applicantAddress;
  const Letter({
    required this.id,
    required this.type,
    required this.typeLabel,
    required this.status,
    required this.statusLabel,
    required this.purpose,
    this.number,
    this.verifyUrl,
    this.hasPdf = false,
    this.hasAttachment = false,
    this.rejectionReason,
    this.approvedAt,
    this.createdAt,
    this.memberName,
    this.applicantName,
    this.applicantAddress,
  });
  factory Letter.fromJson(Map<String, dynamic> j) {
    final a = j['applicant'] is Map ? Map<String, dynamic>.from(j['applicant']) : null;
    return Letter(
      id: _i(j['id']),
      type: _s(j['letter_type']),
      typeLabel: _s(j['letter_type_label']),
      status: _s(j['status']),
      statusLabel: _s(j['status_label']),
      purpose: _s(j['purpose_description']),
      number: _sn(j['letter_number']),
      verifyUrl: _sn(j['verify_url']),
      hasPdf: _b(j['has_pdf']),
      hasAttachment: _b(j['has_attachment']),
      rejectionReason: _sn(j['rejection_reason']),
      approvedAt: parseDt(j['approved_at']),
      createdAt: parseDt(j['created_at']),
      memberName: _sn(j['member_name']),
      applicantName: a == null ? null : _sn(a['name']),
      applicantAddress: a == null ? null : _sn(a['address_block']),
    );
  }
}

// ---------- pengaduan ----------
class ComplaintUpdate {
  final String status;
  final String? note;
  final String? actor;
  final DateTime? createdAt;
  const ComplaintUpdate(this.status, this.note, this.actor, this.createdAt);
  factory ComplaintUpdate.fromJson(Map<String, dynamic> j) =>
      ComplaintUpdate(_s(j['status']), _sn(j['note']), _sn(j['actor']), parseDt(j['created_at']));
}

class Complaint {
  final int id;
  final String category;
  final String categoryLabel;
  final String title;
  final String description;
  final String status;
  final String statusLabel;
  final String? locationText;
  final double? lat;
  final double? lng;
  final bool hasPhoto;
  final DateTime? createdAt;
  final String? reporterName;
  final String? reporterAddress;
  final List<ComplaintUpdate> updates;
  final List<Option> transitions;
  const Complaint({
    required this.id,
    required this.category,
    required this.categoryLabel,
    required this.title,
    required this.description,
    required this.status,
    required this.statusLabel,
    this.locationText,
    this.lat,
    this.lng,
    this.hasPhoto = false,
    this.createdAt,
    this.reporterName,
    this.reporterAddress,
    this.updates = const [],
    this.transitions = const [],
  });
  factory Complaint.fromJson(Map<String, dynamic> j) {
    final r = j['reporter'] is Map ? Map<String, dynamic>.from(j['reporter']) : null;
    return Complaint(
      id: _i(j['id']),
      category: _s(j['category']),
      categoryLabel: _s(j['category_label']),
      title: _s(j['title']),
      description: _s(j['description']),
      status: _s(j['status']),
      statusLabel: _s(j['status_label']),
      locationText: _sn(j['location_text']),
      lat: _d(j['latitude']),
      lng: _d(j['longitude']),
      hasPhoto: _b(j['has_photo']),
      createdAt: parseDt(j['created_at']),
      reporterName: r == null ? null : _sn(r['name']),
      reporterAddress: r == null ? null : _sn(r['address_block']),
      updates: _list(j['updates']).map(ComplaintUpdate.fromJson).toList(),
      transitions: _opts(j['transitions']),
    );
  }
}

// ---------- iuran ----------
class Payment {
  final int id;
  final int paidAmount;
  final DateTime? paidAt;
  final String status;
  final String statusLabel;
  final String? adminNotes;
  final bool hasProof;
  final DateTime? createdAt;
  final Bill? bill;
  const Payment({
    required this.id,
    required this.paidAmount,
    required this.paidAt,
    required this.status,
    required this.statusLabel,
    this.adminNotes,
    this.hasProof = false,
    this.createdAt,
    this.bill,
  });
  factory Payment.fromJson(Map<String, dynamic> j) => Payment(
        id: _i(j['id']),
        paidAmount: _i(j['paid_amount']),
        paidAt: parseDt(j['paid_at']),
        status: _s(j['status']),
        statusLabel: _s(j['status_label']),
        adminNotes: _sn(j['admin_notes']),
        hasProof: _b(j['has_proof']),
        createdAt: parseDt(j['created_at']),
        bill: j['bill'] is Map ? Bill.fromJson(Map<String, dynamic>.from(j['bill'])) : null,
      );
}

class Bill {
  final int id;
  final String type;
  final String typeLabel;
  final String periodLabel;
  final int amount;
  final int paid;
  final int outstanding;
  final DateTime? dueDate;
  final String status;
  final String statusLabel;
  final bool hasPending;
  final String? familyHead;
  final String? familyAddress;
  final List<Payment> payments;
  const Bill({
    required this.id,
    required this.type,
    required this.typeLabel,
    required this.periodLabel,
    required this.amount,
    required this.paid,
    required this.outstanding,
    required this.dueDate,
    required this.status,
    required this.statusLabel,
    this.hasPending = false,
    this.familyHead,
    this.familyAddress,
    this.payments = const [],
  });
  bool get isPaid => status == 'lunas';
  factory Bill.fromJson(Map<String, dynamic> j) {
    final f = j['family'] is Map ? Map<String, dynamic>.from(j['family']) : null;
    return Bill(
      id: _i(j['id']),
      type: _s(j['type']),
      typeLabel: _s(j['type_label']),
      periodLabel: _s(j['period_label']),
      amount: _i(j['amount']),
      paid: _i(j['paid_amount']),
      outstanding: _i(j['outstanding']),
      dueDate: parseDt(j['due_date']),
      status: _s(j['status']),
      statusLabel: _s(j['status_label']),
      hasPending: _b(j['has_pending_payment']),
      familyHead: f == null ? null : _sn(f['head_of_family_name']),
      familyAddress: f == null ? null : _sn(f['address_block']),
      payments: _list(j['payments']).map(Payment.fromJson).toList(),
    );
  }
}

class BillsResult {
  final List<Bill> bills;
  final int outstandingTotal;
  const BillsResult(this.bills, this.outstandingTotal);
}

// ---------- tamu ----------
class Guest {
  final int id;
  final String name;
  final String phone;
  final int count;
  final String address;
  final String purpose;
  final DateTime? visitAt;
  final DateTime? leaveAt;
  final String? plate;
  final String? notes;
  final String status;
  final String statusLabel;
  const Guest({
    required this.id,
    required this.name,
    required this.phone,
    required this.count,
    required this.address,
    required this.purpose,
    required this.visitAt,
    required this.leaveAt,
    required this.plate,
    required this.notes,
    required this.status,
    required this.statusLabel,
  });
  factory Guest.fromJson(Map<String, dynamic> j) => Guest(
        id: _i(j['id']),
        name: _s(j['guest_name']),
        phone: _s(j['guest_phone']),
        count: _i(j['guest_count']),
        address: _s(j['guest_address']),
        purpose: _s(j['purpose']),
        visitAt: parseDt(j['visit_at']),
        leaveAt: parseDt(j['leave_at']),
        plate: _sn(j['vehicle_plate']),
        notes: _sn(j['notes']),
        status: _s(j['status']),
        statusLabel: _s(j['status_label']),
      );
}

// ---------- info ----------
class Announcement {
  final int id;
  final String title;
  final String content;
  final String priority;
  final String priorityLabel;
  final DateTime? publishedAt;
  final String? author;
  const Announcement({
    required this.id,
    required this.title,
    required this.content,
    required this.priority,
    required this.priorityLabel,
    required this.publishedAt,
    this.author,
  });
  factory Announcement.fromJson(Map<String, dynamic> j) => Announcement(
        id: _i(j['id']),
        title: _s(j['title']),
        content: _s(j['content']),
        priority: _s(j['priority']),
        priorityLabel: _s(j['priority_label']),
        publishedAt: parseDt(j['published_at']),
        author: _sn(j['author']),
      );
}

class EventItem {
  final int id;
  final String title;
  final String? categoryLabel;
  final String? description;
  final String? location;
  final DateTime? start;
  final DateTime? end;
  const EventItem({
    required this.id,
    required this.title,
    this.categoryLabel,
    this.description,
    this.location,
    this.start,
    this.end,
  });
  factory EventItem.fromJson(Map<String, dynamic> j) => EventItem(
        id: _i(j['id']),
        title: _s(j['title']),
        categoryLabel: _sn(j['category_label']),
        description: _sn(j['description']),
        location: _sn(j['location']),
        start: parseDt(j['start_time']),
        end: parseDt(j['end_time']),
      );
}

// ---------- dashboard warga ----------
class WargaDashboard {
  final AppUser user;
  final int outstandingTotal;
  final Bill? nextBill;
  final int openComplaints;
  final int activeLetters;
  final int todayGuests;
  final List<Letter> recentLetters;
  final List<Announcement> announcements;
  final List<EventItem> events;
  const WargaDashboard({
    required this.user,
    required this.outstandingTotal,
    required this.nextBill,
    required this.openComplaints,
    required this.activeLetters,
    required this.todayGuests,
    required this.recentLetters,
    required this.announcements,
    required this.events,
  });
  factory WargaDashboard.fromJson(Map<String, dynamic> j) => WargaDashboard(
        user: AppUser.fromJson(Map<String, dynamic>.from(j['user'])),
        outstandingTotal: _i(j['outstanding_total']),
        nextBill: j['next_bill'] is Map ? Bill.fromJson(Map<String, dynamic>.from(j['next_bill'])) : null,
        openComplaints: _i(j['open_complaints']),
        activeLetters: _i(j['active_letters']),
        todayGuests: _i(j['today_guests']),
        recentLetters: _list(j['recent_letters']).map(Letter.fromJson).toList(),
        announcements: _list(j['announcements']).map(Announcement.fromJson).toList(),
        events: _list(j['upcoming_events']).map(EventItem.fromJson).toList(),
      );
}

// ---------- verifikasi akun ----------
class Verification {
  final int id;
  final String status;
  final String statusLabel;
  final String? adminNotes;
  final DateTime? createdAt;
  final String? nikLast4;
  final String? gender;
  final String? birthDate;
  final String? relationship;
  final String requesterName;
  final String? requesterEmail;
  final String? requesterPhone;
  final String? noKk;
  final String? addressBlock;
  const Verification({
    required this.id,
    required this.status,
    required this.statusLabel,
    this.adminNotes,
    this.createdAt,
    this.nikLast4,
    this.gender,
    this.birthDate,
    this.relationship,
    this.requesterName = '-',
    this.requesterEmail,
    this.requesterPhone,
    this.noKk,
    this.addressBlock,
  });
  factory Verification.fromJson(Map<String, dynamic> j) {
    final r = j['requester'] is Map ? Map<String, dynamic>.from(j['requester']) : <String, dynamic>{};
    return Verification(
      id: _i(j['id']),
      status: _s(j['status']),
      statusLabel: _s(j['status_label']),
      adminNotes: _sn(j['admin_notes']),
      createdAt: parseDt(j['created_at']),
      nikLast4: _sn(j['nik_last4']),
      gender: _sn(j['gender']),
      birthDate: _sn(j['birth_date']),
      relationship: _sn(j['relationship']),
      requesterName: _s(r['name'], '-'),
      requesterEmail: _sn(r['email']),
      requesterPhone: _sn(r['phone_whatsapp']),
      noKk: _sn(r['no_kk']),
      addressBlock: _sn(r['address_block']),
    );
  }
}

class VerificationInfo {
  final String status;
  final String statusLabel;
  final Verification? latest;
  const VerificationInfo(this.status, this.statusLabel, this.latest);
  factory VerificationInfo.fromJson(Map<String, dynamic> j) => VerificationInfo(
        _s(j['status']),
        _s(j['status_label']),
        j['latest'] is Map ? Verification.fromJson(Map<String, dynamic>.from(j['latest'])) : null,
      );
}

// ---------- pengurus ----------
class QueueItem {
  final String type; // verifikasi | surat | pengaduan | iuran
  final int id;
  final String title;
  final String subtitle;
  final DateTime? createdAt;
  const QueueItem(this.type, this.id, this.title, this.subtitle, this.createdAt);
  factory QueueItem.fromJson(Map<String, dynamic> j) => QueueItem(
        _s(j['type']),
        _i(j['id']),
        _s(j['title']),
        _s(j['subtitle']),
        parseDt(j['created_at']),
      );
}

class QueueData {
  final Map<String, int> counts;
  final List<QueueItem> items;
  const QueueData(this.counts, this.items);
  int get total => items.length;
  factory QueueData.fromJson(Map<String, dynamic> j) {
    final c = <String, int>{};
    if (j['counts'] is Map) {
      (j['counts'] as Map).forEach((k, v) => c['$k'] = _i(v));
    }
    return QueueData(c, _list(j['data']).map(QueueItem.fromJson).toList());
  }
}

class AdminDashboard {
  final AppUser user;
  final int families;
  final int citizens;
  final int pendingVerifications;
  final int pendingLetters;
  final int pendingComplaints;
  final int pendingPayments;
  final int todayGuests;
  final int unpaidTotal;
  final int monthBilled;
  final int monthPaid;
  const AdminDashboard({
    required this.user,
    required this.families,
    required this.citizens,
    required this.pendingVerifications,
    required this.pendingLetters,
    required this.pendingComplaints,
    required this.pendingPayments,
    required this.todayGuests,
    required this.unpaidTotal,
    required this.monthBilled,
    required this.monthPaid,
  });
  factory AdminDashboard.fromJson(Map<String, dynamic> j) => AdminDashboard(
        user: AppUser.fromJson(Map<String, dynamic>.from(j['user'])),
        families: _i(j['families']),
        citizens: _i(j['citizens']),
        pendingVerifications: _i(j['pending_verifications']),
        pendingLetters: _i(j['pending_letters']),
        pendingComplaints: _i(j['pending_complaints']),
        pendingPayments: _i(j['pending_payments']),
        todayGuests: _i(j['today_guests']),
        unpaidTotal: _i(j['unpaid_total']),
        monthBilled: _i(j['month_billed']),
        monthPaid: _i(j['month_paid']),
      );
}

class Analytics {
  final String periodLabel;
  final int families;
  final int members;
  final int bansos;
  final List<LabelCount> age;
  final int lettersTotal;
  final List<LabelCount> letterStatus;
  final List<LabelCount> letterTypes;
  final int billed;
  final int paid;
  final int outstanding;
  final double collectionRate;
  final int complaintsTotal;
  final List<LabelCount> complaintStatus;
  final List<LabelCount> complaintCategories;
  final int guestsTotal;
  const Analytics({
    required this.periodLabel,
    required this.families,
    required this.members,
    required this.bansos,
    required this.age,
    required this.lettersTotal,
    required this.letterStatus,
    required this.letterTypes,
    required this.billed,
    required this.paid,
    required this.outstanding,
    required this.collectionRate,
    required this.complaintsTotal,
    required this.complaintStatus,
    required this.complaintCategories,
    required this.guestsTotal,
  });
  factory Analytics.fromJson(Map<String, dynamic> j) {
    Map<String, dynamic> m(dynamic v) => v is Map ? Map<String, dynamic>.from(v) : <String, dynamic>{};
    List<LabelCount> lc(dynamic v) => _list(v).map(LabelCount.fromJson).toList();
    final pop = m(j['population']);
    final let = m(j['letters']);
    final dues = m(j['dues']);
    final cmp = m(j['complaints']);
    final gst = m(j['guests']);
    return Analytics(
      periodLabel: _s(j['period_label']),
      families: _i(pop['families']),
      members: _i(pop['members']),
      bansos: _i(pop['bansos']),
      age: lc(pop['age']),
      lettersTotal: _i(let['total']),
      letterStatus: lc(let['by_status']),
      letterTypes: lc(let['by_type']),
      billed: _i(dues['billed']),
      paid: _i(dues['paid']),
      outstanding: _i(dues['outstanding']),
      collectionRate: _d(dues['collection_rate']) ?? 0,
      complaintsTotal: _i(cmp['total']),
      complaintStatus: lc(cmp['by_status']),
      complaintCategories: lc(cmp['by_category']),
      guestsTotal: _i(gst['total']),
    );
  }
}

class ActivityItem {
  final int id;
  final String action;
  final String description;
  final String? actor;
  final DateTime? createdAt;
  const ActivityItem(this.id, this.action, this.description, this.actor, this.createdAt);
  factory ActivityItem.fromJson(Map<String, dynamic> j) => ActivityItem(
        _i(j['id']),
        _s(j['action']),
        _s(j['description']),
        _sn(j['actor']),
        parseDt(j['created_at']),
      );
}
