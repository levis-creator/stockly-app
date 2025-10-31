import 'package:intl/intl.dart';

String formatAmount(num value, {String currencyCode = 'GBP'}) {
  final NumberFormat f = NumberFormat.currency(
    locale: Intl.getCurrentLocale(),
    symbol: _symbol(currencyCode),
    name: currencyCode,
    decimalDigits: 2,
  );
  return f.format(value);
}

String _symbol(String code) {
  switch (code) {
    case 'GBP':
      return '£';
    case 'USD':
      return '\$';
    case 'EUR':
      return '€';
    default:
      return code;
  }
}


