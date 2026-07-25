import 'package:flutter_secure_storage/flutter_secure_storage.dart';

/// Service Penyimpanan Aman untuk Token Pembayaran & Sesi Pengguna
class SecureStorageService {
  static const _storage = FlutterSecureStorage(
    aOptions: AndroidOptions(encryptedSharedPreferences: true),
    iOptions: IOSOptions(accessibility: KeychainAccessibility.first_unlock),
  );

  static const String _keyPaymentToken = 'secured_payment_token';
  static const String _keySessionToken = 'secured_session_token';

  /// Menyimpan Payment Token / Session secara terenkripsi di Keystore / Keychain
  static Future<void> savePaymentToken(String token) async {
    await _storage.write(key: _keyPaymentToken, value: token);
  }

  /// Membaca Payment Token yang tersimpan
  static Future<String?> getPaymentToken() async {
    return await _storage.read(key: _keyPaymentToken);
  }

  /// Menghapus Payment Token setelah transaksi selesai
  static Future<void> clearPaymentToken() async {
    await _storage.delete(key: _keyPaymentToken);
  }

  /// Menyimpan Session Token
  static Future<void> saveSessionToken(String token) async {
    await _storage.write(key: _keySessionToken, value: token);
  }

  /// Membaca Session Token
  static Future<String?> getSessionToken() async {
    return await _storage.read(key: _keySessionToken);
  }

  /// Menghapus seluruh data sensitif
  static Future<void> clearAll() async {
    await _storage.deleteAll();
  }
}
