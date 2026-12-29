import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/models.dart';

const _periodNames = ['Bulan ini', '3 bulan', 'Tahun ini'];
const _periodValues = ['month', 'quarter', 'year'];

class AnalyticsScreen extends StatefulWidget {
  const AnalyticsScreen({super.key});

  @override
  State<AnalyticsScreen> createState() => _AnalyticsScreenState();
}

class _AnalyticsScreenState extends State<AnalyticsScreen> {
  late Future<Analytics> _f;
  int _p = 0;

  @override
  void initState() {
    super.initState();
    _f = _load();
  }

  Future<Analytics> _load() =>
      AppScope.read(context).repo.analytics(_periodValues[_p]);

  void _reload() => setState(() => _f = _load());

  Widget _sectionHeader(IconData icon, String title, {Color color = Tk.primaryStrong}) =>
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
            Text(title, style: Ts.subtitle().copyWith(fontWeight: FontWeight.w600)),
          ],
        ),
      );

  Widget _group(String title, List<LabelCount> items) {
    final max = items.fold<int>(1, (m, e) => e.count > m ? e.count : m);
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        if (title.isNotEmpty) ...[
          Text(title, style: Ts.label(Tk.textMuted)),
          const SizedBox(height: 6),
        ],
        if (items.isEmpty)
          Text('Belum ada data pada periode ini.', style: Ts.caption())
        else
          for (final e in items) LabeledProgress(e.label, e.count, e.count / max),
      ],
    );
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
    title: 'Laporan & Analitik',
    onRefresh: () async {
      _reload();
      try {
        await _f;
      } catch (_) {}
    },
    child: Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        FilterChips(
          labels: _periodNames,
          selected: _p,
          onSelected: (i) {
            _p = i;
            _reload();
          },
        ),
        const SizedBox(height: 14),
        FutureView<Analytics>(
          future: _f,
          onRetry: _reload,
          builder: (context, a) {
            final pct = a.collectionRate;
            final isGood = pct >= 80;
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // 1. Kartu Utama Penerimaan Iuran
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
                              Text(
                                'Penerimaan iuran',
                                style: Ts.subtitle().copyWith(
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                            ],
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 8,
                              vertical: 3,
                            ),
                            decoration: BoxDecoration(
                              color: isGood ? Tk.successSoft : Tk.surface,
                              borderRadius: BorderRadius.circular(4),
                              border: Border.all(
                                color: isGood ? Tk.success : Tk.border,
                              ),
                            ),
                            child: Text(
                              '${pct.toStringAsFixed(0)}%',
                              style: Ts.label(
                                isGood ? Tk.success : Tk.primary,
                              ).copyWith(fontWeight: FontWeight.w600),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 10),
                      ProgressLine(pct / 100),
                      const SizedBox(height: 12),
                      Row(
                        children: [
                          Expanded(
                            child: _MoneyCol(
                              label: 'Ditagihkan',
                              value: rupiah(a.billed),
                              color: Tk.text,
                            ),
                          ),
                          Expanded(
                            child: _MoneyCol(
                              label: 'Terbayar',
                              value: rupiah(a.paid),
                              color: Tk.success,
                            ),
                          ),
                          Expanded(
                            child: _MoneyCol(
                              label: 'Tunggakan',
                              value: rupiah(a.outstanding),
                              color: a.outstanding > 0
                                  ? Tk.danger
                                  : Tk.textMuted,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 12),

                // 2. KPI Strip
                StatStrip([
                  StatItem('${a.lettersTotal}', 'Surat'),
                  StatItem('${a.complaintsTotal}', 'Pengaduan', Tk.warning),
                  StatItem('${a.guestsTotal}', 'Lapor tamu', Tk.primary),
                ]),
                const SizedBox(height: 14),

                // 3. Kartu Surat per Status
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _sectionHeader(Icons.mail_outline, 'Surat per status'),
                      _group('', a.letterStatus),
                    ],
                  ),
                ),
                const SizedBox(height: 12),

                // 4. Kartu Surat per Jenis
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _sectionHeader(
                        Icons.description_outlined,
                        'Surat per jenis',
                      ),
                      _group('', a.letterTypes),
                    ],
                  ),
                ),
                const SizedBox(height: 12),

                // 5. Kartu Pengaduan per Kategori
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _sectionHeader(
                        Icons.warning_amber_rounded,
                        'Pengaduan per kategori',
                        color: Tk.warning,
                      ),
                      _group('', a.complaintCategories),
                    ],
                  ),
                ),
                const SizedBox(height: 12),

                // 6. Kartu Kependudukan
                SrtCard(
                  padding: const EdgeInsets.all(14),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      _sectionHeader(Icons.groups_outlined, 'Kependudukan'),
                      KvRow('Kartu Keluarga', '${a.families}'),
                      KvRow('Anggota keluarga', '${a.members}'),
                      KvRow('Penerima bansos', '${a.bansos}'),
                      const SizedBox(height: 12),
                      _group('Kelompok usia', a.age),
                    ],
                  ),
                ),
                const SizedBox(height: 16),
              ],
            );
          },
        ),
      ],
    ),
  );
}

class _MoneyCol extends StatelessWidget {
  const _MoneyCol({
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
