import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import '../warga/complaints_screens.dart';
import '../warga/letters_screens.dart';

String _gender(String? g) =>
    g == 'L' ? 'Laki-laki' : (g == 'P' ? 'Perempuan' : (g ?? '-'));
String _rel(String? r) => (r ?? '-').replaceAll('_', ' ');

Widget _detailHeader(IconData icon, String title,
    {Color color = Tk.primaryStrong}) =>
    Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.all(6),
            decoration: BoxDecoration(
              color: Tk.surface,
              borderRadius: BorderRadius.circular(Tk.r8),
            ),
            child: Icon(icon, size: 15, color: color),
          ),
          const SizedBox(width: 8),
          Text(title,
              style: Ts.subtitle().copyWith(fontWeight: FontWeight.w600)),
        ],
      ),
    );

// ================================================================ verifikasi akun
class VerificationDetailScreen extends StatefulWidget {
  const VerificationDetailScreen({super.key, required this.id});
  final int id;

  @override
  State<VerificationDetailScreen> createState() =>
      _VerificationDetailScreenState();
}

class _VerificationDetailScreenState extends State<VerificationDetailScreen>
    with Loader<VerificationDetailScreen, Verification> {
  bool _busy = false;

  @override
  Future<Verification> fetch(Repository r) => r.verification(widget.id);

  Future<void> _approve() async {
    if (!await confirmDialog(
        context, 'Setujui akun', 'Setujui verifikasi akun ini?',
        ok: 'Setujui')) {
      return;
    }
    if (!mounted) return;
    setState(() => _busy = true);
    final ok = await runAction(context, () => repo.approveVerification(widget.id),
        success: 'Akun disetujui.');
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) reload();
  }

  Future<void> _reject() async {
    final notes = await askReason(
        context, 'Tolak verifikasi', 'Alasan penolakan (dilihat warga)');
    if (notes == null || !mounted) return;
    setState(() => _busy = true);
    final ok = await runAction(
        context, () => repo.rejectVerification(widget.id, notes),
        success: 'Verifikasi ditolak.');
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) reload();
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Verification>(
    future: future,
    builder: (context, snap) {
      final v = snap.data;
      return SrtScaffold(
        title: 'Verifikasi Akun',
        onRefresh: refresh,
        bottom: (v != null && v.status == 'pending')
            ? ActionBar(children: [
          SrtButton(
            label: 'Tolak',
            secondary: true,
            onPressed: _busy ? null : _reject,
          ),
          SrtButton(
            label: 'Setujui',
            onPressed: _approve,
            loading: _busy,
          ),
        ])
            : null,
        child: FutureView<Verification>(
          future: future,
          onRetry: reload,
          builder: (context, v) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              SrtCard(
                padding: const EdgeInsets.all(14),
                child: Row(
                  children: [
                    Avatar(initials(v.requesterName), size: 48),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            v.requesterName,
                            style: Ts.subtitle().copyWith(
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                          const SizedBox(height: 2),
                          Text('Diajukan ${ago(v.createdAt)}',
                              style: Ts.caption()),
                        ],
                      ),
                    ),
                    StatusBadge.status(v.statusLabel, v.status),
                  ],
                ),
              ),
              if (v.status == 'rejected' && v.adminNotes != null) ...[
                const SizedBox(height: 12),
                SrtCard(
                  color: Tk.dangerSoft,
                  border: false,
                  padding: const EdgeInsets.all(12),
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Icon(Icons.error_outline,
                          size: 18, color: Tk.danger),
                      const SizedBox(width: 8),
                      Expanded(
                        child: Text('Ditolak: ${v.adminNotes}',
                            style: Ts.body(Tk.danger)),
                      ),
                    ],
                  ),
                ),
              ],
              const SizedBox(height: 12),
              SrtCard(
                padding: const EdgeInsets.all(14),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _detailHeader(
                        Icons.badge_outlined, 'Data pendaftaran'),
                    KvRow('Email', v.requesterEmail ?? '-'),
                    KvRow('WhatsApp', v.requesterPhone ?? '-'),
                    KvRow('No. KK', v.noKk ?? '-'),
                    KvRow('Alamat', v.addressBlock ?? '-'),
                    KvRow(
                        'NIK',
                        v.nikLast4 == null
                            ? '-'
                            : '••••••••••••${v.nikLast4}'),
                    KvRow('Jenis kelamin', _gender(v.gender)),
                    KvRow('Tanggal lahir', v.birthDate ?? '-'),
                    KvRow('Hubungan', _rel(v.relationship)),
                  ],
                ),
              ),
              const SizedBox(height: 14),
              const SectionTitle('Dokumen terunggah'),
              const SizedBox(height: 8),
              SrtCard(
                padding: const EdgeInsets.all(10),
                child: AuthImage(
                  path: '/admin/verifications/${v.id}/file/kk',
                  label: 'Foto KK',
                  height: 150,
                ),
              ),
              const SizedBox(height: 10),
              SrtCard(
                padding: const EdgeInsets.all(10),
                child: AuthImage(
                  path: '/admin/verifications/${v.id}/file/ktp',
                  label: 'Foto KTP',
                  height: 150,
                ),
              ),
              const SizedBox(height: 16),
            ],
          ),
        ),
      );
    },
  );
}

// ================================================================ surat
class AdminLetterDetailScreen extends StatefulWidget {
  const AdminLetterDetailScreen({super.key, required this.id});
  final int id;

  @override
  State<AdminLetterDetailScreen> createState() =>
      _AdminLetterDetailScreenState();
}

class _AdminLetterDetailScreenState extends State<AdminLetterDetailScreen>
    with Loader<AdminLetterDetailScreen, Letter> {
  bool _busy = false;

  @override
  Future<Letter> fetch(Repository r) => r.adminLetter(widget.id);

  Future<void> _do(Future<void> Function() action, String ok) async {
    setState(() => _busy = true);
    final done = await runAction(context, action, success: ok);
    if (!mounted) return;
    setState(() => _busy = false);
    if (done) reload();
  }

  Future<void> _reject() async {
    final reason = await askReason(
        context, 'Tolak surat', 'Alasan penolakan (dilihat pemohon)');
    if (reason == null || !mounted) return;
    await _do(() => repo.rejectLetter(widget.id, reason), 'Surat ditolak.');
  }

  Future<void> _approve() async {
    if (!await confirmDialog(
      context,
      'Terbitkan surat',
      'Surat akan diberi nomor, QR, dan PDF. Lanjutkan?',
      ok: 'Terbitkan',
    )) {
      return;
    }
    if (!mounted) return;
    await _do(() => repo.approveLetter(widget.id), 'Surat diterbitkan.');
  }

  Widget? _bar(Letter l) {
    switch (l.status) {
      case 'menunggu_verifikasi':
        return ActionBar(children: [
          SrtButton(
              label: 'Tolak',
              secondary: true,
              onPressed: _busy ? null : _reject),
          SrtButton(
            label: 'Proses',
            loading: _busy,
            onPressed: () => _do(
                  () => repo.processLetter(widget.id),
              'Surat sedang diproses.',
            ),
          ),
        ]);
      case 'diproses':
        return ActionBar(children: [
          SrtButton(
              label: 'Tolak',
              secondary: true,
              onPressed: _busy ? null : _reject),
          SrtButton(
              label: 'Terbitkan Surat', onPressed: _approve, loading: _busy),
        ]);
      case 'selesai':
        return l.hasPdf
            ? ActionBar(children: [
          SrtButton(
            label: 'Unduh PDF',
            loading: _busy,
            onPressed: () => _do(
                  () => repo.openFile(
                  '/admin/letters/${l.id}/pdf', 'surat-${l.id}.pdf'),
              'PDF dibuka.',
            ),
          ),
        ])
            : null;
      default:
        return null;
    }
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Letter>(
    future: future,
    builder: (context, snap) {
      final l = snap.data;
      return SrtScaffold(
        title: 'Proses Surat',
        onRefresh: refresh,
        bottom: l == null ? null : _bar(l),
        child: FutureView<Letter>(
          future: future,
          onRetry: reload,
          builder: (context, l) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              LetterBody(letter: l),
              if (l.hasAttachment) ...[
                const SizedBox(height: 14),
                const SectionTitle('Lampiran pemohon'),
                const SizedBox(height: 8),
                SrtCard(
                  padding: const EdgeInsets.all(10),
                  child: AuthImage(
                    path: '/admin/letters/${l.id}/attachment',
                    label: 'Lampiran',
                    height: 170,
                  ),
                ),
              ],
              const SizedBox(height: 16),
            ],
          ),
        ),
      );
    },
  );
}

// ================================================================ pengaduan
class AdminComplaintDetailScreen extends StatefulWidget {
  const AdminComplaintDetailScreen({super.key, required this.id});
  final int id;

  @override
  State<AdminComplaintDetailScreen> createState() =>
      _AdminComplaintDetailScreenState();
}

class _AdminComplaintDetailScreenState extends State<AdminComplaintDetailScreen>
    with Loader<AdminComplaintDetailScreen, Complaint> {
  final _note = TextEditingController();
  int _sel = 0;
  bool _busy = false;

  @override
  Future<Complaint> fetch(Repository r) => r.adminComplaint(widget.id);

  @override
  void dispose() {
    _note.dispose();
    super.dispose();
  }

  Future<void> _send(Complaint c) async {
    final target = c.transitions[_sel];
    if (target.value == 'ditolak' && _note.text.trim().isEmpty) {
      showSnack(context, 'Isi tanggapan untuk menolak pengaduan.', error: true);
      return;
    }
    setState(() => _busy = true);
    final ok = await runAction(
      context,
          () => repo.updateComplaintStatus(
        widget.id,
        target.value,
        _note.text.trim().isEmpty ? null : _note.text.trim(),
      ),
      success: 'Status diperbarui.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) {
      _note.clear();
      _sel = 0;
      reload();
    }
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Complaint>(
    future: future,
    builder: (context, snap) {
      final c = snap.data;
      final canAct = c != null && c.transitions.isNotEmpty;
      return SrtScaffold(
        title: 'Tanggapi Pengaduan',
        onRefresh: refresh,
        bottom: canAct
            ? ActionBar(children: [
          SrtButton(
            label: 'Kirim Tanggapan',
            onPressed: () => _send(c),
            loading: _busy,
          ),
        ])
            : null,
        child: FutureView<Complaint>(
          future: future,
          onRetry: reload,
          builder: (context, c) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              ComplaintBody(
                complaint: c,
                photoPath: '/admin/complaints/${c.id}/photo',
              ),
              if (c.transitions.isNotEmpty) ...[
                const SizedBox(height: 14),
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _detailHeader(
                        Icons.reply_outlined,
                        'Tindak lanjut pengurus',
                      ),
                      const FieldLabel('Ubah status'),
                      FilterChips(
                        labels:
                        c.transitions.map((o) => o.label).toList(),
                        selected: _sel.clamp(0, c.transitions.length - 1),
                        onSelected: (i) => setState(() => _sel = i),
                      ),
                      const SizedBox(height: 12),
                      SrtField(
                        label: 'Tanggapan untuk warga',
                        hint: 'Tulis tindakan yang dilakukan...',
                        controller: _note,
                        maxLines: 3,
                        maxLength: 1000,
                      ),
                    ],
                  ),
                ),
              ],
              const SizedBox(height: 16),
            ],
          ),
        ),
      );
    },
  );
}

// ================================================================ bukti iuran
class PaymentVerifyScreen extends StatefulWidget {
  const PaymentVerifyScreen({super.key, required this.id});
  final int id;

  @override
  State<PaymentVerifyScreen> createState() => _PaymentVerifyScreenState();
}

class _PaymentVerifyScreenState extends State<PaymentVerifyScreen>
    with Loader<PaymentVerifyScreen, Payment> {
  bool _busy = false;

  @override
  Future<Payment> fetch(Repository r) => r.payment(widget.id);

  Future<void> _verify() async {
    setState(() => _busy = true);
    final ok = await runAction(context, () => repo.verifyPayment(widget.id),
        success: 'Pembayaran diverifikasi.');
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) reload();
  }

  Future<void> _reject() async {
    final notes = await askReason(
        context, 'Tolak bukti', 'Alasan penolakan (dilihat warga)');
    if (notes == null || !mounted) return;
    setState(() => _busy = true);
    final ok = await runAction(
        context, () => repo.rejectPayment(widget.id, notes),
        success: 'Bukti ditolak.');
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) reload();
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Payment>(
    future: future,
    builder: (context, snap) {
      final p = snap.data;
      return SrtScaffold(
        title: 'Verifikasi Iuran',
        onRefresh: refresh,
        bottom: (p != null && p.status == 'pending')
            ? ActionBar(children: [
          SrtButton(
            label: 'Tolak',
            secondary: true,
            onPressed: _busy ? null : _reject,
          ),
          SrtButton(
            label: 'Verifikasi',
            onPressed: _verify,
            loading: _busy,
          ),
        ])
            : null,
        child: FutureView<Payment>(
          future: future,
          onRetry: reload,
          builder: (context, p) {
            final b = p.bill;
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(
                              b == null
                                  ? 'Iuran'
                                  : '${b.typeLabel} · ${b.periodLabel}',
                              style: Ts.subtitle().copyWith(
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ),
                          StatusBadge.status(p.statusLabel, p.status),
                        ],
                      ),
                      if (b?.familyHead != null) ...[
                        const SizedBox(height: 2),
                        Text(
                          '${b!.familyHead} · ${b.familyAddress ?? ''}',
                          style: Ts.caption(),
                        ),
                      ],
                      const Divider(height: 18, color: Tk.border),
                      if (b != null) KvRow('Tagihan', rupiah(b.amount)),
                      KvRow('Dibayar', rupiah(p.paidAmount), bold: true),
                      KvRow('Tanggal bayar', tgl(p.paidAt)),
                      if (p.adminNotes != null && p.adminNotes!.isNotEmpty)
                        KvRow('Catatan', p.adminNotes!),
                    ],
                  ),
                ),
                const SizedBox(height: 14),
                const SectionTitle('Bukti transfer'),
                const SizedBox(height: 8),
                SrtCard(
                  padding: const EdgeInsets.all(10),
                  child: AuthImage(
                    path: '/admin/dues/payments/${p.id}/proof',
                    label: 'Bukti transfer',
                    height: 240,
                  ),
                ),
                const SizedBox(height: 12),
                const InfoBanner(
                  'Cocokkan nominal, tanggal, dan rekening tujuan dengan mutasi sebelum memverifikasi.',
                ),
                const SizedBox(height: 16),
              ],
            );
          },
        ),
      );
    },
  );
}
