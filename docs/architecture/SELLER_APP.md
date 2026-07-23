# Seller app architecture

The seller Flutter app uses `MaterialApp.router`, GoRouter, Flutter BLoC, a composition root in `lib/main.dart`, Dio, Hive, Firebase messaging/auth, local notifications, and generated l10n.

| Metric | Static result |
|---|---:|
| Dart files | 411 |
| Lines | about 75,789 |
| Routes | 54 |
| Bloc/Cubit classes | 54 |

Modules include seller authentication, dashboard, stores, products/variants/add-ons, orders, tax, wallet/withdrawals, delivery zones, roles/system users, subscription plans, campaigns, and ad wallet. It calls `/api/seller` via its endpoint registry.

Store location selection uses Google Maps, `geolocator`, and `geocoding`; its result contract is latitude, longitude, and free-form address. Subscription payments and ad-wallet gateway top-ups use backend-generated URLs rendered in a WebView, not a native gateway abstraction.
