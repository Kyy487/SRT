import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../core/calc.dart';
import '../../core/format.dart';
import '../../core/theme/tokens.dart';
import '../../core/config.dart';
import '../../core/state/app_state.dart';
import '../../core/widgets/loader.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';
import '../../data/repository.dart';

/// Tab "Iuran".
class DuesScreen extends StatefulWidget {
  const DuesScreen({super.key});

  @override
  State<DuesScreen> createState() => _DuesScreenState();
}

class _DuesScreenState extends State<DuesScreen> with Loader<DuesScreen, BillsResult> {
  int _tab = 0; // 0 tagihan, 1 riwayat

  @override
  Future<BillsResult> fetch(Repository r) => r.bills();

  Future<void> _open(Bill b) async {
    await push<void>(context, BillDetailScreen(billId: b.id));
    if (mounted) reload();
  }

  @override
  Widget build(BuildContext context) => SrtScaffold(
        title: 'Iuran',
        onRefresh: refresh,
        child: FutureView<BillsResult>(
          future: future,
          onRetry: reload,
          builder: (context, r) {
            final paidCount = r.bills.where((b) => b.isPaid).length;
            final list = r.bills.where((b) => _tab == 0 ? !b.isPaid : b.isPaid).toList();
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  width: double.infinity,
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(color: Tk.primary, borderRadius: BorderRadius.circular(Tk.r14)),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text('TOTAL BELUM DIBAYAR', style: Ts.caption(Tk.primarySoft)),
                      const SizedBox(height: 4),
                      Text(rupiah(r.outstandingTotal), style: Ts.display(Tk.onPrimary)),
                      const SizedBox(height: 6),
                      Text('Rumus: total tunggakan = Σ (nominal - terbayar terverifikasi)', style: Ts.caption(Tk.primarySoft)),
                    ],
                  ),
                ),
                const SizedBox(height: 12),
                if (r.bills.isNotEmpty)
                  SrtCard(
                    padding: const EdgeInsets.all(14),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Text('Progres pembayaran', style: Ts.subtitle()),
                            StatusBadge('$paidCount/${r.bills.length} lunas', paidCount == r.bills.length ? BadgeKind.success : BadgeKind.info),
                          ],
                        ),
                        const SizedBox(height: 8),
                        ProgressLine(paidCount / r.bills.length),
                      ],
                    ),
                  ),
                const SizedBox(height: 12),
                FilterChips(labels: const ['Tagihan', 'Riwayat'], selected: _tab, onSelected: (i) => setState(() => _tab = i)),
                const SizedBox(height: 12),
                if (list.isEmpty) EmptyState(_tab == 0 ? 'Tidak ada tagihan. Semua lunas!' : 'Belum ada riwayat', icon: Icons.account_balance_wallet_outlined),
                for (final b in list) ...[
                  ListRowTile(
                    icon: Icons.account_balance_wallet_outlined,
                    title: '${b.typeLabel} • ${b.periodLabel}',
                    subtitle: b.isPaid ? '${rupiah(b.amount)} • lunas' : '${rupiah(b.outstanding)} • jatuh tempo ${tgl(b.dueDate)} (${Calc.dueLabel(b.dueDate)})',
                    trailing: b.hasPending ? const StatusBadge('Diverifikasi', BadgeKind.info) : StatusBadge.status(b.statusLabel, b.status),
                    onTap: () => _open(b),
                  ),
                  const SizedBox(height: 10),
                ],
              ],
            );
          },
        ),
      );
}

// ---------------------------------------------------------------- detail tagihan
class BillDetailScreen extends StatefulWidget {
  const BillDetailScreen({super.key, required this.billId});
  final int billId;

  @override
  State<BillDetailScreen> createState() => _BillDetailScreenState();
}

class _BillDetailScreenState extends State<BillDetailScreen> with Loader<BillDetailScreen, Bill> {
  @override
  Future<Bill> fetch(Repository r) => r.bill(widget.billId);

  Future<void> _pay(Bill b) async {
    final done = await push<bool>(context, PayBillScreen(bill: b));
    if (done == true && mounted) reload();
  }

  @override
  Widget build(BuildContext context) => FutureBuilder<Bill>(
        future: future,
        builder: (context, snap) {
          final b = snap.data;
          final canPay = b != null && !b.isPaid && !b.hasPending;
          return SrtScaffold(
            title: 'Detail Tagihan',
            onRefresh: refresh,
            bottom: canPay ? ActionBar(children: [SrtButton(label: 'Bayar / Unggah Bukti', onPressed: () => _pay(b))]) : null,
            child: FutureView<Bill>(
              future: future,
              onRetry: reload,
              builder: (context, b) => Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  SrtCard(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(child: Text('${b.typeLabel} · ${b.periodLabel}', style: Ts.subtitle())),
                            StatusBadge.status(b.statusLabel, b.status),
                          ],
                        ),
                        const SizedBox(height: 8),
                        KvRow('Tagihan', rupiah(b.amount)),
                        KvRow('Terbayar', rupiah(b.paid)),
                        KvRow('Sisa (nominal - terbayar)', rupiah(b.outstanding), bold: true),
                        KvRow('Progres bayar', '${Calc.collectionRate(b.paid, b.amount).toStringAsFixed(1)}%'),
                        KvRow('Jatuh tempo', tgl(b.dueDate)),
                        KvRow('Countdown', Calc.dueLabel(b.dueDate, isPaid: b.isPaid)),
                        KvRow('Sisa bayar', rupiah(Calc.sisaTagihan(b.amount, b.paid)), bold: true),
                      ],
                    ),
                  ),
                  if (b.hasPending) ...[
                    const SizedBox(height: 12),
                    const InfoBanner('Bukti pembayaran sedang diverifikasi pengurus (maks. 1×24 jam).', icon: Icons.hourglass_top_rounded),
                  ],
                  const SizedBox(height: 16),
                  const SectionTitle('Riwayat pembayaran'),
                  const SizedBox(height: 10),
                  if (b.payments.isEmpty) const EmptyState('Belum ada pembayaran', icon: Icons.receipt_long_outlined),
                  for (final p in b.payments) ...[
                    SrtCard(
                      padding: const EdgeInsets.all(12),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Row(
                            mainAxisAlignment: MainAxisAlignment.spaceBetween,
                            children: [
                              Text(rupiah(p.paidAmount), style: Ts.subtitle()),
                              StatusBadge.status(p.statusLabel, p.status),
                            ],
                          ),
                          const SizedBox(height: 4),
                          Text('Dibayar ${tgl(p.paidAt)}', style: Ts.caption()),
                          if (p.adminNotes != null && p.adminNotes!.isNotEmpty) ...[
                            const SizedBox(height: 6),
                            Text('Catatan pengurus: ${p.adminNotes}', style: Ts.caption(Tk.danger)),
                          ],
                        ],
                      ),
                    ),
                    const SizedBox(height: 10),
                  ],
                ],
              ),
            ),
          );
        },
      );
}

// ---------------------------------------------------------------- bayar
class PayBillScreen extends StatefulWidget {
  const PayBillScreen({super.key, required this.bill});
  final Bill bill;

  @override
  State<PayBillScreen> createState() => _PayBillScreenState();
}

class _PayBillScreenState extends State<PayBillScreen> {
  final _form = GlobalKey<FormState>();
  late final TextEditingController _amount = TextEditingController(text: '${widget.bill.outstanding}');
  DateTime? _paidAt = DateTime.now();
  String? _proof;
  bool _busy = false;

  @override
  void dispose() {
    _amount.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!(_form.currentState?.validate() ?? false)) return;
    final repo = AppScope.read(context).repo;
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => repo.payBill(billId: widget.bill.id, amount: int.parse(_amount.text), paidAt: _paidAt!, proofPath: _proof!),
      success: 'Bukti pembayaran terkirim. Menunggu verifikasi pengurus.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) Navigator.of(context).pop(true);
  }

  @override
  Widget build(BuildContext context) {
    final b = widget.bill;
    return SrtScaffold(
      title: 'Bayar Iuran',
      bottom: ActionBar(children: [SrtButton(label: 'Kirim Bukti Pembayaran', onPressed: _submit, loading: _busy)]),
      child: Form(
        key: _form,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            SrtCard(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text('${b.typeLabel} · ${b.periodLabel}', style: Ts.subtitle()),
                  const SizedBox(height: 6),
                  KvRow('Tagihan', rupiah(b.amount)),
                  KvRow('Terbayar', rupiah(b.paid)),
                  KvRow('Sisa (tagihan - terbayar)', rupiah(b.outstanding), bold: true),
                  KvRow('Batas bayar', '1 s/d ${rupiah(b.outstanding)}'),
                ],
              ),
            ),
            const SizedBox(height: 12),
            SrtCard(
              color: Tk.primarySoft,
              border: false,
              padding: const EdgeInsets.all(12),
              child: Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(Config.bankAccount, style: Ts.label(Tk.primaryStrong)),
                        Text(Config.bankHolder, style: Ts.caption(Tk.primaryStrong)),
                      ],
                    ),
                  ),
                  IconButton(
                    icon: const Icon(Icons.copy_outlined, size: 20, color: Tk.primaryStrong),
                    onPressed: () {
                      Clipboard.setData(ClipboardData(text: Config.bankAccount.replaceAll(RegExp(r'[^0-9]'), '')));
                      showSnack(context, 'Nomor rekening disalin');
                    },
                  ),
                ],
              ),
            ),
            const SizedBox(height: 14),
            SrtField(
              label: 'Nominal bayar (Rp)',
              controller: _amount,
              keyboardType: TextInputType.number,
              inputFormatters: [FilteringTextInputFormatter.digitsOnly],
              validator: (v) {
                final n = int.tryParse(v ?? '') ?? 0;
                final sisa = widget.bill.outstanding;
                if (n < 1) return 'Nominal tidak valid';
                if (n > sisa) return 'Maksimal ${rupiah(sisa)} (sisa tagihan)';
                return null;
              },
            ),
            const SizedBox(height: 14),
            DateField(label: 'Tanggal bayar', value: _paidAt, lastDate: DateTime.now(), onChanged: (d) => _paidAt = d),
            const SizedBox(height: 14),
            UploadBox(label: 'Bukti pembayaran', path: _proof, allowPdf: true, hint: 'Unggah foto / screenshot / PDF bukti transfer', onPicked: (p) => _proof = p),
            const SizedBox(height: 14),
                        const InfoBanner('Hitung: sisa = nominal tagihan - terbayar terverifikasi. Nominal bayar harus > 0 dan <= sisa. Pengurus memverifikasi dalam 1-24 jam.'),
          ],
        ),
      ),
    );
  }
}
