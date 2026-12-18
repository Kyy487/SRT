import 'package:flutter/material.dart';

import '../../core/calc.dart';
import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import 'queue_screen.dart';

class AdminDashboardScreen extends StatefulWidget {
  const AdminDashboardScreen({super.key});

  @override
  State<AdminDashboardScreen> createState() => _AdminDashboardScreenState();
}

class _AdminDashboardScreenState extends State<AdminDashboardScreen> with Loader<AdminDashboardScreen, AdminDashboard> {
  @override
  Future<AdminDashboard> fetch(Repository r) => r.adminDashboard();

  Future<void> _queue(String type) async {
    await push<void>(context, QueueScreen(initialType: type));
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: '',
        onRefresh: refresh,
        child: FutureView<AdminDashboard>(
          future: future,
          onRetry: reload,
          builder: (context, d) {
            final frac = d.monthBilled == 0 ? 0.0 : d.monthPaid / d.monthBilled;
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const SizedBox(height: 8),
                Text('Selamat datang,', style: Ts.caption()),
                Text(d.user.name, style: Ts.title()),
                Text('${d.user.jabatanLabel ?? 'Pengurus'} RT', style: Ts.caption(Tk.primary)),
                const SizedBox(height: 14),
                Row(children: [
                  _Stat('${d.families}', 'Kartu Keluarga'),
                  const SizedBox(width: 10),
                  _Stat('${d.citizens}', 'Warga terdaftar'),
                ]),
                const SizedBox(height: 10),
                Row(children: [
                  _Stat('${d.pendingVerifications}', 'Menunggu verifikasi', color: Tk.warning),
                  const SizedBox(width: 10),
                  _Stat(rupiahShort(d.unpaidTotal), 'Tunggakan iuran', color: Tk.danger),
                ]),
                const SizedBox(height: 18),
                const SectionTitle('Perlu tindakan'),
                const SizedBox(height: 10),
                ListRowTile(
                  icon: Icons.verified_user_outlined,
                  title: 'Verifikasi akun',
                  subtitle: '${d.pendingVerifications} warga menunggu',
                  trailing: StatusBadge('${d.pendingVerifications}', d.pendingVerifications > 0 ? BadgeKind.warning : BadgeKind.neutral),
                  onTap: () => _queue('verifikasi'),
                ),
                const SizedBox(height: 10),
                ListRowTile(
                  icon: Icons.mail_outline,
                  title: 'Surat masuk',
                  subtitle: '${d.pendingLetters} menunggu diproses',
                  trailing: StatusBadge('${d.pendingLetters}', d.pendingLetters > 0 ? BadgeKind.warning : BadgeKind.neutral),
                  onTap: () => _queue('surat'),
                ),
                const SizedBox(height: 10),
                ListRowTile(
                  icon: Icons.warning_amber_rounded,
                  title: 'Pengaduan baru',
                  subtitle: '${d.pendingComplaints} belum ditanggapi',
                  trailing: StatusBadge('${d.pendingComplaints}', d.pendingComplaints > 0 ? BadgeKind.danger : BadgeKind.neutral),
                  onTap: () => _queue('pengaduan'),
                ),
                const SizedBox(height: 10),
                ListRowTile(
                  icon: Icons.account_balance_wallet_outlined,
                  title: 'Bukti iuran',
                  subtitle: '${d.pendingPayments} perlu diverifikasi',
                  trailing: StatusBadge('${d.pendingPayments}', d.pendingPayments > 0 ? BadgeKind.info : BadgeKind.neutral),
                  onTap: () => _queue('iuran'),
                ),
                const SizedBox(height: 14),
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('Penerimaan iuran bulan ini', style: Ts.subtitle()),
                          Text('${(frac * 100).round()}%', style: Ts.label(Tk.primary)),
                        ],
                      ),
                      const SizedBox(height: 8),
                      ProgressLine(frac),
                      const SizedBox(height: 6),
                      Text('${rupiah(d.monthPaid)} terkumpul dari ${rupiah(d.monthBilled)}', style: Ts.caption()),
                      const SizedBox(height: 4),
                      Text('Rumus: collection rate = terbayar / tertagih x 100% = ${Calc.collectionRate(d.monthPaid, d.monthBilled).toStringAsFixed(1)}%', style: Ts.caption(Tk.primary)),
                      Text('Sisa bulan ini: ${rupiah(Calc.sisaTagihan(d.monthBilled, d.monthPaid))}', style: Ts.caption()),
                    ],
                  ),
                ),
              ],
            );
          },
        ),
      );
}

class _Stat extends StatelessWidget {
  const _Stat(this.value, this.label, {this.color = Tk.text});
  final String value;
  final String label;
  final Color color;

  @override
  Widget build(BuildContext context) => Expanded(
        child: SrtCard(
          padding: const EdgeInsets.all(14),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(value, style: Ts.title(color), maxLines: 1, overflow: TextOverflow.ellipsis),
              const SizedBox(height: 2),
              Text(label, style: Ts.caption()),
            ],
          ),
        ),
      );
}
