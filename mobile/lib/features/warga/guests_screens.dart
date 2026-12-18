import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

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

class GuestsScreen extends StatefulWidget {
  const GuestsScreen({super.key});

  @override
  State<GuestsScreen> createState() => _GuestsScreenState();
}

class _GuestsScreenState extends State<GuestsScreen> with Loader<GuestsScreen, List<Guest>> {
  @override
  Future<List<Guest>> fetch(Repository r) => r.guests();

  Future<void> _create() async {
    final done = await push<bool>(context, const CreateGuestScreen());
    if (done == true && mounted) reload();
  }

  void _detail(Guest g) {
    showModalBottomSheet<void>(
      context: context,
      backgroundColor: Tk.card,
      showDragHandle: true,
      isScrollControlled: true,
      builder: (c) => SafeArea(
        child: ConstrainedBox(
          constraints: BoxConstraints(maxHeight: MediaQuery.sizeOf(c).height * 0.85),
          child: SingleChildScrollView(
            padding: const EdgeInsets.fromLTRB(24, 0, 24, 24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(child: Text(g.name, style: Ts.title())),
                  StatusBadge.status(g.statusLabel, g.status),
                ],
              ),
              const SizedBox(height: 8),
              KvRow('Jumlah tamu', '${g.count} orang'),
              KvRow('Keperluan', g.purpose),
              KvRow('Datang', tglJam(g.visitAt)),
              if (g.leaveAt != null) KvRow('Pulang', tglJam(g.leaveAt)),
              KvRow('Durasi menginap', Calc.durationLabel(Calc.durationBetween(g.visitAt, g.leaveAt ?? DateTime.now()))),
              KvRow('Wajib lapor (>24 jam)', Calc.guestMustReport(g.visitAt, g.leaveAt, 24) ? 'Ya (lebih dari 24 jam)' : 'Belum melewati 24 jam'),
              KvRow('No. WhatsApp', g.phone),
              KvRow('Asal', g.address),
              if (g.plate != null && g.plate!.isNotEmpty) KvRow('Plat kendaraan', g.plate!),
              if (g.notes != null && g.notes!.isNotEmpty) KvRow('Catatan', g.notes!),
              if (g.status == 'dilaporkan') ...[
                const SizedBox(height: 12),
                SrtButton(
                  label: 'Batalkan Laporan',
                  secondary: true,
                  onPressed: () async {
                    Navigator.of(c).pop();
                    if (!await confirmDialog(context, 'Batalkan laporan', 'Batalkan laporan tamu ${g.name}?')) return;
                    if (!mounted) return;
                    final ok = await runAction(context, () => repo.cancelGuest(g.id), success: 'Laporan dibatalkan.');
                    if (ok && mounted) reload();
                  },
                ),
              ],
            ],
          ),
        ),
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Lapor Tamu',
        onRefresh: refresh,
        fab: SrtFab(onPressed: _create),
        child: FutureView<List<Guest>>(
          future: future,
          onRetry: reload,
          builder: (context, list) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const InfoBanner('Hitung durasi: pulang - datang. Jika > 24 jam, tamu wajib dilaporkan ke pengurus RT.', icon: Icons.shield_outlined),
              const SizedBox(height: 12),
              if (list.isEmpty) const EmptyState('Belum ada laporan tamu', icon: Icons.person_add_alt_outlined),
              for (final g in list) ...[
                ListRowTile(
                  icon: Icons.person_outline,
                  title: g.name,
                                    subtitle: '${g.count} tamu • ${tglJam(g.visitAt)} • ${Calc.durationLabel(Calc.durationBetween(g.visitAt, g.leaveAt ?? DateTime.now()))}',
                  trailing: Calc.guestMustReport(g.visitAt, g.leaveAt, 24)
                      ? const StatusBadge('>24 jam', BadgeKind.warning)
                      : StatusBadge.status(g.statusLabel, g.status),
                  onTap: () => _detail(g),
                ),
                const SizedBox(height: 10),
              ],
            ],
          ),
        ),
      );
}

class CreateGuestScreen extends StatefulWidget {
  const CreateGuestScreen({super.key});

  @override
  State<CreateGuestScreen> createState() => _CreateGuestScreenState();
}

class _CreateGuestScreenState extends State<CreateGuestScreen> {
  final _form = GlobalKey<FormState>();
  final _name = TextEditingController();
  final _phone = TextEditingController(text: '628');
  final _count = TextEditingController(text: '1');
  final _address = TextEditingController();
  final _purpose = TextEditingController();
  final _plate = TextEditingController();
  final _notes = TextEditingController();
  DateTime? _visit = DateTime.now();
  DateTime? _leave;
  bool _busy = false;

  @override
  void dispose() {
    for (final c in [_name, _phone, _count, _address, _purpose, _plate, _notes]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _submit() async {
    if (!(_form.currentState?.validate() ?? false)) return;
    if (_leave != null && !_leave!.isAfter(_visit!)) {
      showSnack(context, 'Waktu pulang harus setelah waktu datang.', error: true);
      return;
    }
    final repo = AppScope.read(context).repo;
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => repo.createGuest({
        'guest_name': _name.text.trim(),
        'guest_phone': _phone.text.trim(),
        'guest_count': _count.text.trim(),
        'guest_address': _address.text.trim(),
        'purpose': _purpose.text.trim(),
        'visit_at': tglJamApi(_visit!),
        if (_leave != null) 'leave_at': tglJamApi(_leave!),
        if (_plate.text.trim().isNotEmpty) 'vehicle_plate': _plate.text.trim(),
        if (_notes.text.trim().isNotEmpty) 'notes': _notes.text.trim(),
      }),
      success: 'Laporan tamu terkirim.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) Navigator.of(context).pop(true);
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Lapor Tamu',
        bottom: ActionBar(children: [SrtButton(label: 'Kirim Laporan', onPressed: _submit, loading: _busy)]),
        child: Form(
          key: _form,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              SrtField(label: 'Nama tamu', hint: 'Nama lengkap', controller: _name, maxLength: 150, validator: requiredValidator),
              const SizedBox(height: 12),
              SrtField(
                label: 'No. WhatsApp tamu (awali 628)',
                controller: _phone,
                keyboardType: TextInputType.phone,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                validator: (v) => RegExp(r'^628[0-9]{8,13}$').hasMatch(v ?? '') ? null : 'Format 628xxxxxxxxxx',
              ),
              const SizedBox(height: 12),
              Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Expanded(
                    child: SrtField(
                      label: 'Jumlah tamu',
                      controller: _count,
                      keyboardType: TextInputType.number,
                      inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                      validator: (v) {
                        final n = int.tryParse(v ?? '') ?? 0;
                        return n >= 1 && n <= 20 ? null : '1–20';
                      },
                    ),
                  ),
                  const SizedBox(width: 10),
                  Expanded(child: SrtField(label: 'Plat (opsional)', controller: _plate, maxLength: 15)),
                ],
              ),
              const SizedBox(height: 12),
              SrtField(label: 'Alamat asal tamu', controller: _address, maxLength: 255, validator: requiredValidator),
              const SizedBox(height: 12),
              SrtField(label: 'Keperluan / hubungan', hint: 'Contoh: Saudara, kerja bakti', controller: _purpose, maxLength: 150, validator: requiredValidator),
              const SizedBox(height: 12),
              DateField(
                label: 'Waktu datang',
                value: _visit,
                withTime: true,
                firstDate: DateTime.now().subtract(const Duration(days: 1)),
                onChanged: (d) => _visit = d,
              ),
              const SizedBox(height: 12),
              DateField(
                label: 'Waktu pulang (opsional)',
                value: _leave,
                withTime: true,
                isRequired: false,
                hint: 'Belum ditentukan',
                firstDate: DateTime.now().subtract(const Duration(days: 1)),
                onChanged: (d) => _leave = d,
              ),
              const SizedBox(height: 12),
              SrtField(label: 'Catatan (opsional)', controller: _notes, maxLines: 3, maxLength: 1000),
            ],
          ),
        ),
      );
}
