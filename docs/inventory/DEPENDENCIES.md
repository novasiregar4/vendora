# Dependency inventory

## High-value backend dependencies

Laravel Framework, Sanctum, Spatie Permission, Spatie Media Library, Kreait Firebase, Razorpay SDK, Stripe SDK, Guzzle, Laravel Phone, Scramble OpenAPI, and Pest/PHPUnit are declared. Runtime enablement still depends on configuration and database settings.

## Customer web dependencies of architectural significance

Next.js/React, Redux Toolkit with persistence, SWR, Axios, i18next, Google Maps loader, Leaflet/React Leaflet, Firebase, PWA support, HeroUI, and Tailwind are in use.

## Flutter dependencies of architectural significance

All apps use BLoC, GoRouter, Dio, Firebase, local notifications, and Hive or local persistence. Customer and seller use Google Maps packages; customer also ships `flutter_map`/`latlong2`; rider uses `flutter_map`, location/background-service-related packages, and Google Maps URL navigation.

## Dependency governance risks

- No SBOM or dependency-audit output was available.
- Flutter lockfiles are absent.
- Customer web has a beta dependency (`file_picker`) and broad third-party SDK surface.
- Payment, mapping, Firebase, and tracking packages require real credentials, platform configuration, and acceptance testing after upgrades.
