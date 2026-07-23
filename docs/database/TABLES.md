# Table groups

| Group | Representative tables |
|---|---|
| Framework/identity | users, password reset tokens, sessions, jobs, failed jobs, cache, personal access tokens, roles, permissions |
| Sellers and stores | sellers, stores, seller users, store zones, store time slots, seller statements, seller withdrawals |
| Catalog | categories, brands, products, product variants, attributes, product FAQs, add-ons, media |
| Cart and orders | carts, cart items, cart item add-ons, orders, order items, payment transactions, promo lines, audit logs, item returns |
| Delivery | delivery zones, delivery boys, delivery-boy locations, assignments, earnings, referrals, cash collections, return pickups |
| Customer/engagement | addresses, wishlists/items, reviews, promos, banners, featured sections, support tickets, notifications, FCM tokens |
| Finance/growth | wallets, wallet transactions, subscriptions, plans, ad wallets/campaigns/events/stats, POS payments/refunds |
| Operations | settings, bulk upload jobs, command logs, system updates |

Representative source migrations: addresses (`2025_05_06_061530_create_addresses_table.php`), zones (`2025_05_05_122900_create_delivery_zones_table.php`), stores (`2025_05_05_122902_create_stores_table.php`), orders (`2025_05_06_055951_create_orders_table.php`), and payment transactions (`2025_09_08_091650_create_order_payment_transactions_table.php`).

This is a navigation map, not a substitute for the active database schema.
