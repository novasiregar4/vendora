# Localization configuration

## Laravel

Defaults are defined in `backend-admin-seller-frashcode-v2.1.0/config/localization.php` and may be overridden with:

```dotenv
APP_COUNTRY=Indonesia
APP_COUNTRY_CODE=ID
APP_LANGUAGE="Bahasa Indonesia"
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
APP_TIMEZONE=Asia/Jakarta
APP_CURRENCY=IDR
APP_CURRENCY_SYMBOL=Rp
APP_CURRENCY_DECIMAL_PLACES=0
APP_DECIMAL_SEPARATOR=,
APP_THOUSANDS_SEPARATOR=.
APP_PHONE_PREFIX=+62
APP_PHONE_COUNTRY_CODE=62
APP_DATE_FORMAT=d/m/Y
APP_TIME_FORMAT=H:i
```

Precedence is persisted system setting, environment/config default, then safe application fallback. Clear Laravel configuration and application caches after changing deployment values.

## Customer web

`customer-web-v2.1.0/src/config/localization.ts` contains the packaged default and the shared `Intl` helpers. Runtime currency and symbol settings returned by the backend take precedence where available.

## Flutter

Each app has `lib/config/indonesia_localization.dart`. A persisted user language and backend settings take precedence; fresh installations use Indonesian defaults.

`Asia/Jakarta` is currently a declared default only in Flutter. Before release, display-time helpers must consume it explicitly; device-local `DateTime` conversion is not equivalent to a guaranteed Jakarta display.

## Guardrails

- Never put a currency symbol, locale, timezone, country, or phone prefix directly in a feature widget.
- Never derive payment-provider currency solely from the display locale.
- Never localize stored numbers or API payloads; localize only at the display boundary.
- Treat a packaged constant as configured only when the runtime formatter/consumer demonstrably uses it.
