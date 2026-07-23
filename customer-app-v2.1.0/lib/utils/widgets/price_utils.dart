import '../../config/helper.dart' as helper;

class PriceUtils {
  /// Calculate discount percentage
  static int calculateDiscountPercentage(double originalPrice, double salePrice) {
    if (originalPrice <= 0 || salePrice <= 0) return 0;
    if (salePrice >= originalPrice) return 0;

    final discount = ((originalPrice - salePrice) / originalPrice) * 100;
    return discount.round();
  }

  /// Format price with currency symbol
  static String formatPrice(double price) {
    return helper.formatCurrency(price);
  }

  static String formatPriceAmount(double price) => helper.formatPrice(price);

  /// Check if there's a valid discount
  static bool hasDiscount(double originalPrice, double salePrice) {
    return originalPrice > 0 && salePrice > 0 && salePrice < originalPrice;
  }

  /// Get discount amount
  static double getDiscountAmount(double originalPrice, double salePrice) {
    if (!hasDiscount(originalPrice, salePrice)) return 0.0;
    return originalPrice - salePrice;
  }
}
