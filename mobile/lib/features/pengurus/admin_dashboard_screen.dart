import 'package:flutter/material.dart';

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

class _AdminDashboardScreenState extends State<AdminDashboardScreen>
    with Loader<AdminDashboardScreen, AdminDashboard> {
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
        final pct = (frac * 100).round();
        final totalPending = d.pendingVerifications +
            d.pendingLetters +
            d.pendingComplaints +
            d.pendingPayments;
        final sisaTagihan =
        (d.monthBilled - d.monthPaid) < 0 ? 0 : (d.monthBilled - d.monthPaid);

        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 8),

            // 1. HEADER GREETING CARD (Aksen Brand Rose)
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(16),
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  colors: [Tk.primaryStrong, Tk.primary],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(Tk.r12),
              ),
              child: Row(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          'Selamat datang,',
                          style: Ts.caption(Colors.white.withValues(alpha: 0.85)),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          d.user.name,
                          style: Ts.title(Tk.onPrimary),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                        ),
                        const SizedBox(height: 6),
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
                            '${d.user.jabatanLabel ?? 'Pengurus'} RT',
                            style: Ts.caption(Tk.onPrimary).copyWith(
                              fontWeight: FontWeight.w600,
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 12),
                  Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 10,
                      vertical: 8,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.16),
                      borderRadius: BorderRadius.circular(Tk.r8),
                      border: Border.all(
                        color: Colors.white.withValues(alpha: 0.25),
                      ),
                    ),
                    child: Column(
                      children: [
                        Text(
                          '$totalPending',
                          style: Ts.title(Tk.onPrimary),
                        ),
                        Text(
                          'Antrean',
                          style: Ts.caption(Colors.white.withValues(alpha: 0.9)),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 16),

            // 2. KPI GRID 2x2 DENGAN IKON & AKSEN WARNA
            Row(
              children: [
                _StatCard(
                  value: '${d.families}',
                  label: 'Kartu Keluarga',
                  icon: Icons.family_restroom_outlined,
                  accentColor: Tk.primaryStrong,
                  softBg: Tk.surface,
                ),
                const SizedBox(width: 10),
                _StatCard(
                  value: '${d.citizens}',
                  label: 'Warga terdaftar',
                  icon: Icons.groups_outlined,
                  accentColor: Tk.primary,
                  softBg: Tk.surface,
                ),
              ],
            ),
            const SizedBox(height: 10),
            Row(
              children: [
                _StatCard(
                  value: '${d.pendingVerifications}',
                  label: 'Menunggu verifikasi',
                  icon: Icons.verified_user_outlined,
                  accentColor: Tk.warning,
                  softBg: Tk.warningSoft,
                  valueColor: d.pendingVerifications > 0 ? Tk.warning : Tk.text,
                ),
                const SizedBox(width: 10),
                _StatCard(
                  value: rupiahShort(d.unpaidTotal),
                  label: 'Tunggakan iuran',
                  icon: Icons.account_balance_wallet_outlined,
                  accentColor: Tk.danger,
                  softBg: Tk.dangerSoft,
                  valueColor: d.unpaidTotal > 0 ? Tk.danger : Tk.text,
                ),
              ],
            ),

            const SizedBox(height: 18),

            // 3. KARTU PROGRES IURAN BULAN INI (Dinaikkan agar mudah dipindai)
            SrtCard(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          const Icon(
                            Icons.payments_outlined,
                            size: 16,
                            color: Tk.primaryStrong,
                          ),
                          const SizedBox(width: 6),
                          Text('Penerimaan iuran bulan ini', style: Ts.subtitle()),
                        ],
                      ),
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 8,
                          vertical: 3,
                        ),
                        decoration: BoxDecoration(
                          color: pct >= 80 ? Tk.successSoft : Tk.surface,
                          borderRadius: BorderRadius.circular(4),
                          border: Border.all(
                            color: pct >= 80 ? Tk.success : Tk.border,
                          ),
                        ),
                        child: Text(
                          '$pct%',
                          style: Ts.label(
                            pct >= 80 ? Tk.success : Tk.primary,
                          ),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 10),
                  ProgressLine(frac),
                  const SizedBox(height: 10),
                  Row(
                    children: [
                      Expanded(
                        child: _MiniMoney(
                          label: 'Terkumpul',
                          value: rupiah(d.monthPaid),
                          color: Tk.success,
                        ),
                      ),
                      Expanded(
                        child: _MiniMoney(
                          label: 'Target',
                          value: rupiah(d.monthBilled),
                          color: Tk.text,
                        ),
                      ),
                      Expanded(
                        child: _MiniMoney(
                          label: 'Sisa',
                          value: rupiah(sisaTagihan),
                          color: sisaTagihan > 0 ? Tk.danger : Tk.textMuted,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),

            const SizedBox(height: 20),

            // 4. SECTION PERLU TINDAKAN
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const SectionTitle('Perlu tindakan'),
                StatusBadge(
                  totalPending > 0 ? '$totalPending aktif' : 'Semua beres',
                  totalPending > 0 ? BadgeKind.warning : BadgeKind.neutral,
                ),
              ],
            ),
            const SizedBox(height: 10),
            ListRowTile(
              icon: Icons.verified_user_outlined,
              title: 'Verifikasi akun',
              subtitle: '${d.pendingVerifications} warga menunggu',
              trailing: StatusBadge(
                '${d.pendingVerifications}',
                d.pendingVerifications > 0 ? BadgeKind.warning : BadgeKind.neutral,
              ),
              onTap: () => _queue('verifikasi'),
            ),
            const SizedBox(height: 10),
            ListRowTile(
              icon: Icons.mail_outline,
              title: 'Surat masuk',
              subtitle: '${d.pendingLetters} menunggu diproses',
              trailing: StatusBadge(
                '${d.pendingLetters}',
                d.pendingLetters > 0 ? BadgeKind.warning : BadgeKind.neutral,
              ),
              onTap: () => _queue('surat'),
            ),
            const SizedBox(height: 10),
            ListRowTile(
              icon: Icons.warning_amber_rounded,
              title: 'Pengaduan baru',
              subtitle: '${d.pendingComplaints} belum ditanggapi',
              trailing: StatusBadge(
                '${d.pendingComplaints}',
                d.pendingComplaints > 0 ? BadgeKind.danger : BadgeKind.neutral,
              ),
              onTap: () => _queue('pengaduan'),
            ),
            const SizedBox(height: 10),
            ListRowTile(
              icon: Icons.account_balance_wallet_outlined,
              title: 'Bukti iuran',
              subtitle: '${d.pendingPayments} perlu diverifikasi',
              trailing: StatusBadge(
                '${d.pendingPayments}',
                d.pendingPayments > 0 ? BadgeKind.info : BadgeKind.neutral,
              ),
              onTap: () => _queue('iuran'),
            ),
            const SizedBox(height: 16),
          ],
        );
      },
    ),
  );
}

class _StatCard extends StatelessWidget {
  const _StatCard({
    required this.value,
    required this.label,
    required this.icon,
    required this.accentColor,
    required this.softBg,
    this.valueColor = Tk.text,
  });

  final String value;
  final String label;
  final IconData icon;
  final Color accentColor;
  final Color softBg;
  final Color valueColor;

  @override
  Widget build(BuildContext context) => Expanded(
    child: SrtCard(
      padding: const EdgeInsets.all(14),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Container(
                padding: const EdgeInsets.all(6),
                decoration: BoxDecoration(
                  color: softBg,
                  borderRadius: BorderRadius.circular(Tk.r8),
                ),
                child: Icon(icon, size: 16, color: accentColor),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(
            value,
            style: Ts.title(valueColor),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
          const SizedBox(height: 2),
          Text(
            label,
            style: Ts.caption(),
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
        ],
      ),
    ),
  );
}

class _MiniMoney extends StatelessWidget {
  const _MiniMoney({
    required this.label,
    required this.value,
    required this.color,
  });

  final String label;
  final String value;
  final Color color;

  @override
  Widget build(BuildContext context) => Column(
    crossAxisAlignment: CrossAxisAlignment.start,
    children: [
      Text(label, style: Ts.caption()),
      const SizedBox(height: 2),
      Text(
        value,
        style: Ts.label(color).copyWith(fontWeight: FontWeight.w600),
        maxLines: 1,
        overflow: TextOverflow.ellipsis,
      ),
    ],
  );
}
