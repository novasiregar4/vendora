# Translation backlog

Status: Open content debt  
Inventory date: 2026-07-25
Owner: Product content/localization, with engineering validation support

## Classification

The 3,017 untranslated entries are **content debt, not engineering debt**. English fallback prevents raw keys from reaching users, but the Indonesia-first experience remains substantially English until product-approved copy is supplied. Priority describes user impact, not implementation complexity.

| Surface | Remaining entries | Evidence |
|---|---:|---|
| Customer web | 431 | Product-supplied top-level backlog units present in `public/locales/en.json` and absent from `id.json` |
| Customer app | 732 | English ARB messages absent from `app_id.arb` |
| Rider app | 846 | `missing-zindagi.txt` Indonesian inventory |
| Seller app | 1,008 | `missing.txt` Indonesian inventory |
| **Total** | **3,017** | Repository source inventory |

## Priority backlog

### Critical

- Authentication, OTP, password reset, consent, and account recovery.
- Checkout, payment selection/result, totals, refunds, cancellations, and validation failures.
- Rider delivery status, failure/escalation, proof, payout, and safety instructions.
- Seller order acceptance/rejection, fulfilment, settlement, withdrawal, and destructive confirmations.

### High

- Cart and product availability, address selection, order tracking, wallet, notifications, and support.
- Seller inventory, variants, pricing, stock, store state, and campaign budget controls.
- Rider registration, document upload, availability, earnings, and withdrawal flows.

### Medium

- Search/filter empty states, promotions, referrals, reviews, profile/settings, and informational validation.
- Admin/seller operational labels that do not block fulfilment or financial actions.

### Low

- Marketing copy, onboarding hints, optional descriptions, secondary tooltips, and rarely used metadata.

## Completion rules

1. Translate from a terminology glossary approved by Product; do not bulk machine-publish.
2. Preserve interpolation tokens, plural/select syntax, markup, and ARB metadata.
3. Review financial, legal, safety, and destructive-action copy with a native Bahasa Indonesia reviewer.
4. Regenerate Flutter localization sources and rerun web/Flutter localization checks.
5. Test truncation, RTL regression, fallback, and all Critical flows before reducing this inventory.

The backlog count changes only when a translated source entry is reviewed and merged; generated fallback files do not count as completed translation.

Web inventory note: 431 is the approved top-level-key inventory, not a recursive leaf-message count. A recursive source comparison previously found 1,443 missing English leaf paths (with 10 Indonesian-only leaves). The 3,017 total above reflects the current source verifier; content operations should still define the canonical web leaf-level counting method.
