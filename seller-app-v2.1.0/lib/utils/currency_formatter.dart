import 'package:intl/intl.dart';

import '../config/hive_storage.dart';
import '../config/indonesia_localization.dart';

class CurrencyFormatter {
  const CurrencyFormatter._();

  static String formatAmount(dynamic amount, {String? currencySymbol}) {
    return formatAmountWithSymbol(
      currencySymbol ?? HiveStorage.currencySymbol,
      amount,
    );
  }

  static String formatAmountWithSymbol(String currencySymbol, dynamic amount) {
    final normalizedAmount = _parseAmount(amount);
    if (normalizedAmount == null) return '$currencySymbol 0';

    final pattern = normalizedAmount == normalizedAmount.truncateToDouble()
        ? '#,##0'
        : '#,##0.00';
    final formatter = NumberFormat(pattern, IndonesiaLocalization.localeName);
    return '$currencySymbol ${formatter.format(normalizedAmount)}';
  }

  static num? _parseAmount(dynamic amount) {
    if (amount == null || amount.toString().trim().isEmpty) return null;

    final value = amount.toString().replaceAll(RegExp(r'[^0-9,.-]'), '');
    if (value.isEmpty) return null;

    // API monetary amounts remain decimal-dot values. Locale formatting is
    // applied only after parsing, preserving the API contract.
    return num.tryParse(value.replaceAll(',', ''));
  }
}
