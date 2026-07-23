# Code smells

## Backend

- God classes: `OrderService` (3,653 lines), `CartService` and `DashboardService` (1,678 each), `ProductService` (988), `DeliveryZoneService` (898), and `OrderController` (1,788).
- Payment and wallet services call HTTP controllers, blurring application and presentation layers.
- Executable `dd()` calls exist in `DeliveryZoneService.php:118`, `CartService.php:1882`, and `DeliveryBoyOrderApiController.php:369`.
- Many workflow tests are TODO markers; test helper duplication blocks the suite.

## Customer web

- God modules: 1,635-line API client, 1,421-line response-type file, and several 900–1,087-line modals.
- 76 `any` uses, 366 console uses, 8 ESLint disables, 129 `useEffect` uses, and 34 browser-storage references were statically counted.
- Formatting, localization, map, and environment configuration are spread across components.

## Flutter

- Customer app has a 77 KB map file, an 86 KB cart page, and roughly 310 TODO/FIXME/pending matches.
- Many BLoC event/state classes retain `props` TODOs, risking incorrect equality/rebuild behavior.
- Rider tracking responsibilities are duplicated across services.
- Test files are minimal/default and cannot represent feature coverage.
