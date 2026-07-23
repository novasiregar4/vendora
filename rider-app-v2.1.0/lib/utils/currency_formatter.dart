import 'package:flutter/material.dart';
import 'package:flutter_bloc/flutter_bloc.dart';
import 'package:intl/intl.dart';

import '../config/indonesia_localization.dart';
import '../screens/system_settings/bloc/system_settings_bloc.dart';

class CurrencyFormatter {
  const CurrencyFormatter._();

  static String formatAmount(BuildContext context, dynamic amount) {
    final currencySymbol = context.read<SystemSettingsBloc>().currencySymbol;
    return formatAmountWithSymbol(currencySymbol, amount);
  }

  static String formatAmountWithSymbol(String currencySymbol, dynamic amount) {
    final normalizedAmount = _parseAmount(amount);
    if (normalizedAmount == null) {
      return '$currencySymbol 0';
    }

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

    // API monetary amounts are decimal-dot strings. Locale formatting occurs
    // only after parsing to preserve the existing API contract.
    return num.tryParse(value.replaceAll(',', ''));
  }
}
