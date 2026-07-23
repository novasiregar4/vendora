import 'package:flutter_test/flutter_test.dart';
import 'package:hyper_local_seller/utils/currency_formatter.dart';

void main() {
  group('CurrencyFormatter', () {
    test('formats whole rupiah amounts with Indonesian grouping', () {
      expect(
        CurrencyFormatter.formatAmountWithSymbol('Rp', 25000),
        'Rp 25.000',
      );
      expect(
        CurrencyFormatter.formatAmountWithSymbol('Rp', 1500000),
        'Rp 1.500.000',
      );
    });

    test('formats decimal amounts with Indonesian separators', () {
      expect(
        CurrencyFormatter.formatAmountWithSymbol('Rp', 1234.56),
        'Rp 1.234,56',
      );
    });
  });
}
