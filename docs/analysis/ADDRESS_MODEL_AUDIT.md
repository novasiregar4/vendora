# Address model audit

## Current canonical shape

Customer addresses are flat records: address line 1/2, city, landmark, state, zipcode, country, country code, mobile, type, latitude, and longitude. Orders copy billing/shipping snapshots rather than retain a foreign-key address reference. Store and rider workflows use related but independently shaped location data.

## Delivery geometry

Delivery zones support center/radius and optional polygon boundary data. `DeliveryZoneService` verifies coordinates, uses a Haversine calculation, ray-cast polygon membership, nearby-store queries, and delivery availability decisions. This geometry is portable but needs regression tests before data-contract changes.

## Indonesia readiness

| Requirement | Current support | Complexity |
|---|---|---|
| Country/code/zip/coordinates | Generic fields exist | Low |
| Province/regency/city | Free-text state/city only | High |
| District/village | Missing | High |
| Administrative codes | Missing | High |
| Address-provider normalization | Google-centric client workflows | High |
| GeoJSON boundaries / Haversine | Partial geometry exists | Medium |

## Compatibility rule

Add normalized administrative fields and codes beside existing fields, backfill incrementally, and keep current serialized names until every web/mobile consumer has migrated. Do not replace free-text addresses or order snapshots in one release.
