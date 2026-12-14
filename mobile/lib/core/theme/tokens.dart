import 'package:flutter/material.dart';

/// Token desain, disalin dari variabel Figma "SRT/Color" dan DESIGN.md web.
class Tk {
  static const primary = Color(0xFFE11D48);
  static const primaryStrong = Color(0xFF831843);
  static const primarySoft = Color(0xFFFECDD3);
  static const surface = Color(0xFFFFF1F2);
  static const card = Color(0xFFFFFFFF);
  static const text = Color(0xFF4C0519);
  static const textMuted = Color(0xFF8A4B5A);
  static const border = Color(0xFFFECDD3);
  static const borderStrong = Color(0xFF9F1239);
  static const onPrimary = Color(0xFFFFFFFF);

  static const success = Color(0xFF16A34A);
  static const successSoft = Color(0xFFDCFCE7);
  static const warning = Color(0xFFD97706);
  static const warningSoft = Color(0xFFFEF3C7);
  static const danger = Color(0xFFDC2626);
  static const dangerSoft = Color(0xFFFEE2E2);

  static const double r8 = 8;
  static const double r12 = 12;
  static const double r14 = 14;
  static const double pagePad = 20;
}

/// Text style Figma: Text/display, title, subtitle, body, label, caption.
class Ts {
  static const String family = 'JetBrainsMono';

  static TextStyle _s(double size, double lh, FontWeight w, [Color c = Tk.text]) => TextStyle(
        fontFamily: family,
        fontSize: size,
        height: lh / size,
        fontWeight: w,
        color: c,
      );

  static TextStyle display([Color c = Tk.text]) => _s(24, 34, FontWeight.w700, c);
  static TextStyle title([Color c = Tk.text]) => _s(17, 24, FontWeight.w700, c);
  static TextStyle subtitle([Color c = Tk.text]) => _s(14, 20, FontWeight.w500, c);
  static TextStyle body([Color c = Tk.text]) => _s(13, 20, FontWeight.w400, c);
  static TextStyle label([Color c = Tk.text]) => _s(12, 16, FontWeight.w500, c);
  static TextStyle caption([Color c = Tk.textMuted]) => _s(10, 14, FontWeight.w400, c);
}
