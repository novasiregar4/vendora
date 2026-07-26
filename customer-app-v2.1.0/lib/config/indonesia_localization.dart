import 'package:flutter/material.dart';

/// Indonesia-first defaults used when system settings or a user preference are absent.
///
/// Server-provided settings continue to take precedence once they are available.
class IndonesiaLocalization {
  const IndonesiaLocalization._();

  static const Locale locale = Locale('id');
  static const String localeName = 'id_ID';
  static const String languageCode = 'id';
  static const String countryCode = 'ID';
  static const String countryName = 'Indonesia';
  static const String phonePrefix = '+62';
  static const String currencyCode = 'IDR';
  static const String currencySymbol = 'Rp';
  static const String timeZone = 'Asia/Jakarta';
  static const String datePattern = 'dd/MM/yyyy';
  static const String dateTimePattern = 'dd/MM/yyyy HH:mm';
  static const String timePattern = 'HH:mm';

  /// Safely parse date strings from backend.
  /// If timezone offset is missing, interprets timestamp as Asia/Jakarta (+07:00).
  static DateTime parseBackendDate(String dateStr) {
    final trimmed = dateStr.trim();
    if (trimmed.isEmpty) return DateTime.now();
    if (!trimmed.contains('Z') &&
        !trimmed.contains('+') &&
        !RegExp(r'-\d{2}:\d{2}$').hasMatch(trimmed)) {
      final formattedStr = trimmed.replaceAll(' ', 'T') + '+07:00';
      return DateTime.parse(formattedStr);
    }
    return DateTime.parse(trimmed);
  }

  /// Convert an instant to Western Indonesian Time (WIB, UTC+7).
  /// Indonesia does not observe daylight saving time.
  static DateTime toJakarta(DateTime value) =>
      value.toUtc().add(const Duration(hours: 7));
}
