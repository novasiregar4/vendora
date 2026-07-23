# Sprint 1 verification report

Date: 2026-07-21

## Acceptance checks

| Check | Result | Evidence |
|---|---|---|
| Indonesia / Bahasa Indonesia default | Pass | Central configuration and runtime locale checks |
| `Asia/Jakarta` default | Pass | Laravel runtime and all client default adapters |
| IDR / Rp / Indonesian separators | Partial | Central formatters pass; legacy views/widgets still bypass them |
| `+62` default | Pass | Central configuration and client phone-field defaults |
| Multi-language capability retained | Pass | Existing locale resources and saved-language flows remain |
| API/schema/payment contracts unchanged | Pass by scope review | No intentional contract migration |
| Full Bahasa catalogue coverage | Partial, safe fallback active | Web: 431 top-level English fallback keys; customer: 733, rider: 846, seller: 1,008 message fallbacks |
| English fallback | Partial | Web/rider/seller configured; customer-app English mapping was repaired statically but Flutter tests could not run |
| Repository-wide source verification | Pass with limited scope | `python3 scripts/verify-indonesia-localization.py` checked defaults, catalogue parsing, selected legacy patterns, and the customer English mapping |
| Full build/test matrix | Blocked in this workspace | PHP, Flutter, and Dart are absent; bundled Windows Node cannot start from the sandbox; root is not a valid Git worktree |

## Commands

Backend:

```powershell
php artisan config:show localization
php artisan about --only=environment --json
php artisan test
```

Customer web (non-mutating checks):

```powershell
npx.cmd tsc --noEmit --incremental false
npx.cmd eslint .
```

Repository-wide source check (executed successfully in this workspace):

```bash
python3 scripts/verify-indonesia-localization.py
python3 -m py_compile scripts/verify-indonesia-localization.py
```

Flutter, to run in each application root with a compatible SDK:

```powershell
flutter pub get
flutter gen-l10n
dart format --output=none --set-exit-if-changed lib test
flutter analyze
flutter test
flutter build apk --debug
```

## Known environment blockers

- PHP, Flutter, and Dart executables are not installed or available on `PATH`.
- The bundled Windows Node executable was discovered, but sandbox launch failed and the external execution request was rejected by the approval layer. TypeScript, ESLint, and Next.js build results are therefore unverified.
- The workspace contains a `.git` directory entry but Git does not recognize the root as a repository, so commits cannot be created here.
- Indonesian is the working default with English fallback, but translating the remaining vendor catalogue requires product-approved copy; machine-generating thousands of strings was not treated as production-ready localization.

These blockers do not authorize skipping validation in the integration environment. Run the full command matrix before release.

## Freeze decision

**Not approved.** The source-level guard passes, but repository-wide currency/date adoption, Flutter Jakarta conversion, customer-web SSR/auth regression concerns, and the unavailable runtime/build matrix prevent a stable release claim. The detailed findings and exit criteria are in `docs/release/LOCALIZATION_RELEASE_REPORT.md`.
