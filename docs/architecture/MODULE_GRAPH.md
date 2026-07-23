# Module graph

| Module | Backend ownership | Clients | Coupling level |
|---|---|---|---|
| Settings/configuration | settings types/resources/services | all | High: runtime behavior depends on settings payload |
| Identity and authorization | auth controllers, Sanctum, policies, RBAC | all | High |
| Catalog | products, categories, brands, variants, media | customer web/app, seller | High |
| Cart and checkout | cart/order/promo services | customer web/app | Very high |
| Delivery | stores, zones, rider assignment/location | all | Very high |
| Payments/finance | gateway controllers, wallet, settlements | customer web/app, seller | Very high |
| Notifications | events, Firebase, in-app notifications | all | Medium-high |
| Ads/subscriptions/POS | specialised services and seller APIs | seller, web analytics | Medium |

### Change propagation

```mermaid
flowchart LR
  Address[Address or zone contract] --> Checkout
  Address --> StoreDiscovery
  Address --> RiderRoute
  Checkout --> Order
  Order --> Seller
  Order --> Rider
  Order --> Payment
  Payment --> Wallet
  Payment --> Webhook
```

Address, order, settings, and payment contracts have the broadest cross-surface impact. Extend these additively and use compatibility fields/versioning before removal or rename.
