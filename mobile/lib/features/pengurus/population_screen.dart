import 'dart:async';

import 'package:flutter/material.dart';

import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import '../warga/family_screen.dart';

const _cats = <String?>[null, 'balita', 'lansia', 'bansos'];
const _catNames = ['Semua', 'Balita', 'Lansia', 'Bansos'];

/// Tab "Warga": data kependudukan (KK) untuk pengurus.
class PopulationScreen extends StatefulWidget {
  const PopulationScreen({super.key});

  @override
  State<PopulationScreen> createState() => _PopulationScreenState();
}

class _PopulationScreenState extends State<PopulationScreen> {
  late Future<List<Family>> _f;
  int _cat = 0;
  String _q = '';
  Timer? _debounce;

  @override
  void initState() {
    super.initState();
    _f = _load();
  }

  @override
  void dispose() {
    _debounce?.cancel();
    super.dispose();
  }

  Future<List<Family>> _load() => AppScope.read(context).repo.families(q: _q, category: _cats[_cat]);

  void _reload() => setState(() => _f = _load());

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Data Warga',
        onRefresh: () async {
          _reload();
          try {
            await _f;
          } catch (_) {}
        },
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            TextField(
              onChanged: (v) {
                _q = v.trim();
                _debounce?.cancel();
                _debounce = Timer(const Duration(milliseconds: 400), _reload);
              },
              style: Ts.body(),
              decoration: InputDecoration(
                hintText: 'Cari nama, alamat, atau No. KK...',
                hintStyle: Ts.body(Tk.textMuted),
                prefixIcon: const Icon(Icons.search, size: 18, color: Tk.textMuted),
                filled: true,
                fillColor: Tk.card,
                isDense: true,
                contentPadding: const EdgeInsets.symmetric(vertical: 13),
                enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(22), borderSide: const BorderSide(color: Tk.border)),
                focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(22), borderSide: const BorderSide(color: Tk.primary)),
              ),
            ),
            const SizedBox(height: 12),
            FilterChips(
              labels: _catNames,
              selected: _cat,
              onSelected: (i) {
                _cat = i;
                _reload();
              },
            ),
            const SizedBox(height: 12),
            FutureView<List<Family>>(
              future: _f,
              onRetry: _reload,
              builder: (context, list) => Column(
                children: [
                  if (list.isEmpty) const EmptyState('Data tidak ditemukan', icon: Icons.groups_outlined),
                  for (final f in list) ...[
                    ListRowTile(
                      icon: Icons.groups_outlined,
                      title: 'Keluarga ${f.head}',
                      subtitle: '${f.addressBlock} · ${f.membersCount} anggota',
                      trailing: f.bansos ? const StatusBadge('Bansos', BadgeKind.warning) : StatusBadge(f.occupancyLabel, BadgeKind.info),
                      onTap: () => push<void>(context, FamilyAdminScreen(id: f.id)),
                    ),
                    const SizedBox(height: 10),
                  ],
                ],
              ),
            ),
          ],
        ),
      );
}

class FamilyAdminScreen extends StatefulWidget {
  const FamilyAdminScreen({super.key, required this.id});
  final int id;

  @override
  State<FamilyAdminScreen> createState() => _FamilyAdminScreenState();
}

class _FamilyAdminScreenState extends State<FamilyAdminScreen> with Loader<FamilyAdminScreen, Family> {
  @override
  Future<Family> fetch(Repository r) => r.adminFamily(widget.id);

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Detail Keluarga',
        onRefresh: refresh,
        child: FutureView<Family>(future: future, onRetry: reload, builder: (context, f) => FamilyBody(family: f)),
      );
}
