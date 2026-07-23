# Localization release report

Milestone: 1.0 — Localization Freeze  
Assessment date: 2026-07-21  
Decision: **NOT APPROVED / repository not ready to tag**

## Scope and implemented changes

Sprint 1 introduced an Indonesia-first configuration profile across five deployment surfaces:

- Laravel: `id`, English fallback, `id_ID`, `Asia/Jakarta`, IDR/Rp, Indonesian separators, `+62`, centralized `CurrencyService`, locale middleware, settings fallbacks, and Bahasa resources.
- Customer web: `id-ID`, Jakarta-aware `Intl` helpers, Indonesian catalogue/default, English fallback, settings-aware symbol, phone/SEO defaults, and language persistence.
- Customer, rider, and seller apps: per-app Indonesia adapters, Indonesian ARB/generated delegates, default locale and settings fallbacks, and shared currency helpers.
- API routes, field names, payload shapes, database arithmetic, maps, addresses, delivery logic, and provider-specific payment behavior were not intentionally changed.

Low-risk freeze repairs made during this review:

- Removed India/US display fallbacks from four backend dashboard JavaScript paths.
- Made backend chart number rendering follow the document language.
- Made customer-web language changes update the HTML `lang`/`dir` attributes and subscribe to runtime changes.
- Routed representative customer-web checkout/product totals through the shared Indonesian formatter.
- Restored customer-app English locale forward/reverse mapping.
- Extended the repository verifier to guard those regressions.

## Repositories affected and files modified

This distribution has one empty `.git` entry and no usable Git worktree/history, so “modified” means files changed in this workspace, not a revision comparison.

| Unit | Freeze-review modifications |
|---|---|
| Laravel/backend | `public/assets/js/custom.js`, `ad-dashboard-admin.js`, `ad-dashboard-seller.js`, `admin-dashboard.js` |
| Customer web | `i18n.ts`, `src/pages/_app.tsx`, `CheckoutSection.tsx`, `ProductModal.tsx` |
| Customer app | `lib/config/global.dart` |
| Cross-repository | `scripts/verify-indonesia-localization.py`, localization/release documentation |
| Rider/seller apps | Audited; no freeze-review production edit |

## Final code review findings

| Severity | Finding | Disposition |
|---|---|---|
| Blocker | Backend has at least 75 symbol-plus-`number_format` occurrences across 28 admin/seller/invoice/notification files, commonly producing `Rp1,234.56`. | Open; migrate by bounded UI group with rendered-output tests. |
| High | Backend presentation dates retain English/ISO patterns such as `M d, Y`, `Y-m-d H:i`, and 12-hour output. | Open; API timestamp contracts must remain unchanged. |
| High | Customer web still has raw currency rendering in product variants, returns/cancellations, cart items, and product detail components. | Partially repaired; broader conversion requires build/UI regression evidence. |
| High | Flutter `Asia/Jakarta` constants are not consumed; multiple widgets use device-local time and locale-less `DateFormat`. | Open design/runtime blocker. |
| High | Flutter wallet/transaction views still concatenate symbols and two-decimal values. | Open; use each app's shared formatter. |
| High | Customer web SSR translation uses a module-global i18next instance reinitialized per request, risking cross-request language bleed when SSR is enabled. | Open architectural finding. |
| High | Customer-web protected-route inventory is exact-match/incomplete while `NEXT_PUBLIC_SSR=false`; only cart visibly uses `withAuth`. | Open regression/security review; not changed during localization freeze. |
| High | 3,018 Indonesian translations are absent. | Accepted content debt with English fallback; see backlog. |
| Medium | Backend `Setting::currencySymbol()` appears unused and reads `currency_symbol` while current settings use `currencySymbol`. | Documented dead/legacy candidate; do not remove without call/compatibility evidence. |
| Excluded | Razorpay/customer payment code contains explicit INR and older/new migrations contain USD/INR defaults. | Provider/schema/payment risk; intentionally not altered in this milestone. |
| Excluded | Customer-web default map coordinates remain India-oriented. | Maps/product migration scope; intentionally not altered. |

No duplicate central adapters or unnecessary broad refactors were introduced. Canonical default ownership remains one adapter per deployable surface.

## Verification summary

| Check | Result | Evidence |
|---|---|---|
| Canonical defaults and catalogue parsing | Pass | `python3 scripts/verify-indonesia-localization.py` |
| Verifier syntax | Pass | `python3 -m py_compile scripts/verify-indonesia-localization.py` |
| Web Indonesian number/date examples | Static source present; runtime blocked | Node verifier cannot launch in this WSL/sandbox environment |
| Laravel config/unit/full tests | Blocked | PHP is not installed/on `PATH` |
| Customer-web typecheck/lint/build | Blocked | available Windows Node fails to launch; build/lint scripts are also mutating |
| Flutter analyze/test/build (3 apps) | Blocked | Flutter and Dart are unavailable |
| Git status/diff/history | Blocked | `.git` is empty; root is not a recognized repository |

The source verifier passes with warnings of 431 top-level web backlog units plus 733, 846, and 1,008 missing Flutter messages. Its scope is a guardrail, not a substitute for builds, tests, or flow regression. Recursive web coverage is materially lower than the top-level inventory; see the translation backlog.

## Regression summary

- Routing/authentication/checkout/notifications/settings tests and routes exist statically in Laravel, but none ran.
- Customer web contains no test/spec files; build, routing, authentication, checkout, notification, and settings behavior is unverified.
- Rider and seller include stale counter-template widget tests likely unrelated to their real `MyApp`; customer widget coverage is placeholder-level.
- Customer-app English mapping was repaired, but the Flutter suite could not validate it.
- No localization-induced API contract change was found by source review; this is not runtime certification.

## Unresolved issues and risk

Engineering risk: **High** — incomplete formatter/timezone adoption, known web architecture/auth concerns, stale test assets, no authoritative Git provenance, and an unexecuted build/test matrix.

Product risk: **High** — mostly English Indonesian catalogues, inconsistent Rp/date presentation, device-dependent Flutter time, and payment/map defaults that require separate product migrations.

## Release exit criteria

The freeze may be approved only after:

1. Representative backend/web/Flutter financial and date paths use the shared formatters.
2. Flutter display timestamps are explicitly converted to Jakarta or a documented system preference.
3. English fallback selection is exercised on every surface.
4. PHP, Node, and all three Flutter command matrices pass in the authoritative Git worktree.
5. Auth/routing/checkout/notifications/settings smoke tests pass.
6. Critical translation content is product-approved or an explicit launch exception is signed off.

Do not create `v1-localization` and do not begin OpenStreetMap migration from this state.
