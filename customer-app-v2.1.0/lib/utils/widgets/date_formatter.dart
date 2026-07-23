import 'package:intl/intl.dart';

import '../../config/indonesia_localization.dart';

class DateFormatter {
  static String formatOrderPlaced(String backendDateTime) {
    final DateTime dt = DateTime.parse(backendDateTime);
    return DateFormat(
      IndonesiaLocalization.dateTimePattern,
      IndonesiaLocalization.localeName,
    ).format(dt);
  }

  // Bonus: Other useful formats
  static String fullDate(String backendDateTime) {
    return DateFormat(
      IndonesiaLocalization.dateTimePattern,
      IndonesiaLocalization.localeName,
    ).format(DateTime.parse(backendDateTime));
  }

  static String relativeTime(String backendDateTime) {
    final DateTime date = DateTime.parse(backendDateTime);
    final DateTime now = DateTime.now();
    final Duration diff = now.difference(date);

    if (diff.inDays >= 7) {
      return DateFormat(
        IndonesiaLocalization.datePattern,
        IndonesiaLocalization.localeName,
      ).format(date);
    } else if (diff.inDays >= 1) {
      return '${diff.inDays} day${diff.inDays > 1 ? 's' : ''} ago';
    } else if (diff.inHours >= 1) {
      return '${diff.inHours} hour${diff.inHours > 1 ? 's' : ''} ago';
    } else if (diff.inMinutes >= 1) {
      return '${diff.inMinutes} min ago';
    } else {
      return 'Just now';
    }
  }
}
