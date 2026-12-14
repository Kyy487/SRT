import 'package:flutter/material.dart';

import 'tokens.dart';

ThemeData buildTheme() {
  final scheme = ColorScheme.fromSeed(
    seedColor: Tk.primary,
    brightness: Brightness.light,
  ).copyWith(
    primary: Tk.primary,
    onPrimary: Tk.onPrimary,
    surface: Tk.surface,
    onSurface: Tk.text,
    error: Tk.danger,
  );

  return ThemeData(
    useMaterial3: true,
    colorScheme: scheme,
    fontFamily: Ts.family,
    scaffoldBackgroundColor: Tk.surface,
    textTheme: TextTheme(
      bodyLarge: Ts.body(),
      bodyMedium: Ts.body(),
      bodySmall: Ts.caption(),
      titleLarge: Ts.title(),
      titleMedium: Ts.subtitle(),
      labelLarge: Ts.label(),
    ),
    dividerColor: Tk.border,
    splashFactory: InkRipple.splashFactory,
    switchTheme: SwitchThemeData(
      thumbColor: WidgetStateProperty.resolveWith(
        (s) => s.contains(WidgetState.selected) ? Tk.onPrimary : Tk.card,
      ),
      trackColor: WidgetStateProperty.resolveWith(
        (s) => s.contains(WidgetState.selected) ? Tk.primary : Tk.border,
      ),
      trackOutlineColor: WidgetStateProperty.all(Colors.transparent),
    ),
    snackBarTheme: SnackBarThemeData(
      behavior: SnackBarBehavior.floating,
      backgroundColor: Tk.text,
      contentTextStyle: Ts.body(Tk.onPrimary),
    ),
  );
}
