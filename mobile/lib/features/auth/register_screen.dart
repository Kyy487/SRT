import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../core/state/app_state.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../../data/models.dart';

/// Pendaftaran akun warga. Setelah berhasil, pengguna diarahkan ke layar verifikasi.
class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final _form = GlobalKey<FormState>();
  final _noKk = TextEditingController();
  final _head = TextEditingController();
  final _address = TextEditingController();
  final _name = TextEditingController();
  final _email = TextEditingController();
  final _phone = TextEditingController(text: '628');
  final _pass = TextEditingController();
  final _pass2 = TextEditingController();
  String? _occupancy;
  bool _busy = false;
  late final Future<Meta> _meta;

  @override
  void initState() {
    super.initState();
    _meta = AppScope.read(context).meta;
  }

  @override
  void dispose() {
    for (final c in [_noKk, _head, _address, _name, _email, _phone, _pass, _pass2]) {
      c.dispose();
    }
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_form.currentState!.validate()) return;
    setState(() => _busy = true);
    final state = AppScope.of(context);
    final ok = await runAction(context, () => state.register({
          'no_kk': _noKk.text.trim(),
          if (_head.text.trim().isNotEmpty) 'head_of_family_name': _head.text.trim(),
          if (_address.text.trim().isNotEmpty) 'address_block': _address.text.trim(),
          if (_occupancy != null) 'occupancy_status': _occupancy!,
          'name': _name.text.trim(),
          'email': _email.text.trim(),
          'phone_whatsapp': _phone.text.trim(),
          'password': _pass.text,
          'password_confirmation': _pass2.text,
        }));
    if (!mounted) return;
    setState(() => _busy = false);
    // Berhasil: AppState berpindah fase, tutup layar daftar.
    if (ok) Navigator.of(context).popUntil((r) => r.isFirst);
  }

  @override
  Widget build(BuildContext context) {
    return SrtScaffold(
      title: 'Daftar Akun',
      child: FutureView<Meta>(
        future: _meta,
        builder: (context, meta) => Form(
          key: _form,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const InfoBanner('Data keluarga diisi sekali. Jika No. KK sudah terdaftar, kamu otomatis bergabung ke keluarga itu.'),
              const SizedBox(height: 16),
              SrtField(
                label: 'Nomor KK (16 digit)',
                controller: _noKk,
                keyboardType: TextInputType.number,
                maxLength: 16,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                validator: (v) => (v ?? '').length == 16 ? null : 'Harus 16 digit',
              ),
              const SizedBox(height: 12),
              SrtField(label: 'Nama kepala keluarga (jika KK baru)', controller: _head),
              const SizedBox(height: 12),
              SrtField(label: 'Alamat / blok (jika KK baru)', controller: _address, hint: 'Jl. Mawar No. 12'),
              const SizedBox(height: 12),
              PickerField(
                label: 'Status hunian (jika KK baru)',
                options: meta.occupancyStatuses,
                value: _occupancy,
                isRequired: false,
                onChanged: (v) => setState(() => _occupancy = v),
              ),
              const SizedBox(height: 20),
              SrtField(label: 'Nama lengkap', controller: _name, validator: requiredValidator),
              const SizedBox(height: 12),
              SrtField(
                label: 'Email',
                controller: _email,
                keyboardType: TextInputType.emailAddress,
                validator: (v) => (v ?? '').contains('@') ? null : 'Email tidak valid',
              ),
              const SizedBox(height: 12),
              SrtField(
                label: 'No. WhatsApp (awali 628)',
                controller: _phone,
                keyboardType: TextInputType.phone,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                validator: (v) => RegExp(r'^628[0-9]{8,13}$').hasMatch(v ?? '') ? null : 'Format 628xxxxxxxxxx',
              ),
              const SizedBox(height: 12),
              SrtField(
                label: 'Kata sandi',
                controller: _pass,
                obscure: true,
                validator: (v) => (v ?? '').length >= 8 ? null : 'Minimal 8 karakter',
              ),
              const SizedBox(height: 12),
              SrtField(
                label: 'Ulangi kata sandi',
                controller: _pass2,
                obscure: true,
                validator: (v) => v == _pass.text ? null : 'Tidak sama',
              ),
              const SizedBox(height: 24),
              SrtButton(label: 'Daftar', onPressed: _submit, loading: _busy),
            ],
          ),
        ),
      ),
    );
  }
}
