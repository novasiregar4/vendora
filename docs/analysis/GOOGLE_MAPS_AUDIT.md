# Maps and geospatial audit

| Surface | Evidence | Purpose | Migration difficulty | Recommendation |
|---|---|---|---|---|
| Backend Blade | seller store and admin zone forms | Google Maps JavaScript selection/drawing | Medium | Isolate map-provider JS behind a form adapter |
| Backend | `DeliveryZoneService` | Haversine, radius, polygon/ray-cast, nearby stores | Low | Retain and test as provider-independent domain logic |
| Backend admin | Leaflet/OSM and `order-live-tracking.js` | tracking, OSRM routing fallback | Low-medium | Replace public routing/tile dependencies with operated services before scale |
| Customer web | Location components | Google JS loader, Places, forward/reverse geocode, zones | High | Introduce geocoding/search/map interfaces before provider cutover |
| Customer web | `TrackOrderModal` | Leaflet/OSM + public OSRM | Medium | Keep tracking renderer separate from address selection |
| Customer app | `lib/config/map_code.dart` | Google renderer + Places v1 + reverse geocode + address prefill | High | Decompose before Nominatim or OSM conversion |
| Seller app | store `map_screen.dart` | map/GPS/geocode to address coordinates | Medium | Add a location-picker contract |
| Rider app | Flutter Map and navigation service | OSM/ArcGIS rendering, Google Maps directions URLs | Medium | Decide navigation provider independently from tile renderer |

## API key and service concerns

Backend stores a Google map key in web settings. Customer app keeps a Places key in app-held configuration; customer web contains a hardcoded Thunderforest key and a Google tile endpoint; Android metadata keys are placeholder-backed in customer/rider. Rotate/restrict existing keys and move all secrets/configuration to environment or settings controls before release.

## Migration view

OpenStreetMap/Leaflet rendering is already present, so rendering migration is low-to-medium. Nominatim replacement is high in customer address selection because autocomplete, details, reverse geocoding, and address prefill are coupled. GeoJSON is medium: zones have boundary-like data but client rendering contracts remain provider-specific.
