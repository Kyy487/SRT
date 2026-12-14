String rupiah(int v) {
  final s = v.abs().toString();
  final b = StringBuffer();
  for (var i = 0; i < s.length; i++) {
    if (i > 0 && (s.length - i) % 3 == 0) b.write('.');
    b.write(s[i]);
  }
  return '${v < 0 ? '-' : ''}Rp $b';
}

/// 1.200.000 -> "Rp 1,2jt", 25.000 -> "Rp 25rb"
String rupiahShort(int v) {
  if (v >= 1000000) {
    final x = (v / 1000000).toStringAsFixed(1).replaceAll('.', ',');
    return 'Rp ${x.endsWith(',0') ? x.substring(0, x.length - 2) : x}jt';
  }
  if (v >= 1000) return 'Rp ${(v / 1000).round()}rb';
  return 'Rp $v';
}

const _bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

String two(int n) => n.toString().padLeft(2, '0');

String tgl(DateTime? d) => d == null ? '-' : '${d.day} ${_bulan[d.month - 1]} ${d.year}';

String tglJam(DateTime? d) =>
    d == null ? '-' : '${d.day} ${_bulan[d.month - 1]} ${d.year} · ${two(d.hour)}.${two(d.minute)}';

/// Format yang diterima Laravel: yyyy-MM-dd
String tglApi(DateTime d) => '${d.year}-${two(d.month)}-${two(d.day)}';

/// Format yang diterima Laravel untuk datetime: yyyy-MM-dd HH:mm
String tglJamApi(DateTime d) => '${tglApi(d)} ${two(d.hour)}:${two(d.minute)}';

DateTime? parseDt(dynamic v) {
  if (v == null) return null;
  return DateTime.tryParse(v.toString())?.toLocal();
}

String ago(DateTime? d) {
  if (d == null) return '';
  final diff = DateTime.now().difference(d);
  if (diff.inMinutes < 1) return 'baru saja';
  if (diff.inMinutes < 60) return '${diff.inMinutes} mnt lalu';
  if (diff.inHours < 24) return '${diff.inHours} jam lalu';
  if (diff.inDays == 1) return 'kemarin';
  if (diff.inDays < 7) return '${diff.inDays} hari lalu';
  return tgl(d);
}

String initials(String name) {
  final parts = name.trim().split(RegExp(r'\s+')).where((e) => e.isNotEmpty).toList();
  if (parts.isEmpty) return '?';
  if (parts.length == 1) return parts.first.substring(0, 1).toUpperCase();
  return (parts.first.substring(0, 1) + parts.last.substring(0, 1)).toUpperCase();
}
