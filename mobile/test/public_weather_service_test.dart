import 'package:flutter_test/flutter_test.dart';
import 'package:srt_mobile/data/public_weather_service.dart';

void main() {
  test('parse BMKG forecast payload', () {
    final payload = {
      'lokasi': {'desa': 'Gunungmasigit'},
      'data': [
        {
          'cuaca': [
            [
              {
                'local_datetime': '2026-12-18 12:00:00',
                't': 24,
                'hu': 90,
                'weather_desc': 'Berawan'
              },
              {
                'local_datetime': '2026-12-18 15:00:00',
                't': 23,
                'hu': 95,
                'weather_desc': 'Hujan Ringan'
              }
            ]
          ]
        }
      ]
    };

    final result = PublicWeatherService.parse(
      apiName: 'BMKG Prakiraan Cuaca',
      apiUrl: 'https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.17.07.2008',
      source: 'https://data.bmkg.go.id/',
      data: payload,
      fetchedAt: DateTime(2026, 12, 18, 10, 0),
    );

    expect(result.location, 'Gunungmasigit');
    expect(result.apiUrl, contains('adm4=32.17.07.2008'));
    expect(result.items.length, 2);
    expect(result.items.first.weather, 'Berawan');
    expect(result.items.first.temperatureC, 24);
    expect(result.items.first.humidity, 90);
  });
}
