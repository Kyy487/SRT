import 'dart:io';
import 'dart:math' as math;

import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:image_picker/image_picker.dart';

import '../../data/models.dart';
import '../api/api_client.dart';
import '../format.dart';
import '../theme/tokens.dart';

// ---------------------------------------------------------------- umum
String errorText(Object e) {
  if (e is ApiException) return e.message;
  return 'Terjadi kesalahan. Coba lagi.';
}

void showSnack(BuildContext context, String message, {bool error = false}) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(SnackBar(
      content: Text(message),
      backgroundColor: error ? Tk.danger : Tk.text,
    ));
}

Future<bool> confirmDialog(BuildContext context, String title, String message, {String ok = 'Ya'}) async {
  final r = await showDialog<bool>(
    context: context,
    builder: (c) => AlertDialog(
      backgroundColor: Tk.card,
      title: Text(title, style: Ts.title()),
      content: Text(message, style: Ts.body()),
      actions: [
        TextButton(onPressed: () => Navigator.pop(c, false), child: Text('Batal', style: Ts.label(Tk.textMuted))),
        TextButton(onPressed: () => Navigator.pop(c, true), child: Text(ok, style: Ts.label(Tk.primary))),
      ],
    ),
  );
  return r ?? false;
}

/// Dialog isian alasan (wajib). Mengembalikan null bila dibatalkan.
Future<String?> askReason(BuildContext context, String title, String hint) {
  final c = TextEditingController();
  return showDialog<String>(
    context: context,
    builder: (ctx) => StatefulBuilder(
      builder: (ctx, setState) => AlertDialog(
        backgroundColor: Tk.card,
        title: Text(title, style: Ts.title()),
        content: TextField(
          controller: c,
          maxLines: 3,
          style: Ts.body(),
          onChanged: (_) => setState(() {}),
          decoration: InputDecoration(hintText: hint, hintStyle: Ts.body(Tk.textMuted)),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx), child: Text('Batal', style: Ts.label(Tk.textMuted))),
          TextButton(
            onPressed: c.text.trim().isEmpty ? null : () => Navigator.pop(ctx, c.text.trim()),
            child: Text('Kirim', style: Ts.label(c.text.trim().isEmpty ? Tk.textMuted : Tk.primary)),
          ),
        ],
      ),
    ),
  );
}

// ---------------------------------------------------------------- input
InputDecoration _decoration({String? hint, Widget? suffix, String? errorText}) {
  OutlineInputBorder b(Color c) => OutlineInputBorder(
        borderRadius: BorderRadius.circular(Tk.r8),
        borderSide: BorderSide(color: c),
      );
  return InputDecoration(
    hintText: hint,
    hintStyle: Ts.body(Tk.textMuted),
    errorText: errorText,
    errorStyle: Ts.caption(Tk.danger),
    suffixIcon: suffix,
    filled: true,
    fillColor: Tk.card,
    isDense: true,
    contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 13),
    enabledBorder: b(Tk.border),
    focusedBorder: b(Tk.primary),
    errorBorder: b(Tk.danger),
    focusedErrorBorder: b(Tk.danger),
    disabledBorder: b(Tk.border),
  );
}

class FieldLabel extends StatelessWidget {
  const FieldLabel(this.text, {super.key});
  final String text;
  @override
  Widget build(BuildContext context) =>
      Padding(padding: const EdgeInsets.only(bottom: 6), child: Text(text, style: Ts.label()));
}

class SrtField extends StatelessWidget {
  const SrtField({
    super.key,
    required this.label,
    this.controller,
    this.hint,
    this.keyboardType,
    this.maxLines = 1,
    this.obscure = false,
    this.validator,
    this.maxLength,
    this.inputFormatters,
    this.textInputAction,
    this.onChanged,
    this.onSubmitted,
    this.suffix,
  });

  final String label;
  final TextEditingController? controller;
  final String? hint;
  final TextInputType? keyboardType;
  final int maxLines;
  final bool obscure;
  final String? Function(String?)? validator;
  final int? maxLength;
  final List<TextInputFormatter>? inputFormatters;
  final TextInputAction? textInputAction;
  final ValueChanged<String>? onChanged;
  final ValueChanged<String>? onSubmitted;
  final Widget? suffix;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        FieldLabel(label),
        TextFormField(
          controller: controller,
          keyboardType: keyboardType,
          maxLines: obscure ? 1 : maxLines,
          obscureText: obscure,
          validator: validator,
          maxLength: maxLength,
          inputFormatters: inputFormatters,
          textInputAction: textInputAction,
          onChanged: onChanged,
          onFieldSubmitted: onSubmitted,
          style: Ts.body(),
          decoration: _decoration(hint: hint, suffix: suffix).copyWith(counterText: ''),
        ),
      ],
    );
  }
}

String? requiredValidator(String? v, [String msg = 'Wajib diisi']) =>
    (v == null || v.trim().isEmpty) ? msg : null;

/// Kolom isian bergaya tombol (untuk picker). Dipakai PickerField/DateField.
class _TapField extends StatelessWidget {
  const _TapField({required this.label, required this.text, required this.placeholder, required this.icon, required this.onTap, this.error});
  final String label;
  final String? text;
  final String placeholder;
  final IconData icon;
  final VoidCallback onTap;
  final String? error;

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        FieldLabel(label),
        InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(Tk.r8),
          child: Container(
            height: 48,
            padding: const EdgeInsets.symmetric(horizontal: 12),
            decoration: BoxDecoration(
              color: Tk.card,
              borderRadius: BorderRadius.circular(Tk.r8),
              border: Border.all(color: error == null ? Tk.border : Tk.danger),
            ),
            child: Row(
              children: [
                Expanded(
                  child: Text(
                    text ?? placeholder,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: Ts.body(text == null ? Tk.textMuted : Tk.text),
                  ),
                ),
                Icon(icon, size: 18, color: Tk.textMuted),
              ],
            ),
          ),
        ),
        if (error != null) Padding(padding: const EdgeInsets.only(top: 4), child: Text(error!, style: Ts.caption(Tk.danger))),
      ],
    );
  }
}

/// Pilihan dari daftar (bottom sheet). Nilai = Option.value.
class PickerField extends FormField<String> {
  PickerField({
    super.key,
    required String label,
    required List<Option> options,
    required String? value,
    required ValueChanged<String> onChanged,
    String hint = 'Pilih',
    bool isRequired = true,
  }) : super(
          initialValue: value,
          validator: (v) => isRequired && (v == null || v.isEmpty) ? 'Wajib dipilih' : null,
          builder: (state) {
            String? selected;
            for (final o in options) {
              if (o.value == state.value) {
                selected = o.label;
                break;
              }
            }
            return _TapField(
              label: label,
              text: selected,
              placeholder: hint,
              icon: Icons.keyboard_arrow_down,
              error: state.errorText,
              onTap: () async {
                final picked = await showModalBottomSheet<String>(
                  context: state.context,
                  backgroundColor: Tk.card,
                  showDragHandle: true,
                  builder: (c) => SafeArea(
                    child: ListView(
                      shrinkWrap: true,
                      children: [
                        for (final o in options)
                          ListTile(
                            title: Text(o.label, style: Ts.body()),
                            trailing: o.value == state.value ? const Icon(Icons.check, color: Tk.primary) : null,
                            onTap: () => Navigator.pop(c, o.value),
                          ),
                      ],
                    ),
                  ),
                );
                if (picked != null) {
                  state.didChange(picked);
                  onChanged(picked);
                }
              },
            );
          },
        );
}

/// Tanggal (dan jam opsional).
class DateField extends FormField<DateTime> {
  DateField({
    super.key,
    required String label,
    required DateTime? value,
    required ValueChanged<DateTime> onChanged,
    DateTime? firstDate,
    DateTime? lastDate,
    bool withTime = false,
    bool isRequired = true,
    String hint = 'Pilih tanggal',
  }) : super(
          initialValue: value,
          validator: (v) => isRequired && v == null ? 'Wajib diisi' : null,
          builder: (state) {
            return _TapField(
              label: label,
              text: state.value == null ? null : (withTime ? tglJam(state.value) : tgl(state.value)),
              placeholder: hint,
              icon: Icons.calendar_today_outlined,
              error: state.errorText,
              onTap: () async {
                final ctx = state.context;
                final now = DateTime.now();
                final d = await showDatePicker(
                  context: ctx,
                  initialDate: state.value ?? now,
                  firstDate: firstDate ?? DateTime(now.year - 100),
                  lastDate: lastDate ?? DateTime(now.year + 5),
                );
                if (d == null) return;
                var result = d;
                if (withTime && ctx.mounted) {
                  final t = await showTimePicker(
                    context: ctx,
                    initialTime: TimeOfDay.fromDateTime(state.value ?? now),
                  );
                  if (t != null) result = DateTime(d.year, d.month, d.day, t.hour, t.minute);
                }
                state.didChange(result);
                onChanged(result);
              },
            );
          },
        );
}

// ---------------------------------------------------------------- unggah foto
class _DashedPainter extends CustomPainter {
  _DashedPainter(this.color, this.radius);
  final Color color;
  final double radius;

  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = color
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.2;
    final path = Path()..addRRect(RRect.fromRectAndRadius(Offset.zero & size, Radius.circular(radius)));
    for (final m in path.computeMetrics()) {
      var d = 0.0;
      while (d < m.length) {
        canvas.drawPath(m.extractPath(d, math.min(d + 6, m.length)), paint);
        d += 10;
      }
    }
  }

  @override
  bool shouldRepaint(covariant _DashedPainter old) => old.color != color || old.radius != radius;
}

/// Pilih foto/dokumen dari kamera, galeri, atau berkas PDF. Nilai = path lokal.
class UploadBox extends FormField<String> {
  UploadBox({
    super.key,
    required String label,
    required String? path,
    required ValueChanged<String> onPicked,
    String hint = 'Ketuk untuk ambil foto atau pilih berkas',
    bool isRequired = true,
    bool allowPdf = false,
    double height = 84,
  }) : super(
          initialValue: path,
          validator: (v) => isRequired && (v == null || v.isEmpty) ? 'Lampiran wajib diunggah' : null,
          builder: (state) {
            Future<void> pick() async {
              final ctx = state.context;
              final action = await showModalBottomSheet<String>(
                context: ctx,
                backgroundColor: Tk.card,
                showDragHandle: true,
                builder: (c) => SafeArea(
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      ListTile(
                        leading: const Icon(Icons.photo_camera_outlined, color: Tk.primary),
                        title: Text('Kamera', style: Ts.body()),
                        onTap: () => Navigator.pop(c, 'camera'),
                      ),
                      ListTile(
                        leading: const Icon(Icons.photo_library_outlined, color: Tk.primary),
                        title: Text('Galeri foto', style: Ts.body()),
                        onTap: () => Navigator.pop(c, 'gallery'),
                      ),
                      if (allowPdf)
                        ListTile(
                          leading: const Icon(Icons.picture_as_pdf_outlined, color: Tk.primary),
                          title: Text('Pilih dokumen PDF', style: Ts.body()),
                          onTap: () => Navigator.pop(c, 'pdf'),
                        ),
                    ],
                  ),
                ),
              );
              if (action == null) return;
              try {
                String? pickedPath;
                if (action == 'pdf') {
                  final res = await FilePicker.platform.pickFiles(type: FileType.custom, allowedExtensions: const ['pdf']);
                  pickedPath = res?.files.single.path;
                } else {
                  final source = action == 'camera' ? ImageSource.camera : ImageSource.gallery;
                  final x = await ImagePicker().pickImage(source: source, imageQuality: 82, maxWidth: 1600);
                  pickedPath = x?.path;
                }
                if (pickedPath == null) return;
                final lower = pickedPath.toLowerCase();
                final ok = allowPdf
                    ? (lower.endsWith('.jpg') || lower.endsWith('.jpeg') || lower.endsWith('.png') || lower.endsWith('.webp') || lower.endsWith('.heic') || lower.endsWith('.heif') || lower.endsWith('.pdf'))
                    : (lower.endsWith('.jpg') || lower.endsWith('.jpeg') || lower.endsWith('.png') || lower.endsWith('.webp') || lower.endsWith('.heic') || lower.endsWith('.heif'));
                if (!ok) {
                  if (ctx.mounted) showSnack(ctx, allowPdf ? 'Format harus JPG/PNG/WEBP/HEIC/PDF.' : 'Format harus JPG/PNG/WEBP/HEIC.', error: true);
                  return;
                }
                state.didChange(pickedPath);
                onPicked(pickedPath);
              } catch (_) {
                if (ctx.mounted) showSnack(ctx, 'Tidak dapat mengakses berkas. Periksa izin aplikasi.', error: true);
              }
            }

            final cur = state.value;
            final has = cur != null && cur.isNotEmpty;
            return Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                FieldLabel(label),
                GestureDetector(
                  onTap: pick,
                  child: CustomPaint(
                    painter: _DashedPainter(state.hasError ? Tk.danger : Tk.borderStrong, Tk.r8),
                    child: Container(
                      height: has ? 140 : height,
                      width: double.infinity,
                      decoration: BoxDecoration(color: Tk.card, borderRadius: BorderRadius.circular(Tk.r8)),
                      clipBehavior: Clip.antiAlias,
                      child: has
                          ? Builder(builder: (_) {
                              final lower = cur.toLowerCase();
                              if (lower.endsWith('.pdf')) {
                                return Container(
                                  color: Tk.surface,
                                  alignment: Alignment.center,
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    children: [
                                      const Icon(Icons.picture_as_pdf_outlined, color: Tk.primary, size: 30),
                                      const SizedBox(height: 6),
                                      Padding(
                                        padding: const EdgeInsets.symmetric(horizontal: 12),
                                        child: Text(cur.split(RegExp(r'[\\/]')).last, style: Ts.caption(), maxLines: 1, overflow: TextOverflow.ellipsis),
                                      ),
                                    ],
                                  ),
                                );
                              }
                              return Image.file(File(cur), fit: BoxFit.cover, errorBuilder: (_, error, stackTrace) => const Center(child: Icon(Icons.image_not_supported_outlined)));
                            })
                          : Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Icon(allowPdf ? Icons.attach_file : Icons.upload_outlined, size: 22, color: Tk.primary),
                                const SizedBox(height: 6),
                                Text(hint, style: Ts.caption()),
                              ],
                            ),
                    ),
                  ),
                ),
                if (has)
                  Padding(
                    padding: const EdgeInsets.only(top: 4),
                    child: Text(allowPdf ? 'Ketuk untuk mengganti berkas' : 'Ketuk untuk mengganti foto', style: Ts.caption()),
                  ),
                if (state.hasError)
                  Padding(padding: const EdgeInsets.only(top: 4), child: Text(state.errorText!, style: Ts.caption(Tk.danger))),
              ],
            );
          },
        );
}

// ---------------------------------------------------------------- toggle & action bar
class ToggleCard extends StatelessWidget {
  const ToggleCard({super.key, required this.icon, required this.title, this.subtitle, required this.value, required this.onChanged});
  final IconData icon;
  final String title;
  final String? subtitle;
  final bool value;
  final ValueChanged<bool> onChanged;

  @override
  Widget build(BuildContext context) => Container(
        padding: const EdgeInsets.all(12),
        decoration: BoxDecoration(
          color: Tk.card,
          borderRadius: BorderRadius.circular(Tk.r12),
          border: Border.all(color: Tk.border),
        ),
        child: Row(
          children: [
            Icon(icon, size: 20, color: Tk.primary),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title, style: Ts.label()),
                  if (subtitle != null) Text(subtitle!, style: Ts.caption()),
                ],
              ),
            ),
            Switch(value: value, onChanged: onChanged),
          ],
        ),
      );
}

/// Bar aksi menempel di bawah layar (Tolak / Setujui, Kirim, dst).
class ActionBar extends StatelessWidget {
  const ActionBar({super.key, required this.children});
  final List<Widget> children;

  @override
  Widget build(BuildContext context) => Container(
        decoration: const BoxDecoration(
          color: Tk.card,
          border: Border(top: BorderSide(color: Tk.border)),
        ),
        child: SafeArea(
          top: false,
          child: Padding(
            padding: const EdgeInsets.fromLTRB(Tk.pagePad, 12, Tk.pagePad, 12),
            child: Row(
              children: [
                for (var i = 0; i < children.length; i++) ...[
                  if (i > 0) const SizedBox(width: 10),
                  Expanded(child: children[i]),
                ],
              ],
            ),
          ),
        ),
      );
}
