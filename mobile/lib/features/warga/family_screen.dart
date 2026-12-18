import 'package:flutter/material.dart';

import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/models.dart';
import '../../data/repository.dart';

class FamilyScreen extends StatefulWidget {
  const FamilyScreen({super.key});

  @override
  State<FamilyScreen> createState() => _FamilyScreenState();
}

class _FamilyScreenState extends State<FamilyScreen> with Loader<FamilyScreen, Family> {
  @override
  Future<Family> fetch(Repository r) => r.family();

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Data Keluarga',
        onRefresh: refresh,
        child: FutureView<Family>(
          future: future,
          onRetry: reload,
          builder: (context, f) => FamilyBody(family: f),
        ),
      );
}

/// Dipakai warga (keluarganya) dan pengurus (detail KK warga).
class FamilyBody extends StatelessWidget {
  const FamilyBody({super.key, required this.family});
  final Family family;

  @override
  Widget build(BuildContext context) => Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SrtCard(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('NO. KK', style: Ts.caption()),
                    StatusBadge(family.occupancyLabel, BadgeKind.info),
                  ],
                ),
                const SizedBox(height: 6),
                Text(family.noKk, style: Ts.title()),
                const SizedBox(height: 6),
                Text('Kepala keluarga: ${family.head}', style: Ts.body(Tk.textMuted)),
                const SizedBox(height: 2),
                Text(family.addressBlock, style: Ts.caption()),
              ],
            ),
          ),
          const SizedBox(height: 12),
          SrtCard(
            padding: const EdgeInsets.all(14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Ringkasan hitung kependudukan', style: Ts.subtitle()),
                const SizedBox(height: 6),
                KvRow('Total anggota', '${family.members.length} jiwa'),
                KvRow('Rata-rata usia', family.members.isEmpty
                    ? '-'
                    : '${(family.members.map((m) => m.age).fold<int>(0, (a,b)=>a+b) / family.members.length).toStringAsFixed(1)} tahun'),
                KvRow('Anak/Remaja (<18)', '${family.members.where((m) => m.age < 18).length}'),
                KvRow('Lansia (>=60)', '${family.members.where((m) => m.age >= 60).length}'),
              ],
            ),
          ),
          const SizedBox(height: 16),
          SectionTitle('Anggota keluarga (${family.members.length})'),
          const SizedBox(height: 10),
          if (family.members.isEmpty) const EmptyState('Belum ada anggota terdaftar'),
          for (final m in family.members) ...[
            ListRowTile(
              icon: Icons.person_outline,
              title: m.fullName,
              subtitle: '${m.relationshipLabel} • ${m.age} th (hitung dari tanggal lahir) • ${m.genderLabel}',
            ),
            const SizedBox(height: 10),
          ],
        ],
      );
}
