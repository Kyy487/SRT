import 'package:flutter/material.dart';

import '../../core/widgets/ui_chrome.dart';
import 'account_screens.dart';
import 'admin_dashboard_screen.dart';
import 'analytics_screen.dart';
import 'population_screen.dart';
import 'queue_screen.dart';

class PengurusShell extends StatelessWidget {
  const PengurusShell({super.key});

  @override
  Widget build(BuildContext context) => const TabShell(
        items: [
          NavDef(Icons.home_outlined, 'Dasbor'),
          NavDef(Icons.inbox_outlined, 'Antrean'),
          NavDef(Icons.groups_outlined, 'Warga'),
          NavDef(Icons.bar_chart_outlined, 'Laporan'),
          NavDef(Icons.person_outline, 'Akun'),
        ],
        pages: [
          AdminDashboardScreen(),
          QueueScreen(),
          PopulationScreen(),
          AnalyticsScreen(),
          AdminAccountScreen(),
        ],
      );
}
