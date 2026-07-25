import 'dart:convert';
import 'package:dio/dio.dart';

/// Response model for Midtrans Snap Token initialization
class MidtransSnapResponse {
  final String snapToken;
  final String redirectUrl;
  final String? orderId;

  MidtransSnapResponse({
    required this.snapToken,
    required this.redirectUrl,
    this.orderId,
  });

  factory MidtransSnapResponse.fromJson(Map<String, dynamic> json) {
    return MidtransSnapResponse(
      snapToken: json['snap_token'] ?? json['token'] ?? '',
      redirectUrl: json['redirect_url'] ?? '',
      orderId: json['order_id'],
    );
  }
}

/// Midtrans Service interface & implementation for Flutter Customer App
class MidtransService {
  final Dio _dio;

  MidtransService({Dio? dio})
      : _dio = dio ??
            Dio(
              BaseOptions(
                connectTimeout: const Duration(seconds: 15),
                receiveTimeout: const Duration(seconds: 15),
              ),
            );

  /// Fetch Midtrans Snap Token from Backend Laravel API
  Future<MidtransSnapResponse> getSnapToken({
    required String orderId,
    required double grossAmount,
    required String customerName,
    required String customerEmail,
    required String customerPhone,
    List<Map<String, dynamic>>? itemDetails,
    String? baseUrl,
    String? authToken,
  }) async {
    final url = '${baseUrl ?? ''}/api/payment/midtrans/token';

    try {
      final response = await _dio.post(
        url,
        data: {
          'order_id': orderId,
          'gross_amount': grossAmount.toInt(),
          'customer_details': {
            'first_name': customerName,
            'email': customerEmail,
            'phone': customerPhone,
          },
          if (itemDetails != null) 'item_details': itemDetails,
        },
        options: Options(
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            if (authToken != null) 'Authorization': 'Bearer $authToken',
          },
        ),
      );

      if (response.statusCode == 200 || response.statusCode == 201) {
        final data = response.data is String
            ? jsonDecode(response.data)
            : response.data;
        return MidtransSnapResponse.fromJson(data['data'] ?? data);
      } else {
        throw Exception(
            'Failed to retrieve Midtrans Snap token: ${response.statusMessage}');
      }
    } on DioException catch (e) {
      final errorMsg =
          e.response?.data?['message'] ?? e.message ?? 'Network error occurred';
      throw Exception('Midtrans API Error: $errorMsg');
    }
  }

  /// Check transaction status from Backend
  Future<Map<String, dynamic>> checkTransactionStatus({
    required String orderId,
    String? baseUrl,
    String? authToken,
  }) async {
    final url = '${baseUrl ?? ''}/api/payment/midtrans/status/$orderId';

    try {
      final response = await _dio.get(
        url,
        options: Options(
          headers: {
            'Accept': 'application/json',
            if (authToken != null) 'Authorization': 'Bearer $authToken',
          },
        ),
      );

      return response.data is String
          ? jsonDecode(response.data)
          : response.data;
    } on DioException catch (e) {
      throw Exception('Failed to check status: ${e.message}');
    }
  }
}
