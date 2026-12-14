import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';

/// Ditampilkan untuk warga yang belum terverifikasi (belum / sedang / ditolak).
class VerificationScreen extends StatefulWidget {
  const VerificationScreen({super.key});

  @override
  State<VerificationScreen> createState() => _VerificationScreenState();
}

class _VerificationScreenState extends State<VerificationScreen> {
  final _form = GlobalKey<FormState>();
  final _nik = TextEditingController();
  String? _gender;
  DateTime? _birth;
  String? _relationship;
  String? _kk;
  String? _ktp;
  bool _busy = false;
  late Future<(VerificationInfo, Meta)> _future;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    final state = AppScope.read(context);
    _future = Future(() async {
      final info = await state.repo.verificationInfo();
      final meta = await state.meta;
      return (info, meta);
    });
  }

  @override
  void dispose() {
    _nik.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_form.currentState!.validate()) return;
    final state = AppScope.of(context);
    setState(() => _busy = true);
    final ok = await runAction(
      context,
      () => state.repo.submitVerification(
        fields: {
          'ktp_nik': _nik.text.trim(),
          'ktp_gender': _gender!,
          'ktp_birth_date': tglApi(_birth!),
          'ktp_relationship': _relationship!,
        },
        kkPath: _kk!,
        ktpPath: _ktp!,
      ),
      success: 'Berkas terkirim. Menunggu peninjauan pengurus.',
    );
    if (!mounted) return;
    setState(() => _busy = false);
    if (ok) {
      await state.refreshUser();
      if (mounted) setState(_load);
    }
  }

  @override
  Widget build(BuildContext context) {
    final state = AppScope.of(context);
    return SrtScaffold(
      title: 'Verifikasi Akun',
      onRefresh: () async {
        await state.refreshUser();
        if (mounted) setState(_load);
      },
      trailing: TextButton(
        onPressed: state.logout,
        child: Text('Keluar', style: Ts.label(Tk.primary)),
      ),
      child: FutureView<(VerificationInfo, Meta)>(
        future: _future,
        onRetry: () => setState(_load),
        builder: (context, data) {
          final info = data.$1;
          final meta = data.$2;
          if (info.status == 'pending') {
            return _Pending(info: info, onRefresh: () async {
              await state.refreshUser();
              if (mounted) setState(_load);
            });
          }
          return Form(
            key: _form,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (info.status == 'rejected')
                  Padding(
                    padding: const EdgeInsets.only(bottom: 16),
                    child: SrtCard(
                      color: Tk.dangerSoft,
                      border: false,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('Verifikasi ditolak', style: Ts.subtitle(Tk.danger)),
                          const SizedBox(height: 4),
                          Text(info.latest?.adminNotes ?? 'Silakan perbaiki data lalu kirim ulang.', style: Ts.body(Tk.danger)),
                        ],
                      ),
                    ),
                  ),
                const InfoBanner('Lengkapi data sesuai KTP agar pengurus RT dapat memverifikasi akunmu.', icon: Icons.shield_outlined),
                const SizedBox(height: 16),
                SrtField(
                  label: 'NIK (16 digit)',
                  controller: _nik,
                  keyboardType: TextInputType.number,
                  maxLength: 16,
                  inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                  validator: (v) => (v ?? '').length == 16 ? null : 'Harus 16 digit',
                ),
                const SizedBox(height: 12),
                PickerField(label: 'Jenis kelamin', options: meta.genders, value: _gender, onChanged: (v) => _gender = v),
                const SizedBox(height: 12),
                DateField(
                  label: 'Tanggal lahir',
                  value: _birth,
                  lastDate: DateTime.now().subtract(const Duration(days: 1)),
                  onChanged: (v) => _birth = v,
                ),
                const SizedBox(height: 12),
                PickerField(
                  label: 'Hubungan dalam keluarga',
                  options: meta.relationships,
                  value: _relationship,
                  onChanged: (v) => _relationship = v,
                ),
                const SizedBox(height: 12),
                UploadBox(label: 'Foto Kartu Keluarga (KK)', path: _kk, onPicked: (p) => _kk = p),
                const SizedBox(height: 12),
                UploadBox(label: 'Foto KTP', path: _ktp, onPicked: (p) => _ktp = p),
                const SizedBox(height: 8),
                Text('• Pastikan teks terbaca jelas, tanpa pantulan cahaya\n• Maksimal 5 MB per foto', style: Ts.caption()),
                const SizedBox(height: 20),
                SrtButton(label: 'Kirim Verifikasi', onPressed: _submit, loading: _busy),
              ],
            ),
          );
        },
      ),
    );
  }
}

class _Pending extends StatelessWidget {
  const _Pending({required this.info, required this.onRefresh});
  final VerificationInfo info;
  final Future<void> Function() onRefresh;

  @override
  Widget build(BuildContext context) => Column(
        children: [
          const SizedBox(height: 24),
          const Icon(Icons.hourglass_top_rounded, size: 56, color: Tk.warning),
          const SizedBox(height: 16),
          Text('Menunggu verifikasi', style: Ts.title()),
          const SizedBox(height: 8),
          Text(
            'Pengurus RT sedang memeriksa berkasmu${info.latest?.createdAt != null ? ' (dikirim ${ago(info.latest!.createdAt)})' : ''}. Kamu akan bisa memakai aplikasi setelah disetujui.',
            style: Ts.body(Tk.textMuted),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 24),
          SrtButton(label: 'Periksa status', onPressed: onRefresh, secondary: true),
        ],
      );
}
