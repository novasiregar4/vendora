# Customer app architecture

The customer Flutter app uses `MaterialApp.router`, GoRouter, Flutter BLoC, per-feature repositories/models/blocs, GetIt plus global repository providers, Dio/Bearer API access, and Hive persistence.

| Metric | Static result |
|---|---:|
| Dart files | 568 |
| Lines | about 96,091 |
| Routes | 54 |
| Bloc/Cubit classes | 71 |

Major modules are authentication, home/catalog/search, nearby stores, cart/offline cart, addresses, checkout/payment, wallet, orders/tracking/returns, reviews, wishlist, referral, support, delivery zones, and campaigns. The API registry is `lib/config/api_routes.dart`; base URL configuration is placeholder-backed in `lib/config/constant.dart`.

`lib/config/map_code.dart` combines Google map rendering, Places v1 autocomplete/details, reverse geocoding, permission handling, and address prefill. This is a high-complexity boundary. Customer cart and map files are particularly large; make contract tests before changing them.
