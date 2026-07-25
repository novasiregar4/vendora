#!/usr/bin/env python3
"""Repository-level, non-mutating Sprint 1 localization verification."""

from __future__ import annotations

import json
import re
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
failures: list[str] = []
warnings: list[str] = []


def read(path: str) -> str:
    try:
        return (ROOT / path).read_text(encoding="utf-8")
    except (OSError, UnicodeError) as error:
        failures.append(f"{path}: cannot read source ({error})")
        return ""


def read_json(path: str) -> dict[str, object]:
    source = read(path)
    if not source:
        return {}

    try:
        value = json.loads(source)
    except json.JSONDecodeError as error:
        failures.append(f"{path}: invalid JSON ({error})")
        return {}

    if not isinstance(value, dict):
        failures.append(f"{path}: expected a JSON object")
        return {}

    return value


def require(path: str, values: list[str]) -> None:
    source = read(path)
    for value in values:
        if value not in source:
            failures.append(f"{path}: missing {value!r}")


require(
    "backend-admin-seller-frashcode-v2.1.0/config/localization.php",
    ["'Indonesia'", "'id_ID'", "'Asia/Jakarta'", "'IDR'", "'Rp'", "'+62'"],
)
require(
    "customer-web-v2.1.0/src/config/localization.ts",
    ['country: "Indonesia"', 'locale: "id-ID"', 'currency: "IDR"', 'prefix: "+62"'],
)

flutter_roots = [
    "customer-app-v2.1.0",
    "rider-app-v2.1.0",
    "seller-app-v2.1.0",
]
for root in flutter_roots:
    require(
        f"{root}/lib/config/indonesia_localization.dart",
        [
            "Locale('id')",
            "'id_ID'",
            "'Asia/Jakarta'",
            "'IDR'",
            "'Rp'",
            "'+62'",
            "toJakarta",
        ],
    )
    read_json(f"{root}/lib/l10n/app_id.arb")

require(
    f"{flutter_roots[0]}/lib/config/global.dart",
    ["case 'en':", "return const Locale('en');", "return 'en';"],
)

web_en = read_json("customer-web-v2.1.0/public/locales/en.json")
web_id = read_json("customer-web-v2.1.0/public/locales/id.json")
missing_web = sorted(set(web_en) - set(web_id))
if missing_web:
    warnings.append(
        f"Customer web Indonesian catalogue uses English fallback for {len(missing_web)} top-level keys."
    )

for root in flutter_roots:
    en = read_json(f"{root}/lib/l10n/app_en.arb")
    indonesian = read_json(f"{root}/lib/l10n/app_id.arb")
    missing = {key for key in en if not key.startswith("@")} - set(indonesian)
    if missing:
        warnings.append(
            f"{root}: Indonesian catalogue uses English fallback for {len(missing)} messages."
        )

legacy_checks = {
    "backend-admin-seller-frashcode-v2.1.0/resources/views/seller/pos/index.blade.php": [
        r'placeholder="\+91'
    ],
    "customer-app-v2.1.0/lib/screens/search_page/view/search_page.dart": [
        r"localeId:\s*'en_US'"
    ],
    "customer-web-v2.1.0/src/components/Cart/TipSection.tsx": [r"\$\{tip\}", r">\$</span>"],
    "backend-admin-seller-frashcode-v2.1.0/public/assets/js/custom.js": [
        r'toLocaleString\(["\']en-IN["\']\)'
    ],
    "backend-admin-seller-frashcode-v2.1.0/public/assets/js/ad-dashboard-admin.js": [
        r"currencySymbol\s*\|\|\s*[\"\']\$[\"\']"
    ],
    "backend-admin-seller-frashcode-v2.1.0/public/assets/js/ad-dashboard-seller.js": [
        r"currencySymbol\s*\|\|\s*[\"\']\$[\"\']"
    ],
    "backend-admin-seller-frashcode-v2.1.0/public/assets/js/admin-dashboard.js": [
        r"currency_symbol\s*\|\|\s*[\"\']\$[\"\']"
    ],
    "customer-web-v2.1.0/src/views/CartPageView/CheckoutSection.tsx": [
        r"wallet_amount_used\}\s*",
        r"wallet_amount_used\s*\?\?\s*0\)\s*\)\.toFixed",
    ],
    "customer-web-v2.1.0/src/components/Modals/ProductModal.tsx": [
        r"currencySymbol\}\s*\{totalPrice\.toFixed"
    ],
    "customer-web-v2.1.0/src/components/Modals/ProductVariantModal2.tsx": [
        r"currencySymbol\}\s*\$\{totalPrice\.toFixed",
        r"currencySymbol\}\s*\{totalPrice\.toFixed",
    ],
    "customer-app-v2.1.0/lib/screens/wallet_page/widgets/transaction_card.dart": [
        r"AppHelpers\.currency\}\$\{amountValue\.toStringAsFixed"
    ],
    "rider-app-v2.1.0/lib/screens/pockets/transactions/widgets/transaction_card.dart": [
        r"return\s+['\"]\$currency\$\{amountValue\.toStringAsFixed"
    ],
    "seller-app-v2.1.0/lib/screen/more_page/view/wallet/view/transaction_history_page.dart": [
        r"HiveStorage\.currencySymbol\}\$\{item\.amount"
    ],
    "rider-app-v2.1.0/lib/screens/dashboard/view/notification_list_page.dart": [
        r"\.format\(dateTime\.toLocal\(\)\)"
    ],
    f"{flutter_roots[0]}/lib/config/global.dart": [
        r"case\s+['\"]en['\"]\s*:\s*return\s+IndonesiaLocalization\.locale"
    ],
}
for path, patterns in legacy_checks.items():
    source = read(path)
    for pattern in patterns:
        if re.search(pattern, source):
            failures.append(f"{path}: legacy default matches {pattern!r}")

if failures:
    raise SystemExit("\n".join(["Localization verification failed:", *failures]))

print("Indonesia localization source verification passed.")
for warning in warnings:
    print(f"WARNING: {warning}")
