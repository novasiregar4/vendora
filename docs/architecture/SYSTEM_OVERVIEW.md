# System overview

```mermaid
flowchart LR
  CW[Customer web / Next.js] --> API[Laravel API]
  CA[Customer Flutter app] --> API
  SA[Seller Flutter app] --> API
  RA[Rider Flutter app] --> API
  API --> DB[(SQL database)]
  API --> Cache[Redis / cache optional]
  API --> Queue[Database or queue backend]
  API --> Firebase[Firebase / FCM]
  API --> Payments[Gateway webhooks and APIs]
  CW --> Maps[Google Maps / Leaflet / OSRM]
  CA --> Maps
  SA --> Maps
  RA --> Maps
```

## Architectural style

The backend is a modular Laravel monolith. It owns identity, catalog, cart, checkout, orders, delivery, finance, settings, media, notifications, database migrations, and the API. Clients consume it directly rather than through a BFF.

The user-facing applications have intentionally separate codebases and state models. Backend settings are an important runtime control plane: clients retrieve currency, payments, map, Firebase, locale-adjacent, and operational configuration from it.

## Principal data flow

Customer selects a delivery address and store; delivery-zone logic determines availability; cart and checkout request are submitted to Laravel; a configured gateway/wallet/COD path settles payment; order events/observers update inventory and notifications; seller and rider applications consume role-specific order workflows; rider coordinates feed tracking and delivery completion.
