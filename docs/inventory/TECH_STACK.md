# Technology stack

| Layer | Verified stack |
|---|---|
| Backend | Laravel 12.60.2 at runtime; PHP 8.5.7 runtime; Composer requires PHP `^8.2` |
| Data | Laravel database layer; default config is SQLite unless `DB_CONNECTION` overrides it; MySQL configuration is shipped; Redis, database queues, S3-compatible storage supported |
| Web | Next.js 16.2.2 Pages Router, React 19, TypeScript strict, Tailwind 4, HeroUI |
| Mobile | Flutter/Dart with `go_router`, `flutter_bloc`, Dio, Hive; Firebase dependencies across clients |
| Auth | Laravel Sanctum, Firebase/Google/Apple/phone flows depending on surface |
| Notifications | Firebase Cloud Messaging, local notifications, backend mail/SMS channels |
| Maps | Google Maps/Places plus Leaflet/OpenStreetMap/OSRM in selected surfaces |
| Payments | Stripe, Razorpay, Paystack, Flutterwave, COD, wallet; POS cash/UPI/custom methods |

## Runtime assumptions to verify per deployment

Database driver, queue worker, cache/session drivers, object storage, Firebase credentials, SMS provider, map key, public URLs, enabled payment gateways, and the system setting values are environment-dependent. Do not infer active integrations merely from shipped dependencies.
