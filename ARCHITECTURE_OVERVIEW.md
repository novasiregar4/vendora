# Hyperlocal MVP — Architecture Overview (Source-Based)

> **This document is generated from actual source code analysis.** All file counts, dependencies, table schemas, and class names are derived from the codebase itself — not README documentation.

---

## 1. Project Identity

- **Name:** Hyperlocal Multivendor
- **Version:** 1.0.0 (Backend), 2.0.0+12 (Seller App)
- **Business Domain:** Multi-vendor hyperlocal e-commerce (India-focused)
- **Time Zone:** `Asia/Kolkata`
- **Backend Stack:** Laravel 12 + PHP 8.2
- **Web Stack:** Next.js 16 (Pages Router, CSR mode)
- **Mobile Stack:** Flutter 3.7+ / 3.9+ (Customer, Seller, Rider)

---

## 2. Repository Structure (Actual)

```
hyperlocal-mvp/
│
├── backend/                          # Laravel 12 PHP Backend
│   ├── app/
│   │   ├── Console/Commands/         # 5+ artisan commands
│   │   ├── Enums/                    # 60+ enum classes
│   │   ├── Events/                   # Event-driven architecture (Auth, Cart, Order, Product...)
│   │   ├── Exceptions/               # Custom exceptions
│   │   ├── Http/
│   │   │   ├── Controllers/          # 145+ controllers
│   │   │   │   ├── Admin/            # Admin panel controllers (50+)
│   │   │   │   ├── Api/              # Public API controllers
│   │   │   │   │   ├── DeliveryBoy/  # Rider/delivery endpoints
│   │   │   │   │   ├── Product/      # Product catalog
│   │   │   │   │   ├── Seller/       # Seller management
│   │   │   │   │   └── User/         # Auth, profile, cart, orders
│   │   │   │   ├── Payments/         # Stripe, Razorpay, Flutterwave
│   │   │   │   └── Seller/           # Seller dashboard
│   │   │   ├── Middleware/           # Custom middleware
│   │   │   ├── Requests/             # Form validation requests (100+)
│   │   │   └── Resources/            # API resource transformers
│   │   ├── Models/                   # 87 Eloquent models
│   │   └── Services/                 # 60+ service classes
│   ├── config/                       # Laravel config files (app, database, installer, etc.)
│   ├── database/
│   │   ├── factories/                # Model factories
│   │   ├── migrations/               # 208 migration files
│   │   └── seeders/                  # Database seeders
│   ├── resources/
│   │   ├── lang/                     # Localization (de, en, es, fr, zh)
│   │   ├── views/                    # Blade templates
│   │   │   ├── admin/                # Admin panel views
│   │   │   └── seller/               # Seller portal views
│   ├── routes/
│   │   ├── api.php                   # Public + authenticated user API
│   │   ├── admin-route.php           # Admin panel routes
│   │   ├── seller-api.php            # Seller REST API
│   │   ├── seller-route.php          # Seller web routes
│   │   ├── delivery-boy-api.php      # Delivery partner API
│   │   ├── web.php                   # Web frontend routes (login, payments)
│   │   ├── console.php               # Artisan CLI routes
│   │   └── installer.php             # Installation wizard
│   └── tests/                        # Pest + PHPUnit tests
│
├── web/                              # Next.js 16 Web Frontend
│   ├── src/
│   │   ├── components/               # 100+ React components
│   │   │   ├── Cards/                # Product, Store, Order, Review cards
│   │   │   ├── Cart/                 # Cart stepper, address, promo, wallet
│   │   │   ├── Functional/           # Search, auth buttons, infinite scroll
│   │   │   ├── Location/             # Google Maps, Leaflet, autocomplete
│   │   │   ├── Modals/               # 30+ modal dialogs
│   │   │   ├── PaymentGateway/       # Stripe, Razorpay, Paystack, Flutterwave, BankTransfer
│   │   │   ├── Products/             # Product detail, filters
│   │   │   ├── Skeletons/            # 15+ skeleton loaders
│   │   │   └── Tables/               # Transaction tables
│   │   ├── config/                   # Constants, fonts, SEO, site config
│   │   ├── contexts/                 # React contexts (SettingsContext)
│   │   ├── guards/                   # Auth guard, withAuth HOC
│   │   ├── helpers/                  # Auth, events, SEO, validators
│   │   ├── hooks/                    # useDebouncedValue, useInfiniteData, etc.
│   │   ├── layouts/                  # UserLayout, default layout
│   │   ├── lib/
│   │   │   ├── redux/                # Redux store + slices
│   │   │   │   ├── slices/           # auth, cart, checkout, offlineCart, recentlyViewed, search
│   │   │   └── firebase.ts           # Firebase config
│   │   ├── pages/                    # 30+ page routes
│   │   ├── routes/                   # API route definitions, interceptors
│   │   ├── services/                 # ProductDetail, adTracking, homePage services
│   │   ├── stores/                   # Zustand-like stores (maintenanceStore)
│   │   ├── styles/                   # Global + custom CSS
│   │   ├── types/                    # TypeScript types + API response types
│   │   └── views/                    # Page-level view components (Cart, Orders, Wishlist, Home)
│   ├── public/                       # Static assets, locales, icons, sitemap
│   └── [config files]                # next.config.ts, tailwind.config.ts, etc.
│
├── customer-app/                     # Flutter Customer App (v1.0.0)
│   ├── lib/
│   │   ├── bloc/                     # 7 global blocs (cart, device_sync, language, settings, theme, user)
│   │   ├── config/                   # Constants, API routes, payment config
│   │   ├── models/                   # Data models
│   │   ├── screens/                  # Feature screens (each with own bloc)
│   │   ├── services/                 # API, storage, external services
│   │   └── utils/                    # Shared widgets, helpers
│   ├── test/                         # Dart test files
│   ├── ios/                          # iOS native config
│   ├── android/                      # Android native config
│   └── pubspec.yaml                  # Flutter dependencies
│
├── seller-app/                       # Flutter Seller App (v2.0.0+12)
│   ├── lib/
│   │   ├── bloc/                     # Global blocs (connectivity, language, pagination, settings, theme)
│   │   ├── config/                   # App configuration
│   │   ├── generated/                # Generated code
│   │   ├── l10n/                     # Localization
│   │   ├── router/                   # GoRouter routing
│   │   └── screen/                   # Feature screens
│   │       ├── auth/                 # Login, OTP, registration
│   │       ├── dashboard/            # Seller dashboard
│   │       ├── home_page/            # Main home screen
│   │       └── more_page/            # Attributes, brands, campaigns, orders, products, earnings
│   ├── android/                      # Android native
│   ├── ios/                          # iOS native
│   ├── web/                          # Web deploy
│   └── pubspec.yaml                  # Flutter dependencies
│
└── rider-app/                        # Flutter Rider/Delivery App
    ├── lib/
    │   ├── config/                   # Theme, localization blocs
    │   ├── generated/                # Generated code
    │   ├── l10n/                     # Localization
    │   ├── router/                   # GoRouter routing
    │   └── screens/
    │       ├── auth/                 # Auth screen with bloc/model/repo/view
    │       ├── dashboard/            # Dashboard with notifications, ratings
    │       ├── delivery_zones/       # Delivery zone management
    │       └── feed_page/            # Accept order, available orders, my orders blocs
    ├── android/                      # Android native
    ├── ios/                          # iOS native
    ├── web/                          # Web deploy
    └── pubspec.yaml                  # Flutter dependencies
```

---

## 3. Backend Architecture (Laravel 12)

### 3.1 Technology Stack (from composer.json)

| Package | Version | Purpose |
|---|---|---|
| PHP | ^8.2 | Runtime |
| laravel/framework | ^12.0 | Web framework |
| laravel/sanctum | ^4.0 | API token auth |
| spatie/laravel-permission | ^6.18 | RBAC (roles/permissions) |
| spatie/laravel-medialibrary | ^11.12 | Media/image management |
| kreait/firebase-php | ^7.22 | Firebase Auth + FCM |
| kreait/laravel-firebase | ^6.1 | Laravel Firebase bridge |
| razorpay/razorpay | ^2.9 | Razorpay payments |
| stripe/stripe-php | ^17.6 | Stripe payments |
| guzzlehttp/guzzle | ^7.9 | HTTP client (Paystack, Flutterwave, etc.) |
| propaganistas/laravel-phone | ^6.0 | Phone validation |
| dedoc/scramble | ^0.13 | API documentation generator |
| archtechx/enums | ^1.1 | Enhanced enum support |

### 3.2 Database Schema (from 208 migration files)

The database has **~65 tables** covering:

**Core Tables:**
| Table | Key Fields |
|---|---|
| `users` | id, name, email, password, email_verified_at, remember_token |
| `password_reset_tokens` | email, token |
| `sessions` | user_id, ip_address, user_agent, payload, last_activity |

**E-commerce Tables:**
| Table | Key Fields |
|---|---|
| `categories` | id, name, slug, parent_id (self-referencing), status, sort_order |
| `brands` | id, name, slug, logo, status |
| `products` | id, uuid, seller_id, category_id, brand_id, type (physical/digital), indicator (veg/non_veg), status (active/draft), minimum_order_quantity, soft_deletes |
| `product_variants` | id, product_id, title, sku, price, stock |
| `product_conditions` | id, name, description |
| `product_faqs` | id, product_id, question, answer |
| `stores` | id, seller_id, delivery_zone_id, name, slug, latitude, longitude, address, contact, bank details, currency_code, verification_status, fulfillment_type (hyperlocal), soft_deletes |
| `sellers` | id, user_id, address, lat/long, verification_status, visibility_status, business documents, soft_deletes |
| `delivery_zones` | id, name, coordinates, delivery_charge, estimated_time |
| `delivery_boys` | id, user_id, vehicle_type, verification_status, soft_deletes |
| `delivery_boy_locations` | id, delivery_boy_id, latitude, longitude, updated_at |
| `delivery_time_slots` | id, store_id, day, start_time, end_time |
| `orders` | id, uuid, user_id, slug, payment_method, payment_status, fulfillment_type, delivery_boy_id, financial breakdown (subtotal, delivery_charge, promo_discount, total_payable, final_total), billing/shipping address |
| `order_items` | id, order_id, product_id, variant_id, unit_price, quantity, total_price, seller_earning, commission |
| `order_payment_transactions` | id, order_id, payment_method, transaction_id, amount, status |
| `order_promo_lines` | id, order_id, promo_id, discount_amount |
| `order_audit_logs` | id, order_id, action, actor_type, actor_id, metadata |
| `order_item_returns` | id, order_item_id, reason, status, pickup_status |
| `carts` | id, user_id, store_id |
| `cart_items` | id, cart_id, product_id, variant_id, quantity, attachments |
| `cart_item_addons` | id, cart_item_id, addon_item_id, quantity, price |

**Payment & Wallet Tables:**
| Table | Key Fields |
|---|---|
| `wallets` | id, user_id, balance |
| `wallet_transactions` | id, wallet_id, type (credit/debit), amount, reference_type, reference_id, description |
| `seller_statements` | id, seller_id, type, amount, reference |
| `seller_withdrawal_requests` | id, seller_id, amount, status |

**Marketing & Engagement Tables:**
| Table | Key Fields |
|---|---|
| `promos` | id, code, discount_type, discount_value, min_order_amount, usage_limit, valid_from, valid_until |
| `reviews` | id, user_id, reviewable_type, reviewable_id, rating, comment, images |
| `wishlists` | id, user_id, name, is_default |
| `wishlist_items` | id, wishlist_id, product_id |
| `banners` | id, title, image, link, position, type, status |
| `featured_sections` | id, title, type, style, sort_order |
| `ad_campaigns` | id, title, budget, status, placement |
| `ad_campaign_stats` | id, campaign_id, impressions, clicks, spend |
| `gift_cards` | id, code, balance, expires_at |

**Admin & System Tables:**
| Table | Key Fields |
|---|---|
| `settings` | id, key, value |
| `app_notifications` | id, title, message, target_type, audience_type |
| `app_notification_user_map` | id, notification_id, user_id, read_at |
| `support_tickets` | id, user_id, subject, status |
| `support_ticket_messages` | id, ticket_id, message, user_id |
| `bulk_upload_jobs` | id, seller_id, file_path, status, operation |
| `subscription_plans` | id, name, price, duration, features |
| `seller_subscriptions` | id, seller_id, plan_id, starts_at, ends_at, status |
| `seller_subscription_snapshots` | id, subscription_id, snapshot_data |
| `seller_subscription_usages` | id, subscription_id, feature, usage_count, limit |
| `command_run_logs` | id, command, status, trigger, output |
| `system_updates` | id, version, release_date, installed |

### 3.3 Enums (60+) — Source-Based

| Category | Enums |
|---|---|
| **Product** | `ProductTypeEnum` (physical/digital), `ProductStatusEnum` (active/draft), `ProductIndicatorEnum` (veg/non_veg), `ProductAttachmentModeEnum`, `ProductFilterEnum`, `ProductImageFitEnum`, `ProductVideoTypeEnum`, `ProductVarificationStatusEnum` |
| **Order** | `OrderStatusEnum`, `OrderItemStatusEnum`, `OrderDeliveryTypeEnum`, `OrderCreatedByEnum`, `OrderItemReturnStatusEnum`, `OrderItemReturnPickupStatusEnum`, `OrderReturnActorEnum` |
| **Payment** | `PaymentStatusEnum`, `PaymentModeEnum`, `PaymentTypeEnum`, `StripeCurrencyCodeEnum`, `RazorpayCurrencyCodeEnum`, `PaystackCurrencyCodeEnum`, `FlutterwaveCurrencyCodeEnum` |
| **Seller** | `SellerVerificationStatusEnum`, `SellerSettlementStatusEnum`, `SellerSettlementTypeEnum`, `SellerVisibilityStatusEnum`, `SellerWithdrawalStatusEnum` |
| **Delivery** | `DeliveryBoyAssignmentStatusEnum`, `DeliveryBoyAssignmentTypeEnum`, `DeliveryBoyVehicleTypeEnum`, `DeliveryBoyVerificationStatusEnum`, `EarningPaymentStatusEnum` |
| **Promo** | `PromoDiscountTypeEnum` (percentage/fixed), `PromoModeEnum`, `PromoStatusEnum` |
| **Banner** | `BannerPositionEnum`, `BannerTypeEnum`, `BannerVisibilityStatusEnum` |
| **Featured** | `FeaturedSectionTypeEnum`, `FeaturedSectionStyleEnum` |
| **Ads** | `AdCampaignStatusEnum`, `AdEventTypeEnum`, `AdPlacementEnum`, `AdsDisableBehaviorEnum` |
| **System** | `ActiveInactiveStatusEnum`, `AddressTypeEnum`, `GuardNameEnum`, `DefaultSystemRolesEnum`, `DeviceTypeEnum`, `NotificationTypeEnum` |

### 3.4 Service Layer (60+ Classes)

**Core Business Services:**
`OrderService`, `CartService`, `ProductService`, `CategoryService`, `BrandService`, `StoreService`, `SellerService`, `DeliveryBoyService`, `PaymentService`, `WalletService`, `WithdrawalService`

**Infrastructure Services:**
`FirebaseService`, `OtpService`, `SmsService`, `SocialAuthService`, `SettingService`, `NotificationService`, `DeviceTokenService`, `SpatieMediaService`, `LicenseValidator`

**Admin Services:**
`DashboardService`, `CustomerService`, `BannerService`, `BadgeService`, `PromoService`, `AdCampaignService`, `AdServingService`, `AdWalletService`

**Specialized Services:**
`BulkUploadJobService`, `BrandBulkImportService`, `ProductVisibilityInspector`, `ZonePreviewService`, `OrderEscalationService`, `ReturnPickupService`, `ReturnRequestService`, `PickupService`, `DispatchService`, `StockService`

---

## 4. Web Frontend (Next.js 16 — Pages Router)

### 4.1 Config File Analysis

| File | Key Settings |
|---|---|
| `next.config.ts` | PWA enabled (`@ducanh2912/next-pwa`), CSR mode (SSR disabled), trailingSlash, image optimization (AVIF/WebP), security headers (CSP, HSTS, X-Frame-Options), console log removal in production |
| `tailwind.config.ts` | Tailwind CSS v4 + HeroUI theme integration |
| `tsconfig.json` | TypeScript strict mode |
| `.env` | `NEXT_PUBLIC_SSR=false`, `NEXT_PUBLIC_ADMIN_PANEL_URL`, `NEXT_PUBLIC_SITE_URL` (for SEO) |

### 4.2 Page Routes (30+)

| Route | Component | Features |
|---|---|---|
| `/` | Home | Categories, brands, stores, featured sections, recently viewed, app download |
| `/products/[slug]` | Product Detail | Image carousel, variants, FAQs, reviews, seller info, similar products |
| `/products/search` | Search | Full-text search, filters (category, brand, price, attribute, color) |
| `/categories/[slug]` | Category | Subcategories, product grid, sidebar filters |
| `/brands/[slug]` | Brand | Brand page with products |
| `/stores/[slug]` | Store | Store profile, products by store, delivery zone info |
| `/cart` | Cart | Cart items, promo codes, wallet, tips, express delivery, attachments |
| `/checkout` | Checkout | Address selection, payment method, order summary |
| `/my-account` | Dashboard | Order history, addresses, wishlists, wallet, referrals, notifications |
| `/my-account/orders/[slug]` | Order Detail | Timeline, items, delivery tracking, returns |
| `/seller-register` | Registration | Seller signup form |
| `/forgot-password` | Password | Password recovery |
| `/shopping-list` | Wishlist | Saved items |
| `/about-us`, `/faqs`, `/privacy-policy`, `/terms-and-conditions`, `/shipping-policy`, `/return-refund-policy` | Static | Informational pages |

### 4.3 State Management

```
Redux Store (@reduxjs/toolkit)
├── authSlice          # Authentication state, user profile
├── cartSlice          # Server-synced cart
├── offlineCartSlice   # Local cart when offline (redux-persist)
├── checkoutSlice      # Checkout flow state
├── recentlyViewedSlice # Recently viewed products
└── searchSlice        # Search history, results
```

### 4.4 Data Fetching

- **SWR** (`swr`): Client-side data fetching with caching and revalidation
- **Axios** (`axios`): HTTP client with interceptors (auth headers, error handling)
- **Redux Persist** (`redux-persist`): Cart persistence across sessions

### 4.5 Map Strategy

The web app supports **two map providers**:
1. **Google Maps** (`@react-google-maps/api`): Primary provider with autocomplete, zone drawing, tracking
2. **OpenStreetMap / Leaflet** (`leaflet`, `react-leaflet`): Fallback/open-source alternative for tracking view

### 4.6 Payment Gateways (Web)

| Component | Gateway |
|---|---|
| `Stripe.tsx` | Stripe Elements / Checkout |
| `RazorPay.tsx` | Razorpay Checkout |
| `Paystack.tsx` | Paystack Inline |
| `FlutterwavePayment.tsx` | Flutterwave Inline |
| `BankTransfer.tsx` | Manual bank transfer |

---

## 5. Customer Mobile App (Flutter)

### 5.1 Dependencies (from pubspec.yaml)

| Category | Packages |
|---|---|
| **State** | `flutter_bloc`, `equatable`, `get_it`, `freezed_annotation` |
| **Networking** | `dio`, `http` |
| **Storage** | `hive_flutter`, `hive`, `shared_preferences` |
| **Maps** | `google_maps_flutter`, `google_places_flutter`, `flutter_map` (OpenStreetMap), `geolocator`, `geocoding`, `latlong2` |
| **Payments** | `razorpay_flutter`, `flutter_stripe`, `pay_with_paystack` |
| **Auth** | `firebase_auth`, `firebase_core` |
| **Notifications** | `firebase_messaging` |
| **UI** | `flutter_screenutil`, `shimmer`, `cached_network_image`, `lottie`, `photo_view`, `youtube_player_flutter` |
| **Other** | `permission_handler`, `connectivity_plus`, `intl`, `image_picker`, `video_player`, `app_links`, `speech_to_text`, `sms_autofill` |

### 5.2 BLoC Architecture

```
Global Blocs (lib/bloc/):
├── cart_state_bloc      # Cart state management
├── device_sync_bloc     # Device data synchronization
├── language_bloc        # Language switching (i18n)
├── settings_bloc        # App settings
├── theme_bloc           # Dark/light mode
├── user_cart_bloc       # Server-synced cart operations
└── user_details_bloc    # User profile state

Feature Screens (each has own BLoC):
├── Home
│   ├── Store listing (nearby)
│   ├── Category browsing
│   └── Product search
├── Product Detail
│   ├── Image carousel
│   ├── Variant selection
│   ├── FAQs
│   └── Reviews
├── Cart
│   ├── Hybrid sync (Hive local + API remote)
│   ├── Attachment support (prescriptions)
│   └── Promo code validation
├── Checkout
│   ├── Address management
│   ├── Payment gateway selection
│   └── Order placement
├── Orders
│   ├── Order history
│   ├── Real-time tracking (maps)
│   └── Returns
├── Wallet
│   ├── Balance
│   ├── Top-up
│   └── Transaction history
└── Profile
    ├── Account settings
    ├── Addresses
    └── Wishlist
```

### 5.3 Hybrid Cart Sync Strategy

```
┌─────────────────────────────────────────────┐
│  Unauthenticated User                        │
│  ┌──────────────────┐                        │
│  │  Hive Local Cart  │  Offline-first        │
│  │  (guest mode)     │  Persisted across     │
│  └──────────────────┘  restarts              │
│                                              │
│  User Logs In ──> Sync triggered             │
│       │                                      │
│       ▼                                      │
│  ┌──────────────────┐     ┌──────────────┐   │
│  │  Hive Local Cart ├────>│ API Server   │   │
│  │  cleared after    │  │  Cart (MySQL) │   │
│  │  sync             │     └──────────────┘   │
│  └──────────────────┘                        │
│                                              │
│  Authenticated User                           │
│  ┌──────────────────┐     ┌──────────────┐   │
│  │  Hive (offline   │<───>│ API Server   │   │
│  │  cache)          │     │  Cart        │   │
│  └──────────────────┘     └──────────────┘   │
└─────────────────────────────────────────────┘
```

---

## 6. Seller App (Flutter v2.0.0+12)

### 6.1 Dependencies

| Category | Packages |
|---|---|
| **State** | `flutter_bloc`, `equatable` |
| **Storage** | `hive` |
| **Networking** | `dio` |
| **Navigation** | `go_router` |
| **Maps** | `google_maps_flutter`, `geolocator` |
| **Auth** | `firebase_auth`, `firebase_core` |
| **Notifications** | `firebase_messaging` |
| **UI** | `flutter_svg`, `fl_chart`, `flutter_quill` (rich text), `cached_network_image`, `audioplayers` |
| **Web** | `flutter_inappwebview` |

### 6.2 Feature Modules

| Module | Features |
|---|---|
| **Auth** | Login, phone OTP, forget password, user verification |
| **Dashboard** | Sales stats, order counts, earning summaries, fl_chart visualizations |
| **Home Page** | Quick actions, recent orders, notifications |
| **Products** | CRUD, variants, inventory, bulk upload, rich text descriptions (flutter_quill) |
| **Orders** | View, accept, process, cancel items, OTP verification for pickup |
| **Attributes** | Manage product attributes and attribute values |
| **Brands** | View brand catalog |
| **Campaigns** | Promotional campaigns and ad management |
| **Earnings** | Commission dashboard, settled/unsettled history |
| **Store Profile** | Store settings, delivery zones, business hours |
| **Wallet** | Balance, withdrawal requests, transaction history |

---

## 7. Rider App (Flutter)

### 7.1 Dependencies

| Category | Packages |
|---|---|
| **State** | `flutter_bloc`, `equatable`, `get_it` |
| **Storage** | `hive_flutter` |
| **Networking** | `dio` |
| **Navigation** | `go_router` |
| **Maps** | `flutter_map` (OpenStreetMap), `location`, `geolocator`, `latlong2`, `flutter_polyline_points` |
| **Auth** | `firebase_auth`, `firebase_core` |
| **Notifications** | `firebase_messaging`, `flutter_local_notifications` |
| **UI** | `flutter_screenutil`, `fl_chart`, `lottie`, `flutter_animate`, `cached_network_image`, `animated_toggle_switch`, `flutter_svg` |

### 7.2 Feature Modules

| Module | Features |
|---|---|
| **Auth** | Login, phone OTP, registration |
| **Dashboard** | Notifications, ratings |
| **Feed Page** | Available orders, accept order, my orders (with dedicated blocs) |
| **Delivery Zones** | Zone assignment and management |
| **Wallet / Pockets** | Earnings, cash collection, withdrawal |
| **Gigs** | Additional earning opportunities |
| **Profile** | Settings, verification documents |
| **Maps** | OpenStreetMap-based tracking (not Google Maps) with polyline routing |

### 7.3 Rider Workflow

```
Status: Inactive
┌─────────────────┐
│  Dashboard:      │
│  - Statistics    │
│  - Earnings      │
│  - Performance   │
└────────┬────────┘
         │ Toggle Active
         ▼
Status: Active
┌─────────────────────────────────────┐
│  Feed Tab:                         │
│  ├── Available Orders (map view)   │
│  │   └── Accept Order              │
│  └── My Orders (active deliveries) │
│       ├── Navigate to Store        │
│       ├── Pick Up (OTP verify)     │
│       └── Navigate to Customer     │
│           └── Mark Delivered       │
├─────────────────────────────────────┤
│  Gigs Tab                          │
├─────────────────────────────────────┤
│  Pockets Tab (Wallet)              │
├─────────────────────────────────────┤
│  More Tab (Settings)               │
└─────────────────────────────────────┘
```

---

## 8. Payment Architecture

### 8.1 Gateway Support by Platform

| Gateway | Backend (Laravel) | Web (Next.js) | Customer App (Flutter) |
|---|---|---|---|
| Stripe | ✅ `StripeController` + `stripe/stripe-php` | ✅ `Stripe.tsx` | ✅ `flutter_stripe` |
| Razorpay | ✅ `RazorpayController` + `razorpay/razorpay` | ✅ `RazorPay.tsx` | ✅ `razorpay_flutter` |
| Paystack | ✅ Guzzle HTTP calls | ✅ `Paystack.tsx` | ✅ `pay_with_paystack` |
| Flutterwave | ✅ `FlutterwaveController` + HTTP | ✅ `FlutterwavePayment.tsx` | ❌ (not in pubspec) |
| Bank Transfer | ✅ Backend handling | ✅ `BankTransfer.tsx` | ❌ |
| COD | ✅ Cash on Delivery | ✅ UI support | ✅ (from README: legacy) |

### 8.2 Payment Flow

```
Checkout → Select Gateway → Initiate Payment
    │
    ├── Stripe:      PaymentIntent (server-side) → Confirm (client)
    ├── Razorpay:    Order (server-side) → Checkout (client)
    ├── Paystack:    Transaction Init (server-side) → Popup (client)
    ├── Flutterwave: Transaction Init (server-side) → Inline (client)
    └── COD:         Mark as "pay on delivery"
         │
         ▼
    Webhook / Callback → Verify Signature → Update Order Status
```

---

## 9. Maps Architecture

| Platform | Primary Provider | Fallback | Usage |
|---|---|---|---|
| **Backend** | Google Maps API (via Guzzle) | — | Geocoding, delivery zone validation |
| **Web** | Google Maps (`@react-google-maps/api`) | Leaflet/OpenStreetMap | Product location, tracking, zone drawing |
| **Customer App** | `google_maps_flutter` | `flutter_map` (OpenStreetMap) | Store browsing, order tracking |
| **Seller App** | `google_maps_flutter` | — | Delivery zone setup |
| **Rider App** | `flutter_map` (OpenStreetMap) | — | Navigation, route optimization |

**Notable:** The Rider app exclusively uses **OpenStreetMap** via `flutter_map`, not Google Maps. Polyline routing uses `flutter_polyline_points`.

---

## 10. Firebase Integration

| Component | Services Used |
|---|---|
| **Backend** | `kreait/firebase-php` — Auth token verification, FCM push notifications |
| **Web** | Firebase JS SDK — Auth (phone OTP, Google, Apple login), Analytics |
| **Customer App** | `firebase_auth`, `firebase_messaging`, `firebase_core` |
| **Seller App** | `firebase_auth`, `firebase_messaging`, `firebase_core` |
| **Rider App** | `firebase_auth`, `firebase_messaging`, `firebase_core`, `flutter_local_notifications` |

---

## 11. Security (Source-Based)

| Layer | Implementation |
|---|---|
| **API Auth** | Laravel Sanctum (token-based) |
| **RBAC** | spatie/laravel-permission (roles: admin, seller, delivery_boy, customer) |
| **Rate Limiting** | Laravel throttle middleware |
| **CORS** | Laravel CORS config |
| **CSRF** | Laravel CSRF protection for web routes |
| **Input Validation** | 100+ Form Request validation classes |
| **Web Security** | CSP, HSTS, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy (from next.config.ts) |
| **Payment Verification** | Webhook signature validation (Stripe, Razorpay) |
| **Media** | spatie/laravel-medialibrary with conversions |

---

## 12. Deployment Config

### Backend Infrastructure Requirements (from config/installer.php)
- **PHP:** 8.2+ with extensions: openssl, pdo, mbstring, tokenizer, fileinfo, curl
- **PHP Functions enabled:** symlink, shell_exec, proc_open, proc_close, exec
- **PHP.ini:** file_uploads=On, allow_url_fopen=On, post_max_size>=64M, upload_max_filesize>=40M
- **Permissions:** storage/app/, storage/framework/, storage/logs/, bootstrap/cache/ (775)
- **Web Server:** Nginx or Apache
- **Database:** MySQL 8+ / MariaDB 10.6+ / PostgreSQL 14+ (SQLite for dev)
- **Cache/Queue:** Redis 6+
- **Node.js:** 20.x LTS (for Vite asset building)

### Web Deployment (from packages.json / next.config.ts)
- **SSR:** Disabled (`NEXT_PUBLIC_SSR=false`) — static export mode
- **PWA:** Enabled with `@ducanh2912/next-pwa`
- **Host:** Vercel (sitemap reference: `hyper-local-22.vercel.app`)
- **SEO:** Sitemap + robots.txt configured

---

## 13. Test Coverage (Source-Based)

| Backend (Pest/PHPUnit) |
|---|
| `tests/Feature/` — Feature tests for services, controllers, APIs |
| `tests/Unit/` — Unit tests for individual classes |

| Customer App (Flutter) |
|---|
| `customer-app/test/` — Dart test files |

---

## 14. Data Flow Diagram — Complete Order Lifecycle

```
CUSTOMER APP (Flutter/Web)      API BACKEND (Laravel)       SELLER APP (Flutter)     RIDER APP (Flutter)
         │                              │                         │                        │
         │  1. Browse nearby stores     │                         │                        │
         │──── GET /api/stores ────────>│                         │                        │
         │                              │                         │                        │
         │  2. View products            │                         │                        │
         │──── GET /api/products ──────>│                         │                        │
         │                              │                         │                        │
         │  3. Add to cart              │                         │                        │
         │──── POST /api/user/cart ────>│                         │                        │
         │                              │                         │                        │
         │  4. Apply promo code         │                         │                        │
         │──── POST /api/user/promos ──>│                         │                        │
         │                              │                         │                        │
         │  5. Place order              │                         │                        │
         │──── POST /api/user/orders ──>│                         │                        │
         │                              │  6. New order notification                        │
         │                              │──────────────────────────────────────────────────>│
         │                              │                         │                        │
         │                              │  7. Accept/reject       │                        │
         │                              │<──────────────────────────────────────────────────│
         │                              │                         │                        │
         │  8. Payment (Stripe/         │                         │                        │
         │      Razorpay/Paystack/      │                         │                        │
         │      Flutterwave/COD)        │                         │                        │
         │<─────────────────────────────>                         │                        │
         │                              │                         │                        │
         │                              │  9. Find available rider                         │
         │                              │                         │                        │
         │                              │                                               │  10. Notify nearby riders
         │                              │<──────────────────────────────────────────────────│
         │                              │  11. Accept delivery                             │
         │                              │─────────────────────────┬───────────────────────>│
         │                              │                         │                        │
         │ 12. Live tracking            │                         │                        │
         │<── WebSocket / polling ─────>│                         │                    │  13. Location updates
         │                              │                         │                        │
         │                              │  14. Mark picked up     │                        │
         │                              │<─────────────────────────┬────────────────────────│
         │                              │                         │                        │
         │                              │  15. Mark delivered     │                        │
         │                              │<─────────────────────────┬────────────────────────│
         │                              │                         │                        │
         │ 16. Rate product, seller,    │                         │                        │
         │     and delivery boy         │                         │                        │
         │──── POST /api/reviews ──────>│                         │                        │
         │                              │  17. Credit seller      │                        │
         │                              │      commission         │                        │
         │                              │─────────────────────────>│                        │
```

---

## 15. Key Architectural Patterns (Source-Verified)

| Pattern | Implementation |
|---|---|
| **Service Layer** | 60+ service classes encapsulate business logic — controllers are thin |
| **Repository Pattern** | Used in Flutter apps (seller-app, rider-app — `repo/` dirs) |
| **BLoC Pattern** | All Flutter apps use flutter_bloc with `BlocProvider`, `BlocBuilder`, `BlocListener` |
| **Strategy Pattern** | Payment gateways interchangeable via unified `PaymentService` |
| **Event-Driven** | Laravel Events for cross-cutting concerns (Auth, Cart, Order, Product) |
| **Hybrid Cart** | Hive local storage + API server sync (customer-app) |
| **Offline-First** | `redux-persist` (web) + `hive` (Flutter) for cart persistence |
| **Media Management** | `spatie/laravel-medialibrary` with image conversions |
| **RBAC** | `spatie/laravel-permission` with 5 guard types (web, api, admin, seller, delivery-boy) |
| **OTP Auth** | Phone-based OTP via Firebase Auth with fallback to email/password |
