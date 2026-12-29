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
  final _searchCtrl = TextEditingController();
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
    _searchCtrl.dispose();
    super.dispose();
  }

  Future<List<Family>> _load() =>
      AppScope.read(context).repo.families(q: _q, category: _cats[_cat]);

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
        // Search Bar bergaya Dashboard
        TextField(
          controller: _searchCtrl,
          onChanged: (v) {
            setState(() => _q = v.trim());
            _debounce?.cancel();
            _debounce = Timer(const Duration(milliseconds: 400), _reload);
          },
          style: Ts.body(),
          decoration: InputDecoration(
            hintText: 'Cari nama, alamat, atau No. KK...',
            hintStyle: Ts.body(Tk.textMuted),
            prefixIcon: const Icon(
              Icons.search,
              size: 18,
              color: Tk.textMuted,
            ),
            suffixIcon: _q.isNotEmpty
                ? IconButton(
              icon: const Icon(
                Icons.close,
                size: 18,
                color: Tk.textMuted,
              ),
              onPressed: () {
                _searchCtrl.clear();
                setState(() => _q = '');
                _debounce?.cancel();
                _reload();
              },
            )
                : null,
            filled: true,
            fillColor: Tk.card,
            isDense: true,
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 12,
              vertical: 12,
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(Tk.r8),
              borderSide: const BorderSide(color: Tk.border),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(Tk.r8),
              borderSide: const BorderSide(color: Tk.primary, width: 1.5),
            ),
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
        const SizedBox(height: 14),
        FutureView<List<Family>>(
          future: _f,
          onRetry: _reload,
          builder: (context, list) => Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              if (list.isNotEmpty)
                Padding(
                  padding: const EdgeInsets.only(bottom: 10),
                  child: Row(
                    children: [
                      const Icon(
                        Icons.family_restroom_outlined,
                        size: 15,
                        color: Tk.primaryStrong,
                      ),
                      const SizedBox(width: 6),
                      Text(
                        'Menampilkan ${list.length} Kartu Keluarga',
                        style: Ts.caption(Tk.textMuted),
                      ),
                    ],
                  ),
                ),
              if (list.isEmpty)
                EmptyState(
                  _q.isNotEmpty
                      ? 'Data "$_q" tidak ditemukan.'
                      : 'Data tidak ditemukan.',
                  icon: _q.isNotEmpty
                      ? Icons.search_off_outlined
                      : Icons.groups_outlined,
                ),
              for (final f in list) ...[
                _FamilyCard(
                  family: f,
                  onTap: () =>
                      push<void>(context, FamilyAdminScreen(id: f.id)),
                ),
                const SizedBox(height: 10),
              ],
              const SizedBox(height: 12),
            ],
          ),
        ),
      ],
    ),
  );
}

class _FamilyCard extends StatelessWidget {
  const _FamilyCard({
    required this.family,
    required this.onTap,
  });

  final Family family;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final isBansos = family.bansos;
    return SrtCard(
      padding: EdgeInsets.zero,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(Tk.r12),
        child: Padding(
          padding: const EdgeInsets.all(14),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                padding: const EdgeInsets.all(9),
                decoration: BoxDecoration(
                  color: isBansos ? Tk.warningSoft : Tk.surface,
                  borderRadius: BorderRadius.circular(Tk.r8),
                ),
                child: Icon(
                  Icons.groups_outlined,
                  size: 18,
                  color: isBansos ? Tk.warning : Tk.primaryStrong,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Expanded(
                          child: Text(
                            'Keluarga ${family.head}',
                            style: Ts.subtitle().copyWith(
                              fontWeight: FontWeight.w600,
                            ),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                        ),
                        const SizedBox(width: 8),
                        isBansos
                            ? const StatusBadge('Bansos', BadgeKind.warning)
                            : StatusBadge(family.occupancyLabel, BadgeKind.info),
                      ],
                    ),
                    const SizedBox(height: 4),
                    Row(
                      children: [
                        const Icon(
                          Icons.location_on_outlined,
                          size: 13,
                          color: Tk.textMuted,
                        ),
                        const SizedBox(width: 4),
                        Expanded(
                          child: Text(
                            family.addressBlock,
                            style: Ts.body(Tk.textMuted),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        const Icon(
                          Icons.person_outline,
                          size: 13,
                          color: Tk.textMuted,
                        ),
                        const SizedBox(width: 4),
                        Text(
                          '${family.membersCount} anggota',
                          style: Ts.caption(),
                        ),
                        const Spacer(),
                        Text(
                          'Detail',
                          style: Ts.caption(Tk.primary).copyWith(
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                        const SizedBox(width: 2),
                        const Icon(
                          Icons.chevron_right,
                          size: 16,
                          color: Tk.primary,
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class FamilyAdminScreen extends StatefulWidget {
  const FamilyAdminScreen({super.key, required this.id});
  final int id;

  @override
  State<FamilyAdminScreen> createState() => _FamilyAdminScreenState();
}

class _FamilyAdminScreenState extends State<FamilyAdminScreen>
    with Loader<FamilyAdminScreen, Family> {
  @override
  Future<Family> fetch(Repository r) => r.adminFamily(widget.id);

  @override
  Widget build(BuildContext context) => SrtScaffold(
    title: 'Detail Keluarga',
    onRefresh: refresh,
    child: FutureView<Family>(
      future: future,
      onRetry: reload,
      builder: (context, f) => FamilyBody(family: f),
    ),
  );
}
