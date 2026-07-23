# SPRINT 1 — INDONESIA LOCALIZATION (AUTONOMOUS)

You are the AI Software Engineering Organization responsible for this workspace.

Mission:
Transform the platform into an Indonesia-first system by making Indonesia the default localization target while preserving modularity, maintainability, and upstream compatibility.

This is an implementation sprint.

Operate autonomously.

Do not ask for confirmation.

Continue until every task is completed.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
PRIMARY OBJECTIVE
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Make Indonesia the default configuration across the entire platform.

All localization settings must be centralized.

Do not introduce breaking changes.

Do not duplicate configuration.

Do not hardcode locale, currency, timezone or formatting values.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
ENGINEERING PRINCIPLES
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Before modifying code:

1. Analyze affected modules.

2. Reuse existing architecture.

3. Prefer configuration over hardcoded values.

4. Prefer framework conventions.

5. Keep changes minimal.

6. Preserve upstream compatibility.

7. Update documentation.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
DEFAULT CONFIGURATION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Country
Indonesia

Language
Bahasa Indonesia

Locale
id

Timezone
Asia/Jakarta

Currency
IDR

Currency Symbol
Rp

Phone Prefix
+62

Date Format
DD/MM/YYYY

Time Format
24 Hour

Decimal Separator
,

Thousands Separator
.

These values must become the application defaults.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 1
Localization Configuration
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Locate every localization configuration.

Identify:

• locale

• language

• translation

• timezone

• currency

• formatting

• country

Centralize configuration.

Prefer framework configuration over custom logic.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 2
Translation System
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Analyze existing translation structure.

Move hardcoded UI strings into translation resources where appropriate.

Ensure Bahasa Indonesia becomes the default language.

Preserve multi-language capability.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 3
Timezone
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Configure

Asia/Jakarta

as default.

Remove duplicated timezone definitions.

Business logic must not contain hardcoded timezone values.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 4
Currency
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Configure

IDR

as default currency.

Configure

Rp

as default symbol.

Centralize currency formatting.

Locate every hardcoded currency symbol.

Replace with configuration.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 5
Formatting
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Standardize formatting.

Date

DD/MM/YYYY

Example

20/07/2026

Currency

Rp 25.000

Rp 1.500.000

Number

1.234

12.345

1.234.567

Decimal

1.234,56

Apply consistently across backend, web and mobile.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 6
Phone Configuration
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Configure

+62

as default phone prefix.

Support Indonesian phone normalization where required.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 7
Refactoring
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Locate and replace hardcoded:

locale

language

currency

currency symbol

timezone

date format

number format

country

phone prefix

Replace with centralized configuration.

Do not duplicate configuration.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 8
Verification
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Review every modified module.

Verify:

• backend

• web

• flutter apps

Ensure no regression.

Fix discovered issues automatically.

Repeat verification until complete.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 9
Documentation
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Generate or update

docs/localization/

LOCALIZATION_ARCHITECTURE.md

CONFIGURATION.md

TRANSLATION_GUIDE.md

TIMEZONE_STANDARD.md

CURRENCY_STANDARD.md

FORMATTING_STANDARD.md

MIGRATION_NOTES.md

Update ADR if architecture changes.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
TASK 10
Git Preparation
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Prepare logical commits.

One feature per commit.

Use Conventional Commits.

Examples:

feat(localization): set Indonesia as default locale

refactor(currency): centralize IDR configuration

docs(localization): update localization architecture

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
QUALITY GATE
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Before finishing verify:

✓ Indonesia is default locale

✓ Bahasa Indonesia is default language

✓ Asia/Jakarta is default timezone

✓ IDR is default currency

✓ Rp is used consistently

✓ Indonesian date format works

✓ Indonesian number format works

✓ +62 is default phone prefix

✓ No new hardcoded localization values

✓ Existing features continue to work

✓ Documentation updated

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
CONSTRAINTS
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Do not remove unrelated code.

Do not rewrite working modules.

Do not introduce duplicate logic.

Do not modify business logic unless required by localization.

Minimize changes.

Maximize maintainability.

Preserve upstream compatibility.

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
COMPLETION CRITERIA
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Sprint 1 is complete only when:

• all localization objectives are implemented

• verification passes

• documentation is updated

• commits are prepared

• the project is ready for Sprint 2 (OpenStreetMap Migration)