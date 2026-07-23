# Database overview

The backend has 208 migrations with 120 `Schema::create` declarations. It models identity/RBAC, catalog, stores/sellers, carts/orders/returns, delivery/rider tracking, wallets/payments/subscriptions, marketing/referrals, notifications/media, ads/POS/support, and operational Laravel tables.

Migration metadata includes 135 `foreignId`, 74 explicit foreign-key, 76 unique, and 89 index declarations. The exact deployed schema must be confirmed with the migration table and a schema dump in the target environment; migration history alone can include altered/dropped tables.

## Critical data ownership

- `users` is identity; roles/permissions are Spatie-managed.
- `sellers`, `stores`, `delivery_boys`, `delivery_zones`, and locations own fulfilment domain data.
- `products`, variants, add-ons, categories, brands, inventory and media own catalogue.
- `carts`, `cart_items`, `orders`, `order_items`, returns, audit logs and promos own commerce history.
- Wallets, transactions, payment transactions, statements, withdrawals, and subscriptions own financial history.

Never alter payment/order/address migrations without a forward-only data migration and rollback plan.
