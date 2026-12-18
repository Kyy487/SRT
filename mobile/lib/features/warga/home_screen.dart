import 'package:flutter/material.dart';

import '../../core/calc.dart';
import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/public_weather_card.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import 'complaints_screens.dart';
import 'dues_screens.dart';
import 'family_screen.dart';
import 'guests_screens.dart';
import 'info_screens.dart';
import 'letters_screens.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> with Loader<HomeScreen, WargaDashboard> {
  @override
  Future<WargaDashboard> fetch(Repository r) => r.dashboard();

  Future<void> _go(Widget page) async {
    await push<void>(context, page);
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) {
    return SrtScaffold(
      title: '',
      onRefresh: refresh,
      child: FutureView<WargaDashboard>(
        future: future,
        onRetry: reload,
        builder: (context, d) => Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 8),
            Row(
              children: [
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text('Selamat datang,', style: Ts.caption()),
                      Text(d.user.name, style: Ts.title(), maxLines: 1, overflow: TextOverflow.ellipsis),
                    ],
                  ),
                ),
                const SizedBox(width: 12),
                Container(
                  width: 44,
                  height: 44,
                  decoration: BoxDecoration(color: Tk.card, shape: BoxShape.circle, border: Border.all(color: Tk.border)),
                  child: const Icon(Icons.notifications_none, size: 20),
                ),
              ],
            ),
            const SizedBox(height: 14),
            _Hero(d: d, onPay: d.nextBill == null ? null : () => _go(BillDetailScreen(billId: d.nextBill!.id))),
            const SizedBox(height: 14),
            Row(
              children: [
                _Menu(Icons.mail_outline, 'Surat', () => _go(const LettersScreen())),
                const SizedBox(width: 10),
                _Menu(Icons.warning_amber_rounded, 'Pengaduan', () => _go(const ComplaintsScreen())),
                const SizedBox(width: 10),
                _Menu(Icons.person_add_alt_outlined, 'Lapor Tamu', () => _go(const GuestsScreen())),
                const SizedBox(width: 10),
                _Menu(Icons.groups_outlined, 'Keluarga', () => _go(const FamilyScreen())),
              ],
            ),
            const SizedBox(height: 14),
            const PublicWeatherCard(compact: true),
            const SizedBox(height: 14),
            StatStrip([
              StatItem('${d.activeLetters}', 'Surat aktif', Tk.primary),
              StatItem('${d.openComplaints}', 'Pengaduan', Tk.warning),
              StatItem(rupiahShort(d.outstandingTotal), 'Tunggakan', d.outstandingTotal > 0 ? Tk.danger : Tk.success),
            ]),
            const SizedBox(height: 18),
            const SectionTitle('Pengumuman terbaru'),
            const SizedBox(height: 10),
            if (d.announcements.isEmpty) const EmptyState('Belum ada pengumuman'),
            for (final a in d.announcements) ...[
              ListRowTile(
                icon: Icons.notifications_none,
                title: a.title,
                subtitle: tgl(a.publishedAt),
                trailing: a.priority == 'normal' ? null : StatusBadge.status(a.priorityLabel, a.priority),
                onTap: () => showAnnouncement(context, a),
              ),
              const SizedBox(height: 10),
            ],
            if (d.recentLetters.isNotEmpty) ...[
              const SizedBox(height: 8),
              const SectionTitle('Aktivitas terakhir'),
              const SizedBox(height: 10),
              for (final l in d.recentLetters.take(3)) ...[
                ListRowTile(
                  icon: Icons.mail_outline,
                  title: l.typeLabel,
                  subtitle: ago(l.createdAt),
                  trailing: StatusBadge.status(l.statusLabel, l.status),
                  onTap: () => _go(LetterDetailScreen(letterId: l.id)),
                ),
                const SizedBox(height: 10),
              ],
            ],
          ],
        ),
      ),
    );
  }
}

class _Hero extends StatelessWidget {
  const _Hero({required this.d, required this.onPay});
  final WargaDashboard d;
  final VoidCallback? onPay;

  @override
  Widget build(BuildContext context) {
    final b = d.nextBill;
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(color: Tk.primary, borderRadius: BorderRadius.circular(Tk.r14)),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('TOTAL TAGIHAN IURAN', style: Ts.caption(Tk.primarySoft)),
          const SizedBox(height: 6),
          Text(rupiah(d.outstandingTotal), style: Ts.display(Tk.onPrimary)),
          const SizedBox(height: 6),
          Text(
            b == null || d.outstandingTotal == 0
                ? 'Semua iuran sudah lunas. Terima kasih!'
                : '${b.typeLabel} • jatuh tempo ${tgl(b.dueDate)} (${Calc.dueLabel(b.dueDate)})',
            style: Ts.caption(Tk.primarySoft),
          ),
          const SizedBox(height: 4),
          Text('Hitung tunggakan: Σ sisa tagihan belum lunas = ${rupiah(d.outstandingTotal)}', style: Ts.caption(Tk.primarySoft)),
          if (onPay != null && d.outstandingTotal > 0) ...[
            const SizedBox(height: 12),
            GestureDetector(
              onTap: onPay,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                decoration: BoxDecoration(color: Tk.card, borderRadius: BorderRadius.circular(Tk.r8)),
                child: Text('Bayar sekarang', style: Ts.label(Tk.primary)),
              ),
            ),
          ],
        ],
      ),
    );
  }
}

class _Menu extends StatelessWidget {
  const _Menu(this.icon, this.label, this.onTap);
  final IconData icon;
  final String label;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) => Expanded(
        child: SrtCard(
          padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 4),
          onTap: onTap,
          child: Column(
            children: [
              IconBox(icon),
              const SizedBox(height: 8),
              Text(label, style: Ts.caption(Tk.text), maxLines: 1, overflow: TextOverflow.ellipsis),
            ],
          ),
        ),
      );
}
