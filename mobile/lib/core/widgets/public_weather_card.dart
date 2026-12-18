import 'package:flutter/material.dart';

import '../../core/config.dart';
import '../../core/format.dart';
import '../../core/state/app_state.dart';
import '../../core/theme/tokens.dart';
import '../../core/widgets/ui_basics.dart';
import '../../data/public_weather_service.dart';

class PublicWeatherCard extends StatefulWidget {
  const PublicWeatherCard({super.key, this.compact = false});
  final bool compact;

  @override
  State<PublicWeatherCard> createState() => _PublicWeatherCardState();
}

class _PublicWeatherCardState extends State<PublicWeatherCard> {
  late Future<PublicWeatherResult> _future;

  @override
  void initState() {
    super.initState();
    _future = _load();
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

  void _reload() => setState(() => _future = _load());

  @override
  Widget build(BuildContext context) {
    return FutureBuilder<PublicWeatherResult>(
      future: _future,
      builder: (context, snap) {
        final loading = snap.connectionState == ConnectionState.waiting;
        final err = snap.error;
        final data = snap.data;
        final first = data?.items.isNotEmpty == true ? data!.items.first : null;
        return SrtCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Expanded(child: Text('Cuaca RT (API Publik)', style: Ts.subtitle())),
                  IconButton(onPressed: _reload, icon: const Icon(Icons.refresh, size: 18), tooltip: 'Muat ulang'),
                ],
              ),
              Text(data?.apiName ?? Config.publicApiName, style: Ts.caption(Tk.primary)),
              const SizedBox(height: 8),
              if (loading) const Padding(padding: EdgeInsets.symmetric(vertical: 8), child: LinearProgressIndicator(minHeight: 3)),
              if (err != null) ...[
                Text('Gagal memuat data cuaca.', style: Ts.body(Tk.danger)),
                const SizedBox(height: 4),
                Text('Cek koneksi/API. URL: ${Config.publicApiUrl}', style: Ts.caption()),
              ],
              if (!loading && err == null && first != null) ...[
                Text(first.weather, style: Ts.title()),
                const SizedBox(height: 4),
                Text(
                  [
                    if (first.temperatureC != null) '${first.temperatureC!.toStringAsFixed(0)}°C',
                    if (first.humidity != null) 'RH ${first.humidity}%',
                    if (first.time != null) tglJam(first.time),
                  ].join(' • '),
                  style: Ts.body(Tk.textMuted),
                ),
                if (!widget.compact) ...[
                  const SizedBox(height: 8),
                  for (final f in data!.items.skip(1).take(2))
                    Padding(
                      padding: const EdgeInsets.only(bottom: 4),
                      child: Text('• ${f.time == null ? '-' : tglJam(f.time)} • ${f.weather}${f.temperatureC == null ? '' : ' • ${f.temperatureC!.toStringAsFixed(0)}°C'}', style: Ts.caption()),
                    ),
                ],
              ],
              if (!loading && err == null && first == null)
                Text('Data prakiraan belum tersedia.', style: Ts.body(Tk.textMuted)),
              const SizedBox(height: 8),
              Text('Sumber URL: ${data?.apiUrl ?? Config.publicApiUrl}', style: Ts.caption(Tk.primary)),
              if (data != null) Text('Update: ${tglJam(data.fetchedAt)}', style: Ts.caption()),
            ],
          ),
        );
      },
    );
  }
}
