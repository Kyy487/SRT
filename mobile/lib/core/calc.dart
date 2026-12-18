import 'dart:math' as math;

class Calc {
  static int sisaTagihan(int amount, int paid) {
    final v = amount - paid;
    return v < 0 ? 0 : v;
  }

  static bool nominalBayarValid(int bayar, int sisa) => bayar > 0 && bayar <= sisa;

  static int totalTunggakan(Iterable<int> outstandingValues) {
    var total = 0;
    for (final v in outstandingValues) {
      total += v < 0 ? 0 : v;
    }
    return total;
  }

  static double collectionRate(int paid, int billed) {
    if (billed <= 0) return 0;
    return (paid / billed) * 100;
  }

  static int ageYears(DateTime birthDate, [DateTime? today]) {
    final now = today ?? DateTime.now();
    var age = now.year - birthDate.year;
    final hadBirthday = (now.month > birthDate.month) ||
        (now.month == birthDate.month && now.day >= birthDate.day);
    if (!hadBirthday) age -= 1;
    return age < 0 ? 0 : age;
  }

  static int daysUntil(DateTime dueDate, [DateTime? today]) {
    final now = _dateOnly(today ?? DateTime.now());
    final due = _dateOnly(dueDate);
    return due.difference(now).inDays;
  }

  static String dueLabel(DateTime? dueDate, {bool isPaid = false, DateTime? today}) {
    if (dueDate == null) return '-';
    if (isPaid) return 'Lunas';
    final days = daysUntil(dueDate, today);
    if (days == 0) return 'Jatuh tempo hari ini';
    if (days > 0) return 'H-$days';
    return 'Lewat ${days.abs()} hari';
  }

  static Duration? durationBetween(DateTime? start, DateTime? end) {
    if (start == null || end == null) return null;
    final d = end.difference(start);
    return d.isNegative ? Duration.zero : d;
  }

  static String durationLabel(Duration? duration) {
    if (duration == null) return '-';
    final minutes = duration.inMinutes;
    if (minutes < 60) return '$minutes menit';
    final hours = duration.inHours;
    final remMinutes = minutes % 60;
    if (hours < 24) {
      return remMinutes == 0 ? '$hours jam' : '$hours jam $remMinutes menit';
    }
    final days = duration.inDays;
    final remHours = hours % 24;
    return remHours == 0 ? '$days hari' : '$days hari $remHours jam';
  }

  static bool slaOnTime(DateTime? start, DateTime? end, int targetDays) {
    final d = durationBetween(start, end);
    if (d == null) return false;
    return d.inHours <= targetDays * 24;
  }

  static double guestDurationHours(DateTime? visitAt, DateTime? leaveAt, [DateTime? now]) {
    final end = leaveAt ?? now ?? DateTime.now();
    final d = durationBetween(visitAt, end);
    if (d == null) return 0;
    return d.inMinutes / 60.0;
  }

  static bool guestMustReport(DateTime? visitAt, DateTime? leaveAt, int thresholdHours, [DateTime? now]) {
    return guestDurationHours(visitAt, leaveAt, now) > thresholdHours;
  }

  static double haversineKm(double lat1, double lon1, double lat2, double lon2) {
    const r = 6371.0;
    final dLat = _rad(lat2 - lat1);
    final dLon = _rad(lon2 - lon1);
    final a = math.sin(dLat / 2) * math.sin(dLat / 2) +
        math.cos(_rad(lat1)) * math.cos(_rad(lat2)) * math.sin(dLon / 2) * math.sin(dLon / 2);
    final c = 2 * math.atan2(math.sqrt(a), math.sqrt(1 - a));
    return r * c;
  }

  static String distanceLabel(double km) {
    if (km < 1) return '${(km * 1000).round()} m';
    return '${km.toStringAsFixed(km < 10 ? 1 : 0)} km';
  }

  static double ratioPercent(int part, int total) {
    if (total <= 0) return 0;
    return (part / total) * 100;
  }

  static double perUnit(int total, int unit) {
    if (unit <= 0) return 0;
    return total / unit;
  }

  static DateTime _dateOnly(DateTime d) => DateTime(d.year, d.month, d.day);
  static double _rad(double deg) => deg * math.pi / 180.0;
}
