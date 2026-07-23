# Build, test, and deployment system

## Backend

- Entry point: `artisan`; frontend assets: Vite (`vite.config.js`, `package.json`).
- PHP tests: `php artisan test --compact` was attempted and stopped before test execution because two test files declare the global `makeProduct()` function.
- Route discovery: `php artisan route:list --json` succeeded and reported 935 registered routes.
- Environment discovery: `php artisan about --only=environment --json` succeeded: local, debug disabled, UTC/en at command time.

## Customer web

- npm lockfile exists; no `node_modules` was present.
- Scripts include `dev`, `build`, `start`, `lint`, `scan:i18n`, and `deploy`.
- `lint` runs ESLint with `--fix`, and `build` invokes that mutating lint plus manifest/robots/sitemap generators. Neither was run in this documentation-only audit.
- `deploy` is a custom FTP workflow. No CI or container configuration was found.
- Static export is default unless `NEXT_PUBLIC_SSR=true`; 31 pages use `getServerSideProps`, so deployment must explicitly validate SSR/export mode.

## Flutter apps

Run inside each app root after installing a compatible Flutter SDK:

```powershell
flutter pub get
flutter analyze
flutter test
flutter build apk --debug
```

The Flutter executable was unavailable in this environment. No lockfiles were found for the three applications, so dependency resolution is currently not reproducible from committed lock data.
