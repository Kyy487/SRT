import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/models.dart';
import '../../data/repository.dart';
import 'admin_details.dart';

const _types = <String?>[null, 'verifikasi', 'surat', 'pengaduan', 'iuran'];
const _names = ['Semua', 'Akun', 'Surat', 'Pengaduan', 'Iuran'];

IconData iconForType(String t) => switch (t) {
  'verifikasi' => Icons.verified_user_outlined,
  'surat' => Icons.mail_outline,
  'pengaduan' => Icons.warning_amber_rounded,
  _ => Icons.account_balance_wallet_outlined,
};

String _labelForType(String t) => switch (t) {
  'verifikasi' => 'Verifikasi Akun',
  'surat' => 'Surat Masuk',
  'pengaduan' => 'Pengaduan',
  _ => 'Bukti Iuran',
};

(Color, Color, BadgeKind) _styleForType(String t) => switch (t) {
  'verifikasi' => (Tk.warning, Tk.warningSoft, BadgeKind.warning),
  'surat' => (Tk.primaryStrong, Tk.surface, BadgeKind.neutral),
  'pengaduan' => (Tk.danger, Tk.dangerSoft, BadgeKind.danger),
  _ => (Tk.primary, Tk.primarySoft, BadgeKind.info),
};

/// Tab "Antrean": semua yang menunggu tindakan pengurus.
class QueueScreen extends StatefulWidget {
  const QueueScreen({super.key, this.initialType});
  final String? initialType;

  @override
  State<QueueScreen> createState() => _QueueScreenState();
}

class _QueueScreenState extends State<QueueScreen>
    with Loader<QueueScreen, QueueData> {
  late int _f = _types.indexOf(widget.initialType).clamp(0, _types.length - 1);
  final _searchCtrl = TextEditingController();
  String _q = '';

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  @override
  Future<QueueData> fetch(Repository r) => r.queue();

  Future<void> _open(QueueItem i) async {
    final page = switch (i.type) {
      'verifikasi' => VerificationDetailScreen(id: i.id),
      'surat' => AdminLetterDetailScreen(id: i.id),
      'pengaduan' => AdminComplaintDetailScreen(id: i.id),
      _ => PaymentVerifyScreen(id: i.id),
    };
    await push<void>(context, page);
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
    title: 'Antrean Tugas',
    onRefresh: refresh,
    child: FutureView<QueueData>(
      future: future,
      onRetry: reload,
      builder: (context, q) {
        final labels = [
          for (var i = 0; i < _names.length; i++)
            i == 0
                ? '${_names[i]} ${q.total}'
                : '${_names[i]} ${q.counts[_types[i]] ?? 0}',
        ];
        final query = _q.trim().toLowerCase();
        final items = q.items
            .where((e) => _types[_f] == null || e.type == _types[_f])
            .where((e) =>
        query.isEmpty ||
            e.title.toLowerCase().contains(query) ||
            e.subtitle.toLowerCase().contains(query))
            .toList();

        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // 1. RINGKASAN ANTREAN (Compact KPI strip)
            Container(
              width: double.infinity,
              padding:
              const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
              decoration: BoxDecoration(
                color: q.total > 0 ? Tk.surface : Tk.successSoft,
                borderRadius: BorderRadius.circular(Tk.r8),
                border: Border.all(
                  color: q.total > 0 ? Tk.border : Tk.success,
                ),
              ),
              child: Row(
                children: [
                  Icon(
                    q.total > 0
                        ? Icons.pending_actions_outlined
                        : Icons.task_alt_outlined,
                    size: 18,
                    color: q.total > 0 ? Tk.primaryStrong : Tk.success,
                  ),
                  const SizedBox(width: 10),
                  Expanded(
                    child: Text(
                      q.total > 0
                          ? '${q.total} tugas menunggu tindakan pengurus'
                          : 'Semua antrean sudah selesai ditangani',
                      style: Ts.label(
                        q.total > 0 ? Tk.text : Tk.success,
                      ).copyWith(fontWeight: FontWeight.w600),
                    ),
                  ),
                ],
              ),
            ),

            const SizedBox(height: 12),

            // 2. SEARCH BAR BERGAYA DASHBOARD
            TextField(
              controller: _searchCtrl,
              onChanged: (v) => setState(() => _q = v),
              style: Ts.body(),
              decoration: InputDecoration(
                hintText: 'Cari nama warga atau jenis tugas...',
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

            // 3. FILTER CHIPS
            FilterChips(
              labels: labels,
              selected: _f,
              onSelected: (i) => setState(() => _f = i),
            ),

            const SizedBox(height: 14),

            // 4. INFO HASIL FILTER
            if (items.isNotEmpty)
              Padding(
                padding: const EdgeInsets.only(bottom: 8),
                child: Text(
                  'Menampilkan ${items.length} tugas',
                  style: Ts.caption(),
                ),
              ),

            // 5. DAFTAR TUGAS / EMPTY STATE
            if (items.isEmpty)
              EmptyState(
                query.isNotEmpty
                    ? 'Tidak ada tugas yang cocok dengan "$_q".'
                    : 'Tidak ada tugas. Semua beres!',
                icon: query.isNotEmpty
                    ? Icons.search_off_outlined
                    : Icons.task_alt_outlined,
              ),
            for (final i in items) ...[
              _QueueCard(
                item: i,
                onTap: () => _open(i),
              ),
              const SizedBox(height: 10),
            ],
            const SizedBox(height: 12),
          ],
        );
      },
    ),
  );
}

class _QueueCard extends StatelessWidget {
  const _QueueCard({
    required this.item,
    required this.onTap,
  });

  final QueueItem item;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final (accent, softBg, badgeKind) = _styleForType(item.type);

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
              // Ikon kategori dengan warna semantik
              Container(
                padding: const EdgeInsets.all(9),
                decoration: BoxDecoration(
                  color: softBg,
                  borderRadius: BorderRadius.circular(Tk.r8),
                ),
                child: Icon(
                  iconForType(item.type),
                  size: 18,
                  color: accent,
                ),
              ),
              const SizedBox(width: 12),
              // Konten utama
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Expanded(
                          child: Text(
                            item.title,
                            style: Ts.subtitle().copyWith(
                              fontWeight: FontWeight.w600,
                            ),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                        ),
                        const SizedBox(width: 8),
                        StatusBadge(_labelForType(item.type), badgeKind),
                      ],
                    ),
                    const SizedBox(height: 4),
                    Text(
                      item.subtitle,
                      style: Ts.body(Tk.textMuted),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        const Icon(
                          Icons.schedule_outlined,
                          size: 13,
                          color: Tk.textMuted,
                        ),
                        const SizedBox(width: 4),
                        Text(
                          ago(item.createdAt),
                          style: Ts.caption(),
                        ),
                        const Spacer(),
                        Text(
                          'Tinjau',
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
