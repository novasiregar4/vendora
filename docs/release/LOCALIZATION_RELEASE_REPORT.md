# Localization release report

Milestone: 1.0 — Localization Freeze  
Assessment date: 2026-07-25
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
- Repaired the verifier's stale customer-app root and made missing/invalid source catalogues report actionable failures instead of Python tracebacks.
- Routed a customer-web product-variant total and representative customer/rider/seller wallet transactions through their shared Indonesian currency formatters.
- Added a centralized WIB conversion helper to each Flutter localization adapter and applied it to representative customer/rider/seller transaction, notification, and relative-time displays.

## Repositories affected and files modified

This checkout now has a usable Git worktree at commit `b25c5dc` (`midtrans`). The worktree already contains a broad set of changes outside this repair, so the table below lists only the files touched by the 2026-07-25 repair and does not claim ownership of unrelated modifications.

| Unit | Freeze-review modifications |
|---|---|
| Laravel/backend | `public/assets/js/custom.js`, `ad-dashboard-admin.js`, `ad-dashboard-seller.js`, `admin-dashboard.js` |
| Customer web | Previous freeze paths plus `ProductVariantModal2.tsx` |
| Customer app | Previous `lib/config/global.dart`; now `indonesia_localization.dart` and wallet `transaction_card.dart` |
| Rider app | `indonesia_localization.dart`, notification list, and wallet transaction card |
| Seller app | `indonesia_localization.dart`, `time_utils.dart`, and wallet transaction history |
| Cross-repository | `scripts/verify-indonesia-localization.py`, localization/release documentation |

## Final code review findings

| Severity | Finding | Disposition |
|---|---|---|
| Blocker | Backend has at least 75 symbol-plus-`number_format` occurrences across 28 admin/seller/invoice/notification files, commonly producing `Rp1,234.56`. | Open; migrate by bounded UI group with rendered-output tests. |
| High | Backend presentation dates retain English/ISO patterns such as `M d, Y`, `Y-m-d H:i`, and 12-hour output. | Open; API timestamp contracts must remain unchanged. |
| High | Customer web still has raw currency rendering in returns/cancellations, cart items, and product detail components. | Product-variant modal repaired; broader conversion requires build/UI regression evidence. |
| High | Flutter timezone adoption remains incomplete. | A shared WIB conversion helper and representative customer/rider/seller consumers are present; remaining device-local/locale-less paths stay open. |
| High | Flutter wallet/transaction views contain remaining raw symbol concatenations. | Representative customer/rider/seller transaction paths repaired; campaign/subscription/order paths remain open. |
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
| Patch whitespace validation | Pass | `git diff --check` for the repair files |
| Web Indonesian number/date examples | Static source present; runtime blocked | Node verifier cannot launch in this WSL/sandbox environment |
| Laravel config/unit/full tests | Blocked | PHP is not installed/on `PATH` |
| Customer-web typecheck/lint/build | Blocked | Windows and bundled Node executables fail at the WSL bridge; build/lint scripts are also mutating |
| Flutter analyze/test/build (3 apps) | Blocked | Flutter and Dart are unavailable |
| Git history/diff | Available | `git rev-parse` and `git log -1` resolve commit `b25c5dc`; full status remains slow on this cross-filesystem worktree |

The source verifier passes with warnings of 431 top-level web backlog units plus 732, 846, and 1,008 missing Flutter messages. Its scope is a guardrail, not a substitute for builds, tests, or flow regression. Recursive web coverage is materially lower than the top-level inventory; see the translation backlog.

## Regression summary

- Routing/authentication/checkout/notifications/settings tests and routes exist statically in Laravel, but none ran.
- Customer web contains no test/spec files; build, routing, authentication, checkout, notification, and settings behavior is unverified.
- Rider and seller include stale counter-template widget tests likely unrelated to their real `MyApp`; customer widget coverage is placeholder-level.
- Customer-app English mapping was repaired, but the Flutter suite could not validate it.
- No localization-induced API contract change was found by source review; this is not runtime certification.

## Unresolved issues and risk

Engineering risk: **High** — formatter/timezone adoption is improved but incomplete; known web architecture/auth concerns, stale test assets, a broadly dirty worktree, and an unexecuted build/test matrix remain.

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
