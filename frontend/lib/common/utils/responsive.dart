import 'package:flutter/widgets.dart';

class Breakpoints {
  static const double phone = 0; // < 800
  static const double tablet = 800; // 800 - 1199
  static const double desktop = 1200; // >= 1200
}

bool isDesktopWidth(double width) => width >= Breakpoints.desktop;
bool isTabletWidth(double width) => width >= Breakpoints.tablet && width < Breakpoints.desktop;
bool isPhoneWidth(double width) => width < Breakpoints.tablet;

T responsive<T>({required double width, required T phone, T? tablet, T? desktop}) {
  if (isDesktopWidth(width)) return (desktop ?? tablet ?? phone) as T;
  if (isTabletWidth(width)) return (tablet ?? phone) as T;
  return phone;
}


