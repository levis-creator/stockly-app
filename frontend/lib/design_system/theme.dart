import 'package:flutter/material.dart';
import 'tokens.dart';

ThemeData buildLightTheme() {
  final ColorScheme scheme = ColorScheme.fromSeed(seedColor: AppColors.primary, brightness: Brightness.light);
  return ThemeData(
    useMaterial3: true,
    colorScheme: scheme,
    appBarTheme: AppBarTheme(backgroundColor: scheme.surface, foregroundColor: scheme.onSurface),
    textTheme: buildTextTheme(ThemeData(brightness: Brightness.light)),
    visualDensity: VisualDensity.compact,
  );
}

ThemeData buildDarkTheme() {
  final ColorScheme scheme = ColorScheme.fromSeed(seedColor: AppColors.primary, brightness: Brightness.dark);
  return ThemeData(
    useMaterial3: true,
    colorScheme: scheme,
    appBarTheme: AppBarTheme(backgroundColor: scheme.surface, foregroundColor: scheme.onSurface),
    textTheme: buildTextTheme(ThemeData(brightness: Brightness.dark)),
    visualDensity: VisualDensity.compact,
  );
}


