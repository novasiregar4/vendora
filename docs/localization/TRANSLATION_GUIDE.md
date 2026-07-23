# Translation guide

## Resource locations

- Laravel: `resources/lang/{locale}/`
- Customer web: `public/locales/{locale}.json`
- Flutter: `lib/l10n/app_{locale}.arb`

Use `id` as the language identifier and `id_ID` / `id-ID` only where a formatter requires a regional locale.

## Adding messages

1. Add the key to the surface's English template or catalogue.
2. Add the Bahasa Indonesia translation using the same placeholders and plural rules.
3. Replace the hardcoded UI string with the framework translation call.
4. Regenerate Flutter localizations with `flutter gen-l10n` when an ARB changes.
5. Verify both `id` and the English fallback, plus Arabic direction where the component supports it.

Do not translate identifiers, enum values, API fields, URLs, or payment-provider codes. Avoid embedding currency symbols or formatted numbers in messages; pass them as placeholders after formatting.

## Fallback policy

English is the explicit fallback for missing messages. This preserves usability while Indonesian catalog coverage is expanded incrementally. New or changed user-facing features must add Indonesian copy in the same change.

