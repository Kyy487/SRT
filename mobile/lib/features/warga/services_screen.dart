import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import 'complaints_screens.dart';
import 'family_screen.dart';
import 'guests_screens.dart';
import 'info_screens.dart';
import 'letters_screens.dart';

class ServicesScreen extends StatefulWidget {
  const ServicesScreen({super.key});

  @override
  State<ServicesScreen> createState() => _ServicesScreenState();
}

class _ServicesScreenState extends State<ServicesScreen> {
  String _q = '';

  @override
  Widget build(BuildContext context) {
    final items = <(IconData, String, String, Widget)>[
      (Icons.mail_outline, 'Ajukan Surat', 'Surat pengantar RT dengan QR', const LettersScreen()),
      (Icons.warning_amber_rounded, 'Pengaduan', 'Laporkan masalah lingkungan', const ComplaintsScreen()),
      (Icons.person_add_alt_outlined, 'Lapor Tamu', 'Jadwal kunjungan tamu', const GuestsScreen()),
      (Icons.groups_outlined, 'Data Keluarga', 'Kartu Keluarga digital', const FamilyScreen()),
      (Icons.event_outlined, 'Kalender Kegiatan', 'Agenda dan acara RT', const CalendarScreen()),
    ].where((e) => _q.isEmpty || e.$2.toLowerCase().contains(_q.toLowerCase())).toList();

    return SrtScaffold(
      title: 'Layanan',
      child: Column(
        children: [
          TextField(
            onChanged: (v) => setState(() => _q = v),
            style: Ts.body(),
            decoration: InputDecoration(
              hintText: 'Cari layanan...',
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
          for (final e in items) ...[
            ListRowTile(icon: e.$1, title: e.$2, subtitle: e.$3, showChevron: true, onTap: () => push<void>(context, e.$4)),
            const SizedBox(height: 10),
          ],
          if (items.isEmpty) const EmptyState('Layanan tidak ditemukan'),
          const SizedBox(height: 6),
          SrtCard(
            color: Tk.primarySoft,
            border: false,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Kontak darurat RT', style: Ts.subtitle(Tk.primaryStrong)),
                const SizedBox(height: 8),
                for (final c in Config.emergencyContacts)
                  Padding(
                    padding: const EdgeInsets.symmetric(vertical: 3),
                    child: Row(
                      children: [
                        const Icon(Icons.phone_outlined, size: 16, color: Tk.primaryStrong),
                        const SizedBox(width: 8),
                        Expanded(child: Text(c.$1, style: Ts.body(Tk.primaryStrong))),
                        Text(c.$2, style: Ts.label(Tk.primaryStrong)),
                      ],
                    ),
                  ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
