# API map

## Route surfaces

The runtime Laravel route list contains 935 routes: 304 API, 332 admin, 230 seller, and 69 other web/installer/operational routes. Raw route-file statement counts differ because groups, macros, and generated resource routes expand at runtime.

| Audience | Route source | Auth pattern |
|---|---|---|
| Customer/public API | `routes/api.php` | public auth/settings/catalog plus Sanctum-protected customer routes |
| Seller API | `routes/seller-api.php` | seller token/validation middleware and permissions |
| Rider API | `routes/delivery-boy-api.php` | Sanctum plus verified/active rider middleware |
| Admin portal | `routes/admin-route.php` | session auth, admin validation, permissions and operational guards |
| Seller portal | `routes/seller-route.php` | seller query token and validation |
| Payment/browser/installer | `routes/web.php`, `installer.php` | mixed |

## Functional groups

Customer API exposes auth/OTP/social login, settings, profile, addresses, notifications, orders, cart sync, promos, wallets, wishlists, catalog, zones, reviews, referrals, and payments. Seller covers dashboard/catalog/stores/orders/wallet/withdrawal/roles/subscriptions/ads/POS. Rider covers auth, location, assignment, orders/returns, wallet, earnings, cash collection, feedback, and notifications.

## Contract conventions

`ApiResponseType` is the primary JSON envelope: `success`, `message`, and `data`, with defined pagination shape. Versioning is route/contract evolution rather than a visible `/v1` namespace. Form Requests centralize much validation; callers must not rely on client-only validation.

## Safety review items

Verify middleware on all payment refunds, test FCM routes, and operational web routes before deployment. Preserve response keys and optionality for all Flutter and web clients when extending APIs.
