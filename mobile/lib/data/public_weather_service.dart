import 'package:dio/dio.dart';

class PublicWeatherForecast {
  final DateTime? time;
  final String weather;
  final double? temperatureC;
  final int? humidity;
  const PublicWeatherForecast({required this.time, required this.weather, this.temperatureC, this.humidity});
}

class PublicWeatherResult {
  final String apiName;
  final String apiUrl;
  final String source;
  final String location;
  final DateTime fetchedAt;
  final List<PublicWeatherForecast> items;
  const PublicWeatherResult({
    required this.apiName,
    required this.apiUrl,
    required this.source,
    required this.location,
    required this.fetchedAt,
    required this.items,
  });
}

class PublicWeatherService {
  PublicWeatherService({Dio? dio}) : _dio = dio ?? Dio(BaseOptions(connectTimeout: const Duration(seconds: 10), receiveTimeout: const Duration(seconds: 10)));
  final Dio _dio;

  static final Map<String, _CacheEntry> _cache = {};

  Future<PublicWeatherResult> fetch({required String apiName, required String apiUrl, required String source}) async {
    final now = DateTime.now();
    final cached = _cache[apiUrl];
    if (cached != null && now.difference(cached.at) < const Duration(minutes: 10)) return cached.value;

    final res = await _dio.getUri(Uri.parse(apiUrl), options: Options(headers: {'Accept': 'application/json'}));
    final data = res.data;
    final result = parse(apiName: apiName, apiUrl: apiUrl, source: source, data: data, fetchedAt: now);
    _cache[apiUrl] = _CacheEntry(now, result);
    return result;
  }

  static PublicWeatherResult parse({
    required String apiName,
    required String apiUrl,
    required String source,
    required dynamic data,
    DateTime? fetchedAt,
  }) {
    final at = fetchedAt ?? DateTime.now();
    final root = _asMap(data);
    final location = _locationName(root);
    final items = <PublicWeatherForecast>[];

    void collect(dynamic node) {
      if (node is List) {
        for (final item in node) {
          final m = _asMap(item);
          if (m.isEmpty) {
            collect(item);
            continue;
          }
          final hasWeather = m.containsKey('weather') || m.containsKey('weather_desc') || m.containsKey('weatherDesc');
          final hasTime = m.containsKey('local_datetime') || m.containsKey('datetime') || m.containsKey('utc_datetime') || m.containsKey('jamCuaca');
          if (hasWeather && hasTime) {
            final weather = _weatherText(m['weather'] ?? m['weather_desc'] ?? m['weatherDesc']);
            final time = _parseTime(m['local_datetime'] ?? m['datetime'] ?? m['utc_datetime'] ?? m['jamCuaca']);
            final t = _num(m['t'] ?? m['tempC'] ?? m['temperature']);
            final hu = _int(m['hu'] ?? m['humidity']);
            if (weather.isNotEmpty || t != null || hu != null) {
              items.add(PublicWeatherForecast(time: time, weather: weather.isEmpty ? '-' : weather, temperatureC: t?.toDouble(), humidity: hu));
            }
          }
          for (final v in m.values) {
            if (v is Map || v is List) collect(v);
          }
        }
      } else if (node is Map) {
        for (final v in node.values) {
          if (v is Map || v is List) collect(v);
        }
      }
    }

    collect(data);

    // dedupe by time+weather
    final seen = <String>{};
    final unique = <PublicWeatherForecast>[];
    for (final f in items) {
      final key = '${f.time?.toIso8601String() ?? ''}|${f.weather}|${f.temperatureC ?? ''}';
      if (seen.add(key)) unique.add(f);
    }
    unique.sort((a, b) => (a.time ?? at).compareTo(b.time ?? at));

    return PublicWeatherResult(
      apiName: apiName,
      apiUrl: apiUrl,
      source: source,
      location: location,
      fetchedAt: at,
      items: unique.take(12).toList(),
    );
  }

  static String _locationName(Map<String, dynamic> root) {
    final lokasi = _asMap(root['lokasi']);
    for (final key in ['desa', 'adm4', 'kecamatan', 'kotkab', 'provinsi']) {
      final v = lokasi[key];
      if (v != null && v.toString().trim().isNotEmpty) return v.toString();
    }
    final data = _asMap(root['data']);
    final dataLokasi = _asMap(data['lokasi']);
    for (final key in ['desa', 'adm4', 'kecamatan', 'kotkab', 'provinsi']) {
      final v = dataLokasi[key];
      if (v != null && v.toString().trim().isNotEmpty) return v.toString();
    }
    return 'Wilayah RT';
  }

  static Map<String, dynamic> _asMap(dynamic v) => v is Map ? Map<String, dynamic>.from(v) : <String, dynamic>{};

  static num? _num(dynamic v) {
    if (v is num) return v;
    if (v == null) return null;
    return num.tryParse(v.toString());
  }

  static int? _int(dynamic v) => _num(v)?.round();

  static DateTime? _parseTime(dynamic v) {
    if (v == null) return null;
    final s = v.toString().trim();
    if (s.isEmpty) return null;
    final direct = DateTime.tryParse(s);
    if (direct != null) return direct.toLocal();
    // BMKG format often: 2026-12-18 12:00:00
    final normalized = s.contains(' ') ? s.replaceFirst(' ', 'T') : s;
    return DateTime.tryParse(normalized)?.toLocal();
  }

  static String _weatherText(dynamic v) {
    if (v == null) return '';
    if (v is String || v is num) return v.toString();
    if (v is List && v.isNotEmpty) return _weatherText(v.first);
    if (v is Map) {
      for (final key in ['desc', 'name', 'description', 'id']) {
        final val = v[key];
        if (val != null && val.toString().trim().isNotEmpty) return val.toString();
      }
    }
    return v.toString();
  }
}

class _CacheEntry {
  final DateTime at;
  final PublicWeatherResult value;
  _CacheEntry(this.at, this.value);
}
