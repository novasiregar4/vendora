import 'package:intl/intl.dart';

/// Utility class for formatting currency into IDR in Flutter application
class CurrencyFormatter {
  /// Format a double amount to Indonesian Rupiah (IDR) format
  static String toIDR(double amount) {
    final formatter = NumberFormat.currency(
      locale: 'id_ID',
      symbol: 'Rp',
      decimalDigits: 0,
    );
    return formatter.format(amount);
  }

  /// Format a numerical value into Rupiah format (e.g. 150000 -> "Rp 150.000")
  static String formatIDR(num? amount, {bool showSymbol = true}) {
    if (amount == null) return showSymbol ? 'Rp 0' : '0';
    if (!showSymbol) {
      final formatter = NumberFormat.decimalPattern('id_ID');
      return formatter.format(amount);
    }
    return toIDR(amount.toDouble());
  }

  /// Compact formatting for large numbers (e.g. 1500000 -> "Rp 1,5 Jt")
  static String formatIDRCompact(num? amount) {
    if (amount == null) return 'Rp 0';
    final compactFormat = NumberFormat.compactCurrency(
      locale: 'id_ID',
      symbol: 'Rp ',
      decimalDigits: 0,
    );
    return compactFormat.format(amount);
  }

  /// Parse Rupiah string back into double or int
  static double parseIDR(String? formattedString) {
    if (formattedString == null || formattedString.isEmpty) return 0.0;
    final cleaned = formattedString
        .replaceAll('Rp', '')
        .replaceAll(' ', '')
        .replaceAll('.', '')
        .replaceAll(',', '.');
    return double.tryParse(cleaned) ?? 0.0;
  }
}

/// Convenience standalone top-level helper functions
String formatIDR(num? amount, {bool showSymbol = true}) {
  return CurrencyFormatter.formatIDR(amount, showSymbol: showSymbol);
}

double parseIDR(String? formattedString) {
  return CurrencyFormatter.parseIDR(formattedString);
}
