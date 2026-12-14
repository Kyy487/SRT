import 'package:flutter/material.dart';

import '../../core/widgets/ui_chrome.dart';
import 'dues_screens.dart';
import 'home_screen.dart';
import 'info_screens.dart';
import 'profile_screen.dart';
import 'services_screen.dart';

class WargaShell extends StatelessWidget {
  const WargaShell({super.key});

  @override
  Widget build(BuildContext context) => const TabShell(
        items: [
          NavDef(Icons.home_outlined, 'Beranda'),
          NavDef(Icons.grid_view_outlined, 'Layanan'),
          NavDef(Icons.account_balance_wallet_outlined, 'Iuran'),
          NavDef(Icons.notifications_none, 'Info'),
          NavDef(Icons.person_outline, 'Profil'),
        ],
        pages: [
          HomeScreen(),
          ServicesScreen(),
          DuesScreen(),
          InfoScreen(),
          ProfileScreen(),
        ],
      );
}
