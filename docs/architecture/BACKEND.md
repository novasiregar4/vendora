# Backend architecture

## Composition

`bootstrap/app.php` loads web/API middleware, aliases, exception handling, and route groups. The application uses MVC plus form requests, API resources/types, 69 services, policies, events/listeners, observers, jobs, and Blade admin/seller portals.

| Component | Count |
|---|---:|
| Controllers | 142 |
| Models | 99 |
| Services | 69 |
| API resources | 76 |
| Form requests | 107 |
| Enums | 101 |
| Events / listeners / observers / jobs | 34 / 21 / 8 / 4 |
| Policies / middleware | 32 / 14 |
| Migrations | 208 |

`AppServiceProvider` binds `CurrencyService`, applies a DB-configured timezone, configures Scramble API docs, registers observers, and defines a bulk-upload macro. `EventServiceProvider` connects authentication, cart, order, delivery, product, and withdrawal events to operational listeners.

## Key module boundaries

- Identity/RBAC: user, seller, delivery-boy auth, Sanctum, Spatie roles/permissions, policies.
- Commerce: catalog, variants, inventory, cart, promos, orders, returns, reviews, wishlists.
- Fulfilment: stores, zones, delivery boys, assignment/tracking, delivery time slots and pickup/return flows.
- Finance: payment controllers/services, wallet, transactions, commissions, settlements, subscriptions, POS.
- Engagement: FCM, app notifications, referrals, advertising, support.
- Operations: installer, system updates, bulk import, media and scheduled console commands.

## Operational notes

Queue default is database; Redis/SQS/Beanstalkd are configuration options. Media conversions can be queued. Jobs include notifications, image ZIP handling, advertising events, and system updates. Do not change order, cart, delivery, or payment services without tracing their emitted events and observers.
