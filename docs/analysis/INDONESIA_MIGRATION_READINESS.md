# Indonesia migration readiness

> Historical readiness assessment. Indonesia-first localization defaults were implemented in Sprint 1; use `docs/localization/VERIFICATION_REPORT.md` for current status. Maps, payments, and address migration remain outside Sprint 1.

## Assessment

| Capability | Complexity | Current position | Prerequisite |
|---|---|---|---|
| Bahasa Indonesia | Medium | no `id` resources in any surface | translation governance and generated Flutter l10n updates |
| IDR / Rp | Low-medium backend; medium-high cross-client | country seed exists; formatting is fragmented | canonical money formatting and gateway amount validation |
| Asia/Jakarta | Low-medium | system settings can carry timezone; code defaults are India/UTC/en in places | persisted setting migration and date-time tests |
| OpenStreetMap / Leaflet | Low-medium | active in backend/web tracking and rider rendering | service/tile operational plan |
| Nominatim | High customer; medium elsewhere | no integration, Google address flows coupled | geocoding/autocomplete abstraction, rate/cache policy |
| Midtrans / Xendit | High | absent; current finance dispatch coupled to controllers | provider interface, webhook/idempotency/refund contract |
| Indonesian address hierarchy | High | flat strings only | additive schema/API/client rollout and data strategy |
| Haversine | Low | implemented in delivery-zone domain | characterize calculations/unit tests |
| GeoJSON | Medium | polygon-like boundaries exist | canonical coordinate/order/schema convention |

## Recommended migration order

1. Close critical operational/security and verification gaps.
2. Add currency/date/locale formatting adapters and Indonesian translation support without changing address or payment contracts.
3. Define additive Indonesian administrative address model and compatibility serialization.
4. Decouple geocoding/map UI and adopt provider-specific adapters.
5. Decouple payment providers, then introduce one Indonesia gateway with full sandbox/webhook/refund testing.
6. Cut defaults to IDR/Asia/Jakarta only after data and client migration evidence exists.

No payment, maps, address, delivery, business logic, routing, schema, or API contract should be changed merely to add Bahasa/IDR formatting. Those larger migrations require their own approved scope.
