# Hyperlocal MVP — Google Maps Usage

> **NOTE:** No actual source code exists in this repository. The following is **inferred** from the customer-app README architecture description and the `googleMapsKey` configuration reference.

Google Maps is a critical component of the Hyperlocal platform, enabling location-based features across all apps (customer, rider, seller, and backend admin panel).

---

## Configuration

### Customer App
- **File:** `lib/config/constant.dart`
- **Key:** `googleMapsKey`
- The Google Maps API key is a global constant configured in one place

### Backend
- **File:** `.env` (not present in repo)
- **Key:** likely `GOOGLE_MAPS_API_KEY` or `MAPS_API_KEY`
- The backend uses the key for geocoding and delivery zone validation

---

## Integration Points

### 1. Address Management (Customer App)

```
Google Maps Geocoding API
    └─> User enters address text
    └─> Geocode to latitude/longitude
    └─> Saved to `addresses` table (lat, lng columns)
```

- Users add delivery addresses with auto-complete suggestions
- Addresses are geocoded to lat/lng for distance calculations
- Multiple saved addresses with "Home", "Work", "Other" labels

### 2. Delivery Zone Validation (Backend)

```
Google Maps Geometry / Distance Matrix API
    └─> User's delivery address (lat/lng)
    └─> Store's delivery zones (geo-fenced polygons)
    └─> Validate whether address falls within delivery zone
    └─> Calculate delivery distance & charge
```

- Each store defines one or more delivery zones as geofenced areas
- Before checkout, the system validates the user's address is within the store's delivery zone
- Distance-based delivery charges are calculated

### 3. Nearby Store Discovery (Backend + Customer App)

```
Google Maps Geocoding / Places API
    └─> User's current location (lat/lng)
    └─> SQL distance query on `stores` table
    └─> Sort by proximity, filter by delivery zone coverage
```

- Customer sees stores sorted by proximity when opening the app
- Filtered to only show stores that can deliver to the customer's location

### 4. Real-Time Order Tracking (Customer App + Rider App)

```
Google Maps JavaScript SDK (Web)
Google Maps Flutter Plugin (Mobile)
    └─> Rider's live location shared via WebSocket/polling
    └─> Marker rendered on map showing rider position
    └─> Route polyline from store to customer
```

- After an order is dispatched, the rider's location is tracked
- The customer sees the rider's real-time position on an interactive map
- Estimated arrival time calculated using Distance Matrix API

### 5. Rider Navigation (Rider App)

```
Google Maps Flutter Plugin (Navigation / Directions API)
    └─> Rider sees turn-by-turn navigation
    └──> Route from rider → store → customer
```

- Rider gets optimized routes for multi-stop deliveries
- Turn-by-turn navigation guidance
- Traffic-aware route optimization

### 6. Admin Panel (Web Backend)

```
Google Maps JavaScript SDK (Admin panel)
    └─> Visual delivery zone management
    └─> Draw geo-fences on the map
    └─> View store locations
    └─> Monitor active deliveries
```

- Admins can visually draw delivery zones on a map
- Store location management
- Live delivery monitoring dashboard

---

## APIs Used

| Google Maps API | Usage |
|---|---|
| **Geocoding API** | Convert addresses to lat/lng coordinates |
| **Reverse Geocoding API** | Get address from lat/lng |
| **Places API** | Address autocomplete suggestions |
| **Distance Matrix API** | Calculate delivery distance & ETA |
| **Directions API** | Turn-by-turn navigation for riders |
| **Maps JavaScript API** | Web frontend maps (admin, customer web) |
| **Maps SDK for Android/iOS** | Flutter mobile map rendering |
| **Maps SDK for Flutter** (google_maps_flutter) | Cross-platform map widget |

---

## Required Configuration

To run the platform, the following must be configured:

| Variable | Location | Purpose |
|---|---|---|
| `googleMapsKey` | `customer-app/lib/config/constant.dart` | Customer mobile app maps |
| `GOOGLE_MAPS_API_KEY` | Backend `.env` | Backend geocoding & zone validation |
| `GOOGLE_MAPS_API_KEY` | `web/.env.local` | Web frontend maps |
| `google-services.json` | `customer-app/android/app/` | Android Firebase + Maps config |
| `GoogleService-Info.plist` | `customer-app/ios/Runner/` | iOS Firebase + Maps config |

---

## Platform-Specific Implementation Notes

### Flutter (Customer App)
- Uses `google_maps_flutter` plugin for map rendering
- BLoC state management for map location state
- Hive local storage for cached location data
- Real-time location updates with permission handling

### Next.js (Web)
- Uses `@react-google-maps/api` or Google Maps JavaScript API loading
- Admin delivery zone management UI
- Customer order tracking with rider marker

### Laravel (Backend)
- Uses Google Maps Geocoding API client (via Guzzle or SDK)
- Delivery zone polygon containment checks
- Distance calculations with haversine/Spherical Law of Cosines
