# Rider app architecture

The rider Flutter app uses `MaterialApp.router`, GoRouter, Flutter BLoC, a GetIt injection container, per-feature repositories, Dio/Bearer API access, Firebase/local notifications, and generated l10n.

| Metric | Static result |
|---|---:|
| Dart files | 308 |
| Lines | about 61,488 |
| Routes | 39 |
| Bloc/Cubit classes | 31 |

Modules include auth/onboarding, zone selection, available/my/return orders, pickup/delivery maps, tracking, earnings, cash collection, withdrawals, ratings, notifications, and settings. APIs live under `/api/delivery-boy/`.

Active rendering uses `flutter_map` with OpenStreetMap or ArcGIS tiles; navigation opens Google Maps URLs. Rider tracking is operationally sensitive: high accuracy, 10 m filtering, foreground/background execution, a 30-second configuration, and a 60-second periodic update are present. Tracking logic appears in more than one service, so trace lifecycle ownership before changes.
