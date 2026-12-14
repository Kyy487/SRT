import 'package:flutter_test/flutter_test.dart';
import 'package:srt_mobile/core/format.dart';

void main() {
  test('rupiah memakai pemisah titik', () {
    expect(rupiah(0), 'Rp 0');
    expect(rupiah(15000), 'Rp 15.000');
    expect(rupiah(1250000), 'Rp 1.250.000');
  });

  test('rupiahShort meringkas ribu dan juta', () {
    expect(rupiahShort(25000), 'Rp 25rb');
    expect(rupiahShort(1200000), 'Rp 1,2jt');
    expect(rupiahShort(3000000), 'Rp 3jt');
  });

  test('format tanggal untuk API', () {
    expect(tglApi(DateTime(2026, 12, 5)), '2026-12-05');
    expect(tglJamApi(DateTime(2026, 12, 5, 9, 7)), '2026-12-05 09:07');
  });

  test('initials', () {
    expect(initials('Budi Santoso'), 'BS');
    expect(initials('Rina'), 'R');
  });
}
