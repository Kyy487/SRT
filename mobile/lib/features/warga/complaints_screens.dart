import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';

import '../../core/calc.dart';
import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/config.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';
import '../../data/repository.dart';

const _labels = ['Semua', 'Baru', 'Diproses', 'Selesai', 'Ditolak'];
const _values = <String?>[null, 'baru', 'diproses', 'selesai', 'ditolak'];

class ComplaintsScreen extends StatefulWidget {
  const ComplaintsScreen({super.key});

  @override
  State<ComplaintsScreen> createState() => _ComplaintsScreenState();
}

class _ComplaintsScreenState extends State<ComplaintsScreen> with Loader<ComplaintsScreen, List<Complaint>> {
  int _f = 0;

  @override
  Future<List<Complaint>> fetch(Repository r) => r.complaints();

  Future<void> _open(Widget page) async {
    await push<void>(context, page);
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Pengaduan',
        onRefresh: refresh,
        fab: SrtFab(onPressed: () => _open(const CreateComplaintScreen())),
        child: FutureView<List<Complaint>>(
          future: future,
          onRetry: reload,
          builder: (context, all) {
            final list = all.where((c) => _values[_f] == null || c.status == _values[_f]).toList();
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                FilterChips(labels: _labels, selected: _f, onSelected: (i) => setState(() => _f = i)),
                const SizedBox(height: 12),
                StatStrip([
                  StatItem('${all.length}', 'Total'),
                  StatItem('${all.where((c) => c.status == 'diproses' || c.status == 'baru').length}', 'Berjalan', Tk.warning),
                  StatItem('${all.where((c) => c.status == 'selesai').length}', 'Selesai', Tk.success),
                ]),
                const SizedBox(height: 12),
                if (list.isEmpty) const EmptyState('Belum ada pengaduan', icon: Icons.warning_amber_rounded),
                for (final c in list) ...[
                  ListRowTile(
                    icon: Icons.warning_amber_rounded,
                    title: c.title,
                    subtitle: '${c.categoryLabel} · ${tgl(c.createdAt)}',
                    trailing: StatusBadge.status(c.statusLabel, c.status),
                    onTap: () => _open(ComplaintDetailScreen(complaintId: c.id)),
                  ),
                  const SizedBox(height: 10),
                ],
              ],
            );
          },
        ),
      );
}

// ---------------------------------------------------------------- buat pengaduan
class CreateComplaintScreen extends StatefulWidget {
  const CreateComplaintScreen({super.key});

  @override
  State<CreateComplaintScreen> createState() => _CreateComplaintScreenState();
}

class _CreateComplaintScreenState extends State<CreateComplaintScreen> with Loader<CreateComplaintScreen, Meta> {
  final _form = GlobalKey<FormState>();
  final _title = TextEditingController();
  final _desc = TextEditingController();
  final _loc = TextEditingController();
  int _cat = 0;
  String? _photo;
  bool _gps = false;
  Position? _pos;
  bool _busy = false;

  @override
  Future<Meta> fetch(Repository r) => AppScope.read(context).meta;

  @override
  void dispose() {
    _title.dispose();
    _desc.dispose();
    _loc.dispose();
    super.dispose();
  }

  Future<void> _toggleGps(bool on) async {
    if (!on) {
      setState(() {
        _gps = false;
        _pos = null;
      });
      return;
    }
    try {
      if (!await Geolocator.isLocationServiceEnabled()) throw 'Layanan lokasi (GPS) belum aktif.';
      var perm = await Geolocator.checkPermission();
      if (perm == LocationPermission.denied) perm = await Geolocator.requestPermission();
      if (perm == LocationPermission.denied || perm == LocationPermission.deniedForever) {
        throw 'Izin lokasi ditolak. Aktifkan di pengaturan aplikasi.';
      }
      final p = await Geolocator.getCurrentPosition();
      if (!mounted) return;
      setState(() {
        _gps = true;
        _pos = p;
      });
    } catch (e) {
      if (mounted) showSnack(context, e is String ? e : 'Tidak dapat mengambil lokasi.', error: true);
    }
  }

  Future<void> _submit(Meta meta) async {
    if (!(_form.currentState?.validate() ?? false)) return;
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => repo.createComplaint(
        category: meta.complaintCategories[_cat].value,
        title: _title.text.trim(),
        description: _desc.text.trim(),
        photoPath: _photo,
        lat: _pos?.latitude,
        lng: _pos?.longitude,
        locationText: _loc.text.trim(),
      ),
      success: 'Pengaduan terkirim. Terima kasih atas laporan Anda.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) Navigator.of(context).pop(true);
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Meta>(
        future: future,
        builder: (context, snap) {
          final meta = snap.data;
          return SrtScaffold(
            title: 'Buat Pengaduan',
            bottom: meta == null
                ? null
                : ActionBar(children: [SrtButton(label: 'Kirim Pengaduan', onPressed: () => _submit(meta), loading: _busy)]),
            child: FutureView<Meta>(
              future: future,
              onRetry: reload,
              builder: (context, meta) => Form(
                key: _form,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    SrtField(label: 'Judul', hint: 'Ringkas masalahnya', controller: _title, maxLength: 150, validator: requiredValidator),
                    const SizedBox(height: 14),
                    const FieldLabel('Kategori'),
                    FilterChips(
                      labels: meta.complaintCategories.map((o) => o.label).toList(),
                      selected: _cat,
                      onSelected: (i) => setState(() => _cat = i),
                    ),
                    const SizedBox(height: 14),
                    SrtField(
                      label: 'Deskripsi',
                      hint: 'Jelaskan lokasi dan kondisinya...',
                      controller: _desc,
                      maxLines: 4,
                      maxLength: 2000,
                      validator: requiredValidator,
                    ),
                    const SizedBox(height: 14),
                    UploadBox(label: 'Foto (opsional)', path: _photo, isRequired: false, onPicked: (p) => _photo = p),
                    const SizedBox(height: 14),
                    SrtField(label: 'Keterangan lokasi (opsional)', hint: 'Gang 3, depan pos ronda', controller: _loc, maxLength: 150),
                    const SizedBox(height: 14),
                    ToggleCard(
                      icon: Icons.place_outlined,
                      title: 'Lampirkan lokasi GPS saya',
                      subtitle: _pos == null
                          ? 'Membantu pengurus menemukan lokasi'
                          : '${_pos!.latitude.toStringAsFixed(5)}, ${_pos!.longitude.toStringAsFixed(5)} • ${Calc.distanceLabel(Calc.haversineKm(_pos!.latitude, _pos!.longitude, Config.rtOfficeLat, Config.rtOfficeLng))} dari Balai RT',
                      value: _gps,
                      onChanged: _toggleGps,
                    ),
                    if (_pos != null)
                      Padding(
                        padding: const EdgeInsets.only(top: 8),
                        child: Text(
                          'Hitung jarak (Haversine): ${Calc.distanceLabel(Calc.haversineKm(_pos!.latitude, _pos!.longitude, Config.rtOfficeLat, Config.rtOfficeLng))} ke Balai RT',
                          style: Ts.caption(Tk.primary),
                        ),
                      ),
                  ],
                ),
              ),
            ),
          );
        },
      );
}

// ---------------------------------------------------------------- detail
class ComplaintDetailScreen extends StatefulWidget {
  const ComplaintDetailScreen({super.key, required this.complaintId});
  final int complaintId;

  @override
  State<ComplaintDetailScreen> createState() => _ComplaintDetailScreenState();
}

class _ComplaintDetailScreenState extends State<ComplaintDetailScreen> with Loader<ComplaintDetailScreen, Complaint> {
  @override
  Future<Complaint> fetch(Repository r) => r.complaint(widget.complaintId);

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Detail Pengaduan',
        onRefresh: refresh,
        child: FutureView<Complaint>(
          future: future,
          onRetry: reload,
          builder: (context, c) => ComplaintBody(complaint: c, photoPath: '/complaints/${c.id}/photo'),
        ),
      );
}

class ComplaintBody extends StatelessWidget {
  const ComplaintBody({super.key, required this.complaint, required this.photoPath});
  final Complaint complaint;
  final String photoPath;

  @override
  Widget build(BuildContext context) {
    final c = complaint;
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
                  Text(c.categoryLabel.toUpperCase(), style: Ts.caption()),
                  StatusBadge.status(c.statusLabel, c.status),
                ],
              ),
              const SizedBox(height: 6),
              Text(c.title, style: Ts.title()),
              const SizedBox(height: 4),
              Text([if (c.reporterName != null) c.reporterName!, ago(c.createdAt)].join(' · '), style: Ts.caption(Tk.primary)),
              const SizedBox(height: 8),
              Text(c.description, style: Ts.body(Tk.textMuted)),
              if (c.locationText != null && c.locationText!.isNotEmpty) ...[
                const SizedBox(height: 8),
                Row(children: [
                  const Icon(Icons.place_outlined, size: 16, color: Tk.primary),
                  const SizedBox(width: 6),
                  Expanded(child: Text(c.locationText!, style: Ts.caption(Tk.text))),
                ]),
              ],
              if (c.lat != null && c.lng != null)
                Padding(
                  padding: const EdgeInsets.only(top: 4),
                  child: Text(
                    'GPS: ${c.lat!.toStringAsFixed(5)}, ${c.lng!.toStringAsFixed(5)} • ${Calc.distanceLabel(Calc.haversineKm(c.lat!, c.lng!, Config.rtOfficeLat, Config.rtOfficeLng))} dari Balai RT',
                    style: Ts.caption(),
                  ),
                ),
            ],
          ),
        ),
        if (c.hasPhoto) ...[
          const SizedBox(height: 12),
          AuthImage(path: photoPath, label: 'Foto pelapor', height: 180),
        ],
        const SizedBox(height: 12),
        SrtCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text('Riwayat', style: Ts.subtitle()),
              const SizedBox(height: 6),
              if (c.updates.isEmpty) Text('Belum ada pembaruan.', style: Ts.caption()),
              for (final u in c.updates)
                TimelineStep(
                  _statusLabel(u.status),
                  [if (u.actor != null) u.actor!, tglJam(u.createdAt), if (u.note != null && u.note!.isNotEmpty) '\n${u.note}'].join(' · ').replaceAll(' · \n', '\n'),
                ),
            ],
          ),
        ),
      ],
    );
  }

  String _statusLabel(String s) => const {'baru': 'Dilaporkan', 'diproses': 'Diproses', 'selesai': 'Selesai', 'ditolak': 'Ditolak'}[s] ?? s;
}
