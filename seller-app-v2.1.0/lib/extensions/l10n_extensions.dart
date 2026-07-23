import 'package:hyper_local_seller/l10n/app_localizations.dart';

extension AppLocalizationsExtension on AppLocalizations {
  String translateEnum(String key) {
    switch (key) {
      case 'delivery_type':
        return localeName == 'ar' ? 'نوع التوصيل' : (localeName == 'hi' ? 'डिलीवरी प्रकार' : 'Delivery Type');
      case 'pos':
        return localeName == 'ar' ? 'POS' : (localeName == 'hi' ? 'पीओएस' : 'POS');
      case 'regular':
      case 'delivery':
        return localeName == 'ar' ? 'توصيل' : (localeName == 'hi' ? 'डिलीवरी' : 'Delivery');
      case 'pickup':
        return localeName == 'ar' ? 'استلام' : (localeName == 'hi' ? 'पिकअप' : 'Pickup');
      case 'simple':
        return simple;
      case 'variant':
        return variant;
      case 'active':
        return active;
      case 'draft':
        return draft;
      case 'pending_verification':
        return pending_verification;
      case 'rejected':
        return rejected;
      case 'approved':
        return approved;
      case 'featured':
        return featured;
      case 'low_stock':
        return low_stock;
      case 'out_of_stock':
        return out_of_stock;
      case 'online':
        return online;
      case 'offline':
        return offline;
      case 'visible':
        return visible;
      case 'not_approved':
        return not_approved;
      case 'awaiting_store_response':
        return awaiting_store_response;
      case 'accepted_by_seller':
        return localeName == 'ar' ? 'مقبول من قبل البائع' : (localeName == 'hi' ? 'विक्रेता द्वारा स्वीकृत' : 'Accepted by Seller');
      case 'accepted':
        return accepted;
      case 'preparing':
        return preparing;
      case 'ready_for_pickup':
        return localeName == 'ar' ? 'جاهز للاستلام' : (localeName == 'hi' ? 'पिकअप के लिए तैयार' : 'Ready for Pickup');
      case 'rejected_by_seller':
        return localeName == 'ar' ? 'مرفوض من قبل البائع' : (localeName == 'hi' ? 'विक्रेता द्वारा अस्वीकृत' : 'Rejected by Seller');
      case 'collected':
        return collected;
      case 'delivered':
        return delivered;
      case 'returned':
        return returned;
      case 'refunded':
        return refunded;
      case 'cancelled':
        return cancelled;
      case 'failed':
        return failed;
      case 'last_30_minutes':
        return last_30_minutes;
      case 'last_1_hour':
        return last_1_hour;
      case 'last_5_hours':
        return last_5_hours;
      case 'last_1_day':
        return last_1_day;
      case 'last_7_days':
        return last_7_days;
      case 'last_30_days':
        return last_30_days;
      case 'last_365_days':
        return last_365_days;
      case 'pending':
        return pending;
      default:
        return key
            .replaceAll('_', ' ')
            .split(' ')
            .map(
              (str) => str.isNotEmpty
                  ? "${str[0].toUpperCase()}${str.substring(1)}"
                  : "",
            )
            .join(' ');
    }
  }
}
