import 'package:flutter_test/flutter_test.dart';
import 'package:hyper_local/config/helper.dart';
import 'package:hyper_local/config/indonesia_localization.dart';

void main() {
  group('Indonesia localization', () {
    test('uses the platform defaults', () {
      expect(IndonesiaLocalization.languageCode, 'id');
      expect(IndonesiaLocalization.localeName, 'id_ID');
      expect(IndonesiaLocalization.timeZone, 'Asia/Jakarta');
      expect(IndonesiaLocalization.currencyCode, 'IDR');
      expect(IndonesiaLocalization.currencySymbol, 'Rp');
      expect(IndonesiaLocalization.phonePrefix, '+62');
    });

    test('formats Indonesian numbers and currency at display boundaries', () {
      expect(formatPrice(1234567), '1.234.567');
      expect(formatPrice(1234.56), '1.234,56');
      expect(
        formatCurrency(25000, currencySymbol: 'Rp'),
        'Rp 25.000',
      );
    });
  });
}
