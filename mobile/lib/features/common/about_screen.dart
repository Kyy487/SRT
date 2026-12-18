import 'package:flutter/material.dart';
import 'package:flutter/services.dart';

import '../../core/config.dart';
import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../core/widgets/ui_chrome.dart';
import '../../data/public_weather_service.dart';

class AboutScreen extends StatefulWidget {
  const AboutScreen({super.key});

  @override
  State<AboutScreen> createState() => _AboutScreenState();
}

class _AboutScreenState extends State<AboutScreen> {
  late Future<PublicWeatherResult> _weather;

  @override
  void initState() {
    super.initState();
    _weather = _load();
  }

  Future<PublicWeatherResult> _load() async {
    String name = Config.publicApiName;
    String url = Config.publicApiUrl;
    String source = Config.publicApiSource;
    try {
      final meta = await AppScope.read(context).meta;
      if (meta.publicApiName.isNotEmpty) name = meta.publicApiName;
      if (meta.publicApiUrl.isNotEmpty) url = meta.publicApiUrl;
      if (meta.publicApiSource.isNotEmpty) source = meta.publicApiSource;
    } catch (_) {}
    return PublicWeatherService().fetch(apiName: name, apiUrl: url, source: source);
  }

  void _reload() => setState(() => _weather = _load());

  @override
  Widget build(BuildContext context) {
    final appState = AppScope.of(context);
    final baseUrl = Config.baseUrl;
    return SrtScaffold(
      title: 'Tentang Aplikasi',
      onRefresh: () async {
        _reload();
        try {
          await _weather;
        } catch (_) {}
      },
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const SrtCard(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('SRT Digital', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700)),
                SizedBox(height: 4),
                Text('Aplikasi layanan RT/RW: surat, pengaduan, iuran, tamu, dan informasi warga.'),
                SizedBox(height: 8),
                Text('Versi: 1.0.0'),
              ],
            ),
          ),
          const SizedBox(height: 12),
          SrtCard(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Tim Pengembang', style: Ts.subtitle()),
                const SizedBox(height: 8),
                for (final m in Config.teamMembers)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 8),
                    child: Row(
                      children: [
                        const Icon(Icons.person_outline, size: 18, color: Tk.primary),
                        const SizedBox(width: 8),
                        Expanded(child: Text('${m.$1} • ${m.$2}\n${m.$3}', style: Ts.body())),
                      ],
                    ),
                  ),
                Text('Kontak: menyusul', style: Ts.caption()),
              ],
            ),
          ),
          const SizedBox(height: 12),
          FutureBuilder<PublicWeatherResult>(
            future: _weather,
            builder: (context, snap) {
              final loading = snap.connectionState == ConnectionState.waiting;
              final err = snap.error;
              final data = snap.data;
              final url = data?.apiUrl ?? Config.publicApiUrl;
              return SrtCard(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      children: [
                        Expanded(child: Text('API Publik (Evaluasi 3)', style: Ts.subtitle())),
                        if (loading) const SizedBox(width: 18, height: 18, child: CircularProgressIndicator(strokeWidth: 2)),
                      ],
                    ),
                    const SizedBox(height: 8),
                    KvRow('Nama API', data?.apiName ?? Config.publicApiName),
                    const KvRow('Fungsi', 'Prakiraan cuaca wilayah untuk informasi warga/RT'),
                    const SizedBox(height: 6),
                    Text('URL endpoint:', style: Ts.label()),
                    const SizedBox(height: 4),
                    SelectableText(url, style: Ts.caption(Tk.primary)),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        TextButton.icon(
                          onPressed: () async {
                            await Clipboard.setData(ClipboardData(text: url));
                            if (context.mounted) ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('URL API disalin')));
                          },
                          icon: const Icon(Icons.copy_outlined, size: 16),
                          label: const Text('Salin URL'),
                        ),
                        TextButton.icon(onPressed: _reload, icon: const Icon(Icons.refresh, size: 16), label: const Text('Muat ulang')),
                      ],
                    ),
                    KvRow('Sumber', data?.source ?? Config.publicApiSource),
                    KvRow('Status', err != null ? 'Gagal memuat' : (loading ? 'Memuat...' : 'Berhasil')),
                    KvRow('Update terakhir', data == null ? '-' : tglJam(data.fetchedAt)),
                    if (err != null) ...[
                      const SizedBox(height: 8),
                      Text('Pesan: ${err.toString().replaceAll('Exception: ', '')}', style: Ts.caption(Tk.danger)),
                    ],
                    if (data != null) ...[
                      const SizedBox(height: 8),
                      Text('Prakiraan terdekat (${data.location})', style: Ts.label()),
                      const SizedBox(height: 6),
                      for (final f in data.items.take(3))
                        Padding(
                          padding: const EdgeInsets.only(bottom: 6),
                          child: Text(
                            '• ${f.time == null ? '-' : tglJam(f.time)} • ${f.weather}${f.temperatureC == null ? '' : ' • ${f.temperatureC!.toStringAsFixed(0)}°C'}${f.humidity == null ? '' : ' • RH ${f.humidity}%'}',
                            style: Ts.caption(Tk.text),
                          ),
                        ),
                      if (data.items.isEmpty) Text('Data prakiraan tidak ditemukan pada respons API.', style: Ts.caption()),
                    ],
                  ],
                ),
              );
            },
          ),
          const SizedBox(height: 12),
          SrtCard(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text('Info Teknis', style: Ts.subtitle()),
                const SizedBox(height: 8),
                KvRow('Mode data', Config.useMock ? 'Mock (demo lokal)' : 'API server'),
                KvRow('Base URL API', baseUrl),
                KvRow('Akun login', appState.user?.email ?? '-'),
                KvRow('Peran', appState.user?.role ?? '-'),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
