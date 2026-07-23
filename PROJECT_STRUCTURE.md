# Hyperlocal MVP — Project Structure

A multi-vendor hyperlocal e-commerce platform connecting local vendors with nearby customers. The architecture consists of a Laravel backend API, a Next.js web frontend, and three Flutter mobile applications.

---

## Repository Overview

```
hyperlocal-mvp/
├── backend/                          # Laravel 12 API server (PHP 8.2)
│   ├── README.md                     # Laravel framework info + VPS deployment guide
│   ├── packages/
│   │   └── froiden/
│   │       └── laravel-installer/    # Web-based Laravel installer package
│   │           ├── readme.md         # Package docs (Froiden/LaravelInstaller)
│   │           └── src/
│   │               └── assets/
│   │                   └── froiden-helper/
│   │                       └── README.md   # Ajax helper library
│   └── public/
│       ├── robots.txt                # Allows all crawlers
│       ├── assets/
│       │   └── vendor/
│       │       ├── hugerte/          # HugeRTE (MIT-licensed TinyMCE fork) v1.0.9
│       │       │   ├── CHANGELOG.md
│       │       │   ├── README.md
│       │       │   └── license.txt
│       │       └── lightbox/         # FS Lightbox (vanilla JS lightbox)
│       │           └── README.md
│       └── installer/
│           └── froiden-helper/
│               └── README.md         # Published installer assets
│
├── web/                              # Next.js web frontend (Pages Router)
│   ├── README.md                     # create-next-app bootstrap info
│   └── public/
│       └── robots.txt                # SEO crawl rules, Sitemap reference
│
├── customer-app/                     # Flutter — Customer App
│   ├── README.md                     # Comprehensive architecture doc
│   ├── assets/
│   │   └── fonts/
│   │       └── Lexend_Deca/          # Lexend Deca variable font (OFL licensed)
│   │           ├── OFL.txt
│   │           └── README.txt
│   ├── ios/
│   │   └── Runner/
│   │       └── Assets.xcassets/
│   │           └── LaunchImage.imageset/
│   │               └── README.md     # iOS launch screen instructions
│   ├── linux/                        # Linux desktop build (CMake)
│   │   ├── CMakeLists.txt            # Binary: hyper_local, ID: com.example.hyper_local
│   │   ├── flutter/CMakeLists.txt    # Flutter Linux engine config
│   │   └── runner/CMakeLists.txt     # App entrypoint (main.cc, my_application.cc)
│   └── windows/                      # Windows desktop build (CMake)
│       ├── CMakeLists.txt
│       ├── flutter/CMakeLists.txt
│       └── runner/CMakeLists.txt
│
├── rider-app/                        # Flutter — Delivery Partner App
│   ├── README.md                     # Feature overview, conditional nav docs
│   ├── missing-zindagi.txt           # Empty JSON placeholder
│   ├── linux/                        # Linux desktop build (CMake)
│   │   ├── CMakeLists.txt
│   │   ├── flutter/CMakeLists.txt
│   │   └── runner/CMakeLists.txt
│   └── windows/                      # Windows desktop build (CMake)
│       ├── CMakeLists.txt
│       ├── flutter/CMakeLists.txt
│       └── runner/CMakeLists.txt
│
└── seller-app/                       # Flutter — Seller/Vendor App
    ├── README.md                     # Basic Flutter starter info
    ├── missing.txt                   # Localization gaps (ar: noActiveStore, hi: 4 keys)
    ├── ios/
    │   └── Runner/
    │       └── Assets.xcassets/
    │           └── LaunchImage.imageset/
    │               └── README.md     # iOS launch screen instructions
    └── lib/
        └── screen/
            └── more_page/
                └── view/
                    └── earning/
                        └── model/
                            └── earnings_readme.md  # API response samples + cURL examples
```

---

## ⚠️ Critical Finding: Source Code Not Present

The repository **does not contain any application source code files** — no `.php`, `.dart`, `.tsx`, `.ts`, `.js`, `.jsx`, or `.css` source files. Every subdirectory is populated only with:

- **README.md files** — Documentation describing architecture, features, setup (7 files)
- **CMakeLists.txt** — Flutter desktop platform build configurations (12 files)
- **Static assets** — Fonts (Lexend Deca), robots.txt, HugeRTE rich-text editor, FS Lightbox
- **Froiden Laravel Installer** — A Composer package for web-based Laravel setup
- **Earnings README** — Contains real cURL examples and API response samples from a production server at `hypermart.eshopweb.store`

The source code would be needed to build, run, or deploy any of these applications.

---

## Technology Stack (from README documentation)

| Layer | Technology | Versions |
|---|---|---|
| **API / Admin Backend** | Laravel (PHP) | 12.x |
| **Web Frontend** | Next.js (React, Pages Router) | Latest (create-next-app) |
| **Customer Mobile App** | Flutter, Dart | Latest |
| **Rider Mobile App** | Flutter, Dart | Latest |
| **Seller Mobile App** | Flutter, Dart | Latest |
| **State Management (Flutter)** | BLoC | — |
| **Navigation (Flutter)** | GoRouter | — |
| **Database** | MySQL 8+ / MariaDB 10.6+ / PostgreSQL 14+ | — |
| **Cache / Queue** | Redis 6+ | — |
| **Web Server** | Nginx (recommended) or Apache 2.4+ | — |
| **Rich Text Editor** | HugeRTE (MIT fork of TinyMCE) | 1.0.9 |
| **Lightbox** | FS Lightbox (vanilla JS) | Latest |

---

## Flutter App Identifiers

| App | Application ID | Binary Name |
|---|---|---|
| customer-app | `com.example.hyper_local` | `hyper_local` |
| rider-app | `com.example.hyper_local` | `hyper_local` |
| seller-app | *(not specified in repo)* | *(not specified)* |
