# Sprint 1 migration notes

## Deployment behavior

Fresh installations default to Indonesia, Bahasa Indonesia, `Asia/Jakarta`, IDR/Rp, and `+62`. Existing persisted system settings and saved user language preferences remain authoritative to preserve upstream and multi-country compatibility.

This sprint does not force-update existing `settings` rows. Operators who want an existing installation to switch must update the system settings explicitly after reviewing payment-provider currency support and historical display expectations.

## Before deployment

1. Back up configuration and the `settings` table.
2. Set the Laravel localization environment variables or confirm their packaged defaults.
3. Confirm the system setting values for timezone, currency, symbol, and phone country code.
4. Clear Laravel configuration/cache and rebuild web/mobile clients.
5. Exercise login/OTP, catalog, cart, checkout totals, refunds, wallets, seller earnings, rider earnings, notifications, and language persistence.

## Compatibility

No route, schema, API field, address, map, delivery, or payment workflow was intentionally changed. API dates and money payloads remain unchanged; only defaults and presentation fallbacks are localized.

Razorpay-specific INR validation remains unchanged because it is a payment-provider constraint, not display localization. Generic application and POS fallbacks now use the centralized currency code; explicit provider constraints must be migrated in a dedicated payment sprint.

## Translation coverage

Bahasa Indonesia is the default on every application surface. Existing untranslated vendor messages fall back to English rather than exposing raw keys. Complete editorial translation remains release content work and should be performed with product-approved terminology and placeholder review.

## Rollback

Restore the prior environment/system settings and rebuild clients. User language selections continue to work because all previously supported catalogues remain present.

## Milestone gate

Do not promote or tag this source distribution as `v1-localization` until the unresolved formatter/timezone findings are closed and the PHP, Node, and Flutter verification matrix passes in the authoritative Git worktree. OpenStreetMap work remains explicitly deferred.
