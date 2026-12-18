import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import '../common/about_screen.dart';
import '../warga/info_screens.dart';

class AdminAccountScreen extends StatelessWidget {
  const AdminAccountScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final state = AppScope.of(context);
    final u = state.user;
    if (u == null) return const SizedBox.shrink();
    return SrtScaffold(
      title: 'Akun',
      child: Column(
        children: [
          SrtCard(
            padding: const EdgeInsets.all(16),
            child: SizedBox(
              width: double.infinity,
              child: Column(
                children: [
                  Avatar(initials(u.name), size: 64),
                  const SizedBox(height: 8),
                  Text(u.name, style: Ts.title()),
                  const SizedBox(height: 2),
                  Text('${u.jabatanLabel ?? 'Pengurus'} RT', style: Ts.caption()),
                  const SizedBox(height: 8),
                  const StatusBadge('Pengurus', BadgeKind.info),
                ],
              ),
            ),
          ),
          const SizedBox(height: 14),
          ListRowTile(
            icon: Icons.campaign_outlined,
            title: 'Kelola pengumuman',
            subtitle: 'Buat dan terbitkan informasi',
            showChevron: true,
            onTap: () => push<void>(context, const AnnouncementsAdminScreen()),
          ),
          const SizedBox(height: 10),
          ListRowTile(
            icon: Icons.history,
            title: 'Log aktivitas',
            subtitle: 'Riwayat tindakan pengurus',
            showChevron: true,
            onTap: () => push<void>(context, const ActivityScreen()),
          ),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.event_outlined, title: 'Kalender kegiatan', subtitle: 'Agenda rapat dan acara', showChevron: true, onTap: () => push<void>(context, const CalendarScreen())),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.mail_outline, title: 'Kontak', subtitle: '${u.email} · ${u.phone}'),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.info_outline, title: 'Tentang Aplikasi', subtitle: 'Versi, tim, dan URL API publik', showChevron: true, onTap: () => push<void>(context, const AboutScreen())),
          const SizedBox(height: 16),
          SrtButton(
            label: 'Keluar',
            secondary: true,
            onPressed: () async {
              if (await confirmDialog(context, 'Keluar', 'Keluar dari akun ini?', ok: 'Keluar')) {
                await state.logout();
              }
            },
          ),
          const SizedBox(height: 14),
          Text('SRT Digital v1.0.0', style: Ts.caption()),
        ],
      ),
    );
  }
}

// ---------------------------------------------------------------- log aktivitas
class ActivityScreen extends StatefulWidget {
  const ActivityScreen({super.key});

  @override
  State<ActivityScreen> createState() => _ActivityScreenState();
}

class _ActivityScreenState extends State<ActivityScreen> with Loader<ActivityScreen, List<ActivityItem>> {
  @override
  Future<List<ActivityItem>> fetch(Repository r) => r.activity();

  IconData _icon(String action) {
    final k = action.split('.').first;
    return switch (k) {
      'verification' => Icons.verified_user_outlined,
      'letter' => Icons.mail_outline,
      'dues' => Icons.account_balance_wallet_outlined,
      'complaint' => Icons.warning_amber_rounded,
      'announcement' => Icons.campaign_outlined,
      _ => Icons.history,
    };
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Log Aktivitas',
        onRefresh: refresh,
        child: FutureView<List<ActivityItem>>(
          future: future,
          onRetry: reload,
          builder: (context, list) => Column(
            children: [
              if (list.isEmpty) const EmptyState('Belum ada aktivitas', icon: Icons.history),
              for (final a in list) ...[
                ListRowTile(
                  icon: _icon(a.action),
                  title: a.description,
                  subtitle: '${a.actor ?? 'Sistem'} · ${tglJam(a.createdAt)}',
                ),
                const SizedBox(height: 10),
              ],
            ],
          ),
        ),
      );
}

// ---------------------------------------------------------------- pengumuman
class AnnouncementsAdminScreen extends StatefulWidget {
  const AnnouncementsAdminScreen({super.key});

  @override
  State<AnnouncementsAdminScreen> createState() => _AnnouncementsAdminScreenState();
}

class _AnnouncementsAdminScreenState extends State<AnnouncementsAdminScreen> with Loader<AnnouncementsAdminScreen, List<Announcement>> {
  @override
  Future<List<Announcement>> fetch(Repository r) => r.adminAnnouncements();

  Future<void> _create() async {
    final done = await push<bool>(context, const AnnouncementFormScreen());
    if (done == true && mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Kelola Pengumuman',
        onRefresh: refresh,
        fab: SrtFab(onPressed: _create),
        child: FutureView<List<Announcement>>(
          future: future,
          onRetry: reload,
          builder: (context, list) => Column(
            children: [
              if (list.isEmpty) const EmptyState('Belum ada pengumuman', icon: Icons.campaign_outlined),
              for (final a in list) ...[
                ListRowTile(
                  icon: Icons.campaign_outlined,
                  title: a.title,
                  subtitle: tgl(a.publishedAt),
                  trailing: StatusBadge.status(a.priorityLabel, a.priority),
                  onTap: () => showAnnouncement(context, a),
                ),
                const SizedBox(height: 10),
              ],
            ],
          ),
        ),
      );
}

class AnnouncementFormScreen extends StatefulWidget {
  const AnnouncementFormScreen({super.key});

  @override
  State<AnnouncementFormScreen> createState() => _AnnouncementFormScreenState();
}

class _AnnouncementFormScreenState extends State<AnnouncementFormScreen> with Loader<AnnouncementFormScreen, Meta> {
  final _form = GlobalKey<FormState>();
  final _title = TextEditingController();
  final _content = TextEditingController();
  int _prio = 0;
  bool _busy = false;

  @override
  Future<Meta> fetch(Repository r) => AppScope.read(context).meta;

  @override
  void dispose() {
    _title.dispose();
    _content.dispose();
    super.dispose();
  }

  Future<void> _submit(Meta meta) async {
    if (!(_form.currentState?.validate() ?? false)) return;
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => repo.createAnnouncement(title: _title.text.trim(), content: _content.text.trim(), priority: meta.announcementPriorities[_prio].value),
      success: 'Pengumuman diterbitkan.',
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
            title: 'Buat Pengumuman',
            bottom: meta == null ? null : ActionBar(children: [SrtButton(label: 'Terbitkan', onPressed: () => _submit(meta), loading: _busy)]),
            child: FutureView<Meta>(
              future: future,
              onRetry: reload,
              builder: (context, meta) => Form(
                key: _form,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    SrtField(label: 'Judul', hint: 'Contoh: Kerja bakti Minggu pagi', controller: _title, maxLength: 150, validator: requiredValidator),
                    const SizedBox(height: 14),
                    const FieldLabel('Prioritas'),
                    FilterChips(
                      labels: meta.announcementPriorities.map((o) => o.label).toList(),
                      selected: _prio,
                      onSelected: (i) => setState(() => _prio = i),
                    ),
                    const SizedBox(height: 14),
                    SrtField(label: 'Isi pengumuman', hint: 'Tulis detail pengumuman...', controller: _content, maxLines: 8, validator: requiredValidator),
                    const SizedBox(height: 14),
                    const InfoBanner('Pengumuman langsung tampil di aplikasi semua warga terverifikasi.'),
                  ],
                ),
              ),
            ),
          );
        },
      );
}
