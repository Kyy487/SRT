import 'package:flutter/material.dart';

import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../core/widgets/ui_forms.dart';
import '../common/about_screen.dart';
import 'complaints_screens.dart';
import 'family_screen.dart';
import 'guests_screens.dart';
import 'letters_screens.dart';

class ProfileScreen extends StatelessWidget {
  const ProfileScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final state = AppScope.of(context);
    final u = state.user;
    if (u == null) return const SizedBox.shrink();
    return SrtScaffold(
      title: 'Profil',
      child: Column(
        children: [
          const SizedBox(height: 8),
          Avatar(initials(u.name), size: 72),
          const SizedBox(height: 10),
          Text(u.name, style: Ts.title()),
          const SizedBox(height: 2),
          Text(u.family?.addressBlock ?? u.email, style: Ts.caption()),
          const SizedBox(height: 8),
          StatusBadge(u.verificationLabel, BadgeKind.success),
          const SizedBox(height: 20),
          ListRowTile(icon: Icons.groups_outlined, title: 'Data keluarga', subtitle: u.family?.head, showChevron: true, onTap: () => push<void>(context, const FamilyScreen())),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.mail_outline, title: 'Surat saya', subtitle: 'Riwayat permohonan surat', showChevron: true, onTap: () => push<void>(context, const LettersScreen())),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.warning_amber_rounded, title: 'Pengaduan saya', subtitle: 'Laporan yang pernah dikirim', showChevron: true, onTap: () => push<void>(context, const ComplaintsScreen())),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.person_add_alt_outlined, title: 'Lapor tamu', subtitle: 'Riwayat laporan tamu', showChevron: true, onTap: () => push<void>(context, const GuestsScreen())),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.phone_outlined, title: 'Kontak', subtitle: '${u.email} · ${u.phone}'),
          const SizedBox(height: 10),
          ListRowTile(icon: Icons.info_outline, title: 'Tentang Aplikasi', subtitle: 'Versi, tim, dan URL API publik', showChevron: true, onTap: () => push<void>(context, const AboutScreen())),
          const SizedBox(height: 16),
          SrtButton(
            label: 'Keluar',
            secondary: true,
            onPressed: () async {
              if (await confirmDialog(context, 'Keluar', 'Keluar dari akun ini?', ok: 'Keluar')) {
                await state.logout();
              }
            },
          ),
          const SizedBox(height: 14),
          Text('SRT Digital v1.0.0', style: Ts.caption()),
        ],
      ),
    );
  }
}
