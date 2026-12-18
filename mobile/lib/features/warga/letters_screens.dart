import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../core/calc.dart';
import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';
import '../../data/repository.dart';

const _filterLabels = ['Semua', 'Menunggu', 'Diproses', 'Selesai', 'Ditolak'];
const _filterValues = <String?>[null, 'menunggu_verifikasi', 'diproses', 'selesai', 'ditolak'];

class LettersScreen extends StatefulWidget {
  const LettersScreen({super.key});

  @override
  State<LettersScreen> createState() => _LettersScreenState();
}

class _LettersScreenState extends State<LettersScreen> with Loader<LettersScreen, List<Letter>> {
  int _f = 0;

  @override
  Future<List<Letter>> fetch(Repository r) => r.letters();

  Future<void> _open(Widget page) async {
    await push<void>(context, page);
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Surat Saya',
        onRefresh: refresh,
        fab: SrtFab(onPressed: () => _open(const CreateLetterScreen())),
        child: FutureView<List<Letter>>(
          future: future,
          onRetry: reload,
          builder: (context, all) {
            final list = all.where((l) => _filterValues[_f] == null || l.status == _filterValues[_f]).toList();
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                FilterChips(labels: _filterLabels, selected: _f, onSelected: (i) => setState(() => _f = i)),
                const SizedBox(height: 12),
                StatStrip([
                  StatItem('${all.length}', 'Total'),
                  StatItem('${all.where((l) => l.status == 'selesai').length}', 'Selesai', Tk.success),
                  StatItem('${all.where((l) => l.status == 'diproses' || l.status == 'menunggu_verifikasi').length}', 'Berjalan', Tk.warning),
                ]),
                const SizedBox(height: 12),
                if (list.isEmpty) const EmptyState('Belum ada surat', icon: Icons.mail_outline),
                for (final l in list) ...[
                  ListRowTile(
                    icon: Icons.mail_outline,
                    title: l.typeLabel,
                    subtitle: '${l.number ?? 'Diajukan ${tgl(l.createdAt)}'} • ${Calc.durationLabel(Calc.durationBetween(l.createdAt, l.approvedAt ?? DateTime.now()))}',
                    trailing: StatusBadge.status(l.statusLabel, l.status),
                    onTap: () => _open(LetterDetailScreen(letterId: l.id)),
                  ),
                  const SizedBox(height: 10),
                ],
              ],
            );
          },
        ),
      );
}

// ---------------------------------------------------------------- ajukan surat
class CreateLetterScreen extends StatefulWidget {
  const CreateLetterScreen({super.key});

  @override
  State<CreateLetterScreen> createState() => _CreateLetterScreenState();
}

class _CreateLetterScreenState extends State<CreateLetterScreen> with Loader<CreateLetterScreen, (Meta, Family)> {
  final _form = GlobalKey<FormState>();
  final _purpose = TextEditingController();
  String? _type;
  String? _member;
  String? _attachment;
  bool _busy = false;

  @override
  Future<(Meta, Family)> fetch(Repository r) async {
    final meta = await AppScope.read(context).meta;
    final family = await r.family();
    return (meta, family);
  }

  @override
  void dispose() {
    _purpose.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!(_form.currentState?.validate() ?? false)) return;
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => repo.createLetter(type: _type!, memberId: _member, purpose: _purpose.text.trim(), attachmentPath: _attachment!),
      success: 'Permohonan terkirim. Menunggu verifikasi pengurus.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) Navigator.of(context).pop(true);
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Ajukan Surat',
        bottom: ActionBar(children: [SrtButton(label: 'Kirim Pengajuan', onPressed: _submit, loading: _busy)]),
        child: FutureView<(Meta, Family)>(
          future: future,
          onRetry: reload,
          builder: (context, data) {
            final meta = data.$1;
            final members = data.$2.members.map((m) => Option('${m.id}', m.fullName)).toList();
            return Form(
              key: _form,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  PickerField(label: 'Jenis surat', options: meta.letterTypes, value: _type, hint: 'Pilih jenis surat', onChanged: (v) => _type = v),
                  const SizedBox(height: 14),
                  PickerField(
                    label: 'Untuk anggota keluarga (opsional)',
                    options: members,
                    value: _member,
                    hint: 'Diri sendiri / pilih anggota',
                    isRequired: false,
                    onChanged: (v) => _member = v,
                  ),
                  const SizedBox(height: 14),
                  SrtField(
                    label: 'Keperluan',
                    hint: 'Contoh: Melamar pekerjaan',
                    controller: _purpose,
                    maxLines: 4,
                    maxLength: 1000,
                    validator: requiredValidator,
                  ),
                  const SizedBox(height: 14),
                  UploadBox(label: 'Lampiran (foto KK / dokumen pendukung)', path: _attachment, allowPdf: true, hint: 'Ketuk untuk ambil foto atau pilih PDF', onPicked: (p) => _attachment = p),
                  const SizedBox(height: 14),
                  const InfoBanner('Surat akan diproses pengurus RT. Kamu mendapat pembaruan status di aplikasi.', icon: Icons.shield_outlined),
                ],
              ),
            );
          },
        ),
      );
}

// ---------------------------------------------------------------- detail surat
class LetterDetailScreen extends StatefulWidget {
  const LetterDetailScreen({super.key, required this.letterId});
  final int letterId;

  @override
  State<LetterDetailScreen> createState() => _LetterDetailScreenState();
}

class _LetterDetailScreenState extends State<LetterDetailScreen> with Loader<LetterDetailScreen, Letter> {
  bool _busy = false;

  @override
  Future<Letter> fetch(Repository r) => r.letter(widget.letterId);

  Future<void> _download(Letter l) async {
    setState(() => _busy = true);
    await runAction(context, () => repo.openFile('/letters/${l.id}/pdf', 'surat-${l.id}.pdf'));
    if (mounted) setState(() => _busy = false);
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Letter>(
        future: future,
        builder: (context, snap) {
          final l = snap.data;
          return SrtScaffold(
            title: 'Detail Surat',
            onRefresh: refresh,
            bottom: (l != null && l.hasPdf)
                ? ActionBar(children: [SrtButton(label: 'Unduh PDF', onPressed: () => _download(l), loading: _busy)])
                : null,
            child: FutureView<Letter>(
              future: future,
              onRetry: reload,
              builder: (context, l) => LetterBody(letter: l),
            ),
          );
        },
      );
}

class LetterBody extends StatelessWidget {
  const LetterBody({super.key, required this.letter});
  final Letter letter;

  @override
  Widget build(BuildContext context) {
    final l = letter;
    final processed = l.status == 'diproses' || l.status == 'selesai';
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        SrtCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('SURAT', style: Ts.caption()),
                  StatusBadge.status(l.statusLabel, l.status),
                ],
              ),
              const SizedBox(height: 6),
              Text(l.typeLabel, style: Ts.title()),
              if (l.number != null) ...[const SizedBox(height: 4), Text('No. ${l.number}', style: Ts.label(Tk.primary))],
              const SizedBox(height: 8),
              KvRow('Keperluan', l.purpose),
              if (l.memberName != null) KvRow('Untuk', l.memberName!),
              if (l.applicantName != null) KvRow('Pemohon', l.applicantName!),
              KvRow('Diajukan', tglJam(l.createdAt)),
              KvRow('Durasi proses', Calc.durationLabel(Calc.durationBetween(l.createdAt, l.approvedAt ?? DateTime.now()))),
              KvRow('SLA (target 2 hari)', l.approvedAt == null
                  ? 'Dalam proses'
                  : (Calc.slaOnTime(l.createdAt, l.approvedAt, 2) ? 'Tepat waktu' : 'Melebihi SLA')),
            ],
          ),
        ),
        const SizedBox(height: 12),
        if (l.status == 'ditolak' && l.rejectionReason != null)
          Padding(
            padding: const EdgeInsets.only(bottom: 12),
            child: SrtCard(
              color: Tk.dangerSoft,
              border: false,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('Alasan penolakan', style: Ts.label(Tk.danger)),
                  const SizedBox(height: 4),
                  Text(l.rejectionReason!, style: Ts.body(Tk.danger)),
                ],
              ),
            ),
          ),
        SrtCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Riwayat status', style: Ts.subtitle()),
              const SizedBox(height: 6),
              TimelineStep('Diajukan', tglJam(l.createdAt)),
              TimelineStep('Diproses pengurus', processed || l.status == 'ditolak' ? 'Selesai diperiksa' : letterStatusHint(l), done: processed || l.status == 'ditolak'),
              TimelineStep(
                l.status == 'ditolak' ? 'Ditolak' : 'Surat terbit',
                l.approvedAt != null ? tglJam(l.approvedAt) : '',
                done: l.status == 'selesai' || l.status == 'ditolak',
              ),
            ],
          ),
        ),
        if (l.verifyUrl != null) ...[
          const SizedBox(height: 12),
          SrtCard(
            child: Row(
              children: [
                QrImageView(data: l.verifyUrl!, size: 96, padding: EdgeInsets.zero),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text('Pindai untuk memverifikasi keaslian surat', style: Ts.label()),
                      const SizedBox(height: 4),
                      Text('Valid · diterbitkan pengurus RT', style: Ts.caption()),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ],
      ],
    );
  }
}
