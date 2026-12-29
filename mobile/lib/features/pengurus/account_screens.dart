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
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // 1. HEADER PROFIL PENGURUS (Gradien Rose sesuai dashboard)
          Container(
            width: double.infinity,
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Tk.primaryStrong, Tk.primary],
                begin: Alignment.topLeft,
                end: Alignment.bottomRight,
              ),
              borderRadius: BorderRadius.circular(Tk.r12),
            ),
            child: Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(3),
                  decoration: BoxDecoration(
                    shape: BoxShape.circle,
                    border: Border.all(
                      color: Colors.white.withValues(alpha: 0.45),
                      width: 2,
                    ),
                  ),
                  child: Avatar(initials(u.name), size: 58),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        u.name,
                        style: Ts.title(Tk.onPrimary),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                      const SizedBox(height: 2),
                      Text(
                        '${u.jabatanLabel ?? 'Pengurus'} RT',
                        style: Ts.caption(Colors.white.withValues(alpha: 0.85)),
                      ),
                      const SizedBox(height: 8),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 3,
                        ),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.18),
                          borderRadius: BorderRadius.circular(4),
                        ),
                        child: Text(
                          'PENGURUS',
                          style: Ts.caption(Tk.onPrimary).copyWith(
                            fontWeight: FontWeight.w600,
                            letterSpacing: 0.5,
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),

          const SizedBox(height: 18),

          // 2. MENU ADMINISTRASI
          const SectionTitle('Menu administrasi'),
          const SizedBox(height: 10),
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
          ListRowTile(
            icon: Icons.event_outlined,
            title: 'Kalender kegiatan',
            subtitle: 'Agenda rapat dan acara',
            showChevron: true,
            onTap: () => push<void>(context, const CalendarScreen()),
          ),

          const SizedBox(height: 18),

          // 3. INFORMASI KONTAK
          const SectionTitle('Informasi kontak'),
          const SizedBox(height: 10),
          SrtCard(
            padding: const EdgeInsets.all(14),
            child: Column(
              children: [
                KvRow('Email', u.email),
                const Divider(height: 16, color: Tk.border),
                KvRow('Telepon', u.phone),
              ],
            ),
          ),

          const SizedBox(height: 18),

          // 4. TOMBOL KELUAR
          SrtButton(
            label: 'Keluar',
            secondary: true,
            onPressed: () async {
              if (await confirmDialog(
                context,
                'Keluar',
                'Keluar dari akun ini?',
                ok: 'Keluar',
              )) {
                await state.logout();
              }
            },
          ),
          const SizedBox(height: 14),
          Center(child: Text('SRT Digital v1.0.0', style: Ts.caption())),
          const SizedBox(height: 12),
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

class _ActivityScreenState extends State<ActivityScreen>
    with Loader<ActivityScreen, List<ActivityItem>> {
  @override
  Future<List<ActivityItem>> fetch(Repository r) => r.activity();

  (IconData, Color, Color) _style(String action) {
    final k = action.split('.').first;
    return switch (k) {
      'verification' => (Icons.verified_user_outlined, Tk.warning, Tk.warningSoft),
      'letter' => (Icons.mail_outline, Tk.primaryStrong, Tk.surface),
      'dues' => (Icons.account_balance_wallet_outlined, Tk.success, Tk.successSoft),
      'complaint' => (Icons.warning_amber_rounded, Tk.danger, Tk.dangerSoft),
      'announcement' => (Icons.campaign_outlined, Tk.primary, Tk.primarySoft),
      _ => (Icons.history, Tk.textMuted, Tk.surface),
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
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (list.isNotEmpty)
            Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Text(
                'Menampilkan ${list.length} riwayat aktivitas',
                style: Ts.caption(),
              ),
            ),
          if (list.isEmpty)
            const EmptyState('Belum ada aktivitas', icon: Icons.history),
          for (final a in list) ...[
            Builder(
              builder: (_) {
                final (icon, accent, softBg) = _style(a.action);
                return SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        padding: const EdgeInsets.all(8),
                        decoration: BoxDecoration(
                          color: softBg,
                          borderRadius: BorderRadius.circular(Tk.r8),
                        ),
                        child: Icon(icon, size: 17, color: accent),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              a.description,
                              style: Ts.subtitle().copyWith(
                                fontWeight: FontWeight.w500,
                              ),
                            ),
                            const SizedBox(height: 4),
                            Text(
                              '${a.actor ?? 'Sistem'} · ${tglJam(a.createdAt)}',
                              style: Ts.caption(),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                );
              },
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
  State<AnnouncementsAdminScreen> createState() =>
      _AnnouncementsAdminScreenState();
}

class _AnnouncementsAdminScreenState extends State<AnnouncementsAdminScreen>
    with Loader<AnnouncementsAdminScreen, List<Announcement>> {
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
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (list.isNotEmpty)
            Padding(
              padding: const EdgeInsets.only(bottom: 10),
              child: Text(
                '${list.length} pengumuman diterbitkan',
                style: Ts.caption(),
              ),
            ),
          if (list.isEmpty)
            const EmptyState(
              'Belum ada pengumuman',
              icon: Icons.campaign_outlined,
            ),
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

class _AnnouncementFormScreenState extends State<AnnouncementFormScreen>
    with Loader<AnnouncementFormScreen, Meta> {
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
          () => repo.createAnnouncement(
        title: _title.text.trim(),
        content: _content.text.trim(),
        priority: meta.announcementPriorities[_prio].value,
      ),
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
        bottom: meta == null
            ? null
            : ActionBar(
          children: [
            SrtButton(
              label: 'Terbitkan',
              onPressed: () => _submit(meta),
              loading: _busy,
            ),
          ],
        ),
        child: FutureView<Meta>(
          future: future,
          onRetry: reload,
          builder: (context, meta) => Form(
            key: _form,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                SrtField(
                  label: 'Judul',
                  hint: 'Contoh: Kerja bakti Minggu pagi',
                  controller: _title,
                  maxLength: 150,
                  validator: requiredValidator,
                ),
                const SizedBox(height: 14),
                const FieldLabel('Prioritas'),
                FilterChips(
                  labels: meta.announcementPriorities
                      .map((o) => o.label)
                      .toList(),
                  selected: _prio,
                  onSelected: (i) => setState(() => _prio = i),
                ),
                const SizedBox(height: 14),
                SrtField(
                  label: 'Isi pengumuman',
                  hint: 'Tulis detail pengumuman...',
                  controller: _content,
                  maxLines: 8,
                  validator: requiredValidator,
                ),
                const SizedBox(height: 14),
                const InfoBanner(
                  'Pengumuman langsung tampil di aplikasi semua warga terverifikasi.',
                ),
              ],
            ),
          ),
        ),
      );
    },
  );
}
