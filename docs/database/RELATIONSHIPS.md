# Relationships and persistence patterns

## Core relationships

- User relates to customer data and may be linked to seller or delivery-boy roles.
- Seller owns stores, statements, withdrawals, subscriptions, ads, and seller users.
- Store links to delivery zones through `store_zone`; products/variants are seller/store-serving catalogue data.
- Cart contains cart items and add-ons; order snapshots its item, financial, and address state.
- Order assigns a delivery boy and has payment transactions, promotions, audit entries, and item returns.
- Delivery zones are geometric records; delivery-boy locations are time-varying coordinates.
- Wallet has wallet transactions. Financial entries should be treated as append-only business records.

## Pivots and polymorphism

Known pivots include `store_zone`, `user_zone`, `seller_user`, category/product/featured-section associations, and addon/cart/order mappings. Spatie Media Library supplies a polymorphic `media` relation; `BulkUploadJob` has an explicit morph relationship. Inspect model methods and migration state before assuming referential behavior for any specific table.

## Integrity guidance

Use existing foreign-key/index conventions for additive data. For wide cross-surface changes, create optional columns/tables, dual-read/dual-write during transition, backfill, verify, then remove compatibility only in a later release.
