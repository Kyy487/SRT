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

/// Tab "Antrean": semua yang menunggu tindakan pengurus.
class QueueScreen extends StatefulWidget {
  const QueueScreen({super.key, this.initialType});
  final String? initialType;

  @override
  State<QueueScreen> createState() => _QueueScreenState();
}

class _QueueScreenState extends State<QueueScreen> with Loader<QueueScreen, QueueData> {
  late int _f = _types.indexOf(widget.initialType).clamp(0, _types.length - 1);
  String _q = '';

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
                i == 0 ? '${_names[i]} ${q.total}' : '${_names[i]} ${q.counts[_types[i]] ?? 0}',
            ];
            final items = q.items
                .where((e) => _types[_f] == null || e.type == _types[_f])
                .where((e) => _q.isEmpty || e.title.toLowerCase().contains(_q.toLowerCase()) || e.subtitle.toLowerCase().contains(_q.toLowerCase()))
                .toList();
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                TextField(
                  onChanged: (v) => setState(() => _q = v),
                  style: Ts.body(),
                  decoration: InputDecoration(
                    hintText: 'Cari nama atau jenis...',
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
                FilterChips(labels: labels, selected: _f, onSelected: (i) => setState(() => _f = i)),
                const SizedBox(height: 12),
                if (items.isEmpty) const EmptyState('Tidak ada tugas. Semua beres!', icon: Icons.task_alt_outlined),
                for (final i in items) ...[
                  ListRowTile(
                    icon: iconForType(i.type),
                    title: i.title,
                    subtitle: '${i.subtitle} · ${ago(i.createdAt)}',
                    trailing: const StatusBadge('Baru', BadgeKind.warning),
                    onTap: () => _open(i),
                  ),
                  const SizedBox(height: 10),
                ],
              ],
            );
          },
        ),
      );
}
