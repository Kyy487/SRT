import 'package:flutter/material.dart';

import 'core/state/app_state.dart';
import 'core/theme/app_theme.dart';
import 'core/theme/tokens.dart';
import 'features/auth/login_screen.dart';
import 'features/auth/verification_screen.dart';
import 'features/pengurus/pengurus_shell.dart';
import 'features/warga/warga_shell.dart';

class SrtApp extends StatelessWidget {
  const SrtApp({super.key, required this.state});
  final AppState state;

  @override
  Widget build(BuildContext context) {
    return AppScope(
      state: state,
      child: MaterialApp(
        navigatorKey: state.navKey,
        title: 'SRT Digital',
        debugShowCheckedModeBanner: false,
        theme: buildTheme(),
        home: const _RootGate(),
      ),
    );
  }
}

/// Memilih layar akar berdasarkan status login & peran.
class _RootGate extends StatelessWidget {
  const _RootGate();

  @override
  Widget build(BuildContext context) {
    final state = AppScope.of(context);
    switch (state.phase) {
      case AuthPhase.booting:
        return const Scaffold(
          body: Center(child: CircularProgressIndicator(color: Tk.primary)),
        );
      case AuthPhase.loggedOut:
        return const LoginScreen();
      case AuthPhase.needsVerification:
        return const VerificationScreen();
      case AuthPhase.warga:
        return const WargaShell();
      case AuthPhase.pengurus:
        return const PengurusShell();
    }
  }
}
