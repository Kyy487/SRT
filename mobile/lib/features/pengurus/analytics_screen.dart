import 'package:flutter/material.dart';

import '../../core/calc.dart';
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

  Future<Analytics> _load() => AppScope.read(context).repo.analytics(_periodValues[_p]);

  void _reload() => setState(() => _f = _load());

  Widget _group(String title, List<LabelCount> items) {
    final max = items.fold<int>(1, (m, e) => e.count > m ? e.count : m);
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(title, style: Ts.label(Tk.textMuted)),
        const SizedBox(height: 4),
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
            FilterChips(labels: _periodNames, selected: _p, onSelected: (i) {
              _p = i;
              _reload();
            }),
            const SizedBox(height: 12),
            FutureView<Analytics>(
              future: _f,
              onRetry: _reload,
              builder: (context, a) => Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  SrtCard(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text('Penerimaan iuran', style: Ts.subtitle()),
                            Text('${a.collectionRate.toStringAsFixed(0)}%', style: Ts.title(Tk.primary)),
                          ],
                        ),
                        const SizedBox(height: 8),
                        ProgressLine(a.collectionRate / 100),
                        const SizedBox(height: 8),
                        KvRow('Ditagihkan', rupiah(a.billed)),
                        KvRow('Terbayar', rupiah(a.paid)),
                        KvRow('Tunggakan (ditagih-terbayar)', rupiah(a.outstanding), bold: true),
                        KvRow('Collection rate', '${Calc.collectionRate(a.paid, a.billed).toStringAsFixed(1)}%'),
                      ],
                    ),
                  ),
                  const SizedBox(height: 12),
                  StatStrip([
                    StatItem('${a.lettersTotal}', 'Surat'),
                    StatItem('${a.complaintsTotal}', 'Pengaduan', Tk.warning),
                    StatItem('${a.guestsTotal}', 'Lapor tamu', Tk.primary),
                  ]),
                  const SizedBox(height: 12),
                  SrtCard(child: _group('Surat per status', a.letterStatus)),
                  const SizedBox(height: 12),
                  SrtCard(child: _group('Surat per jenis', a.letterTypes)),
                  const SizedBox(height: 12),
                  SrtCard(child: _group('Pengaduan per kategori', a.complaintCategories)),
                  const SizedBox(height: 12),
                  SrtCard(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text('Kependudukan', style: Ts.subtitle()),
                        const SizedBox(height: 6),
                        KvRow('Kartu Keluarga', '${a.families}'),
                        KvRow('Anggota keluarga', '${a.members}'),
                        KvRow('Rata-rata jiwa/KK', Calc.perUnit(a.members, a.families).toStringAsFixed(2)),
                        KvRow('Penerima bansos', '${a.bansos} (${Calc.ratioPercent(a.bansos, a.families).toStringAsFixed(1)}%)'),
                        const SizedBox(height: 8),
                        _group('Kelompok usia', a.age),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      );
}
