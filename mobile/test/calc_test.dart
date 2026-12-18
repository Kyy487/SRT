import 'package:flutter_test/flutter_test.dart';
import 'package:srt_mobile/core/calc.dart';

void main() {
  group('Calc', () {
    test('sisa tagihan dan validasi nominal', () {
      expect(Calc.sisaTagihan(50000, 20000), 30000);
      expect(Calc.sisaTagihan(50000, 70000), 0);
      expect(Calc.nominalBayarValid(1, 30000), isTrue);
      expect(Calc.nominalBayarValid(30000, 30000), isTrue);
      expect(Calc.nominalBayarValid(30001, 30000), isFalse);
      expect(Calc.nominalBayarValid(0, 30000), isFalse);
    });

    test('tunggakan dan collection rate', () {
      expect(Calc.totalTunggakan([10000, 0, 25000]), 35000);
      expect(Calc.collectionRate(50, 200), 25);
      expect(Calc.collectionRate(0, 0), 0);
    });

    test('usia dan countdown jatuh tempo', () {
      final today = DateTime(2026, 12, 18);
      expect(Calc.ageYears(DateTime(2000, 12, 18), today), 26);
      expect(Calc.ageYears(DateTime(2000, 12, 19), today), 25);
      expect(Calc.daysUntil(DateTime(2026, 12, 21), today), 3);
      expect(Calc.daysUntil(DateTime(2026, 12, 18), today), 0);
      expect(Calc.daysUntil(DateTime(2026, 12, 16), today), -2);
      expect(Calc.dueLabel(DateTime(2026, 12, 16), today: today), 'Lewat 2 hari');
    });

    test('durasi dan SLA', () {
      final start = DateTime(2026, 12, 18, 8, 0);
      final end = DateTime(2026, 12, 19, 10, 30);
      final d = Calc.durationBetween(start, end)!;
      expect(d.inHours, 26);
      expect(Calc.durationLabel(d), '1 hari 2 jam');
      expect(Calc.slaOnTime(start, DateTime(2026, 12, 20, 7, 0), 2), isTrue);
      expect(Calc.slaOnTime(start, DateTime(2026, 12, 20, 9, 0), 2), isFalse);
    });

    test('durasi tamu dan wajib lapor >24 jam', () {
      final visit = DateTime(2026, 12, 18, 8, 0);
      expect(Calc.guestDurationHours(visit, DateTime(2026, 12, 19, 8, 1)), closeTo(24.016, 0.01));
      expect(Calc.guestMustReport(visit, DateTime(2026, 12, 19, 8, 1), 24), isTrue);
      expect(Calc.guestMustReport(visit, DateTime(2026, 12, 19, 7, 59), 24), isFalse);
    });

    test('haversine jarak dan rasio', () {
      final km = Calc.haversineKm(-6.200000, 106.816666, -6.201000, 106.816666);
      expect(km, closeTo(0.111, 0.02));
      expect(Calc.distanceLabel(km), contains('m'));
      expect(Calc.ratioPercent(1, 4), 25);
      expect(Calc.perUnit(9, 2), 4.5);
    });
  });
}
