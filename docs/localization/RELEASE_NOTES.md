# Sprint 1 release notes

## Indonesia-first defaults

- Bahasa Indonesia (`id` / `id_ID`) is the default language and formatter locale.
- `Asia/Jakarta`, IDR / `Rp`, `+62`, `DD/MM/YYYY`, and 24-hour time are centralized defaults.
- Laravel, customer web, customer app, seller app, and rider app preserve persisted language and system-setting overrides.
- Shared display formatters produce Indonesian number and currency separators without changing API or database numeric contracts.

## Compatibility

No schema, route, address, map, delivery, or API shape changed. Payment-provider-specific currency validation remains provider-owned. Existing languages remain available and missing Indonesian catalogue messages fall back to English.

## Release validation

The repository-level source verifier passes. Runtime build and test commands remain required in an integration environment with PHP, Node, Flutter, and Dart available; see `VERIFICATION_REPORT.md`.
