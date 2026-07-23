# Dependency graph

```mermaid
flowchart TD
  Settings[Backend settings API] --> CW[Customer web]
  Settings --> CA[Customer app]
  Settings --> SA[Seller app]
  Settings --> RA[Rider app]
  CW --> CustomerAPI[Customer API]
  CA --> CustomerAPI
  SA --> SellerAPI[Seller API]
  RA --> RiderAPI[Rider API]
  CustomerAPI --> Commerce[Catalog, cart, orders, wallet]
  SellerAPI --> Commerce
  RiderAPI --> Fulfilment[Delivery zones, assignment, tracking]
  Commerce --> Finance[Payments, settlements, subscriptions]
  Commerce --> Events[Events, listeners, observers]
  Fulfilment --> Events
  Events --> Notifications[FCM, mail, database notifications]
```

## Internal dependency rules inferred from source

- Controllers frequently call services; services use models and, in finance, sometimes call payment controllers directly.
- Models use Eloquent relationships and selected models implement Spatie media support.
- Events and observers make order, inventory, notification, and seller workflows non-local.
- Clients should share only backend API contracts; their UI implementations and state management are not shared.

## External dependency hot spots

Google Maps/Places, Firebase, payment gateways, OSRM/tiles, SMTP/SMS, object storage, queue/cache infrastructure, and the licensing endpoint have operational failure modes beyond application code.
