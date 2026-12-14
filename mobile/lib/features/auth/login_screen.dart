import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import 'register_screen.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _form = GlobalKey<FormState>();
  final _email = TextEditingController();
  final _password = TextEditingController();
  bool _busy = false;
  bool _hide = true;

  @override
  void dispose() {
    _email.dispose();
    _password.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_form.currentState!.validate()) return;
    setState(() => _busy = true);
    final state = AppScope.of(context);
    await runAction(context, () => state.login(_email.text.trim(), _password.text));
    if (mounted) setState(() => _busy = false);
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Tk.surface,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.fromLTRB(24, 40, 24, 24),
          child: Form(
            key: _form,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Container(
                  width: 64,
                  height: 64,
                  alignment: Alignment.center,
                  decoration: BoxDecoration(color: Tk.primary, borderRadius: BorderRadius.circular(16)),
                  child: Text('SRT', style: Ts.title(Tk.onPrimary)),
                ),
                const SizedBox(height: 14),
                Text('SRT Digital', style: Ts.display()),
                const SizedBox(height: 14),
                Text('Administrasi RT/RW: keluarga, surat, pengaduan, dan iuran dalam satu aplikasi.',
                    style: Ts.body(Tk.textMuted)),
                const SizedBox(height: 14),
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(color: Tk.primarySoft, borderRadius: BorderRadius.circular(16)),
                  child: Column(
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: const [
                          _Tile(Icons.home_outlined),
                          SizedBox(width: 8),
                          _Tile(Icons.mail_outline),
                          SizedBox(width: 8),
                          _Tile(Icons.account_balance_wallet_outlined),
                          SizedBox(width: 8),
                          _Tile(Icons.groups_outlined),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text('Surat · Iuran · Pengaduan · Keluarga', style: Ts.label(Tk.primaryStrong)),
                    ],
                  ),
                ),
                const SizedBox(height: 24),
                SrtField(
                  label: 'Email',
                  hint: 'nama@email.com',
                  controller: _email,
                  keyboardType: TextInputType.emailAddress,
                  textInputAction: TextInputAction.next,
                  validator: (v) => requiredValidator(v, 'Email wajib diisi'),
                ),
                const SizedBox(height: 14),
                SrtField(
                  label: 'Kata sandi',
                  hint: '••••••••',
                  controller: _password,
                  obscure: _hide,
                  textInputAction: TextInputAction.done,
                  onSubmitted: (_) => _submit(),
                  validator: (v) => requiredValidator(v, 'Kata sandi wajib diisi'),
                  suffix: IconButton(
                    icon: Icon(_hide ? Icons.visibility_outlined : Icons.visibility_off_outlined, size: 18, color: Tk.textMuted),
                    onPressed: () => setState(() => _hide = !_hide),
                  ),
                ),
                const SizedBox(height: 20),
                SrtButton(label: 'Masuk', onPressed: _submit, loading: _busy),
                const SizedBox(height: 14),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Text('Belum punya akun? ', style: Ts.body(Tk.textMuted)),
                    GestureDetector(
                      onTap: () => push<void>(context, const RegisterScreen()),
                      child: Text('Daftar', style: Ts.label(Tk.primary)),
                    ),
                  ],
                ),
                if (Config.useMock) ...[
                  const SizedBox(height: 24),
                  const InfoBanner(
                    'Mode demo (data tiruan). Coba: warga@srt.test, pengurus@srt.test, atau baru@srt.test. Kata sandi bebas.',
                  ),
                ],
                const SizedBox(height: 24),
                Center(child: Text('SRT Digital v1.0.0', style: Ts.caption())),
              ],
            ),
          ),
        ),
      ),
    );
  }
}

class _Tile extends StatelessWidget {
  const _Tile(this.icon);
  final IconData icon;

  @override
  Widget build(BuildContext context) => Container(
        width: 48,
        height: 48,
        decoration: BoxDecoration(color: Tk.card, borderRadius: BorderRadius.circular(14)),
        child: Icon(icon, size: 24, color: Tk.primary),
      );
}
