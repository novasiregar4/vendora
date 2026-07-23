# Timezone standard

The default business timezone is `Asia/Jakarta` (WIB, UTC+07:00).

- Laravel uses the centralized default and may apply a valid persisted `systemTimezone` at boot.
- Clients format display timestamps for the Indonesia profile unless a supported user or system preference overrides it.
- API timestamps, payment timestamps, and stored values retain their existing representation. Do not rewrite UTC or offset-bearing payloads.
- Use 24-hour display (`HH:mm`). The standard combined display is `DD/MM/YYYY HH:mm`.
- Reject invalid timezone identifiers and fall back to `Asia/Jakarta`.

Example: `2026-07-20T07:05:00Z` displays as `20/07/2026 14:05` in Jakarta.

## Freeze status

Laravel applies the configured timezone. Customer web's shared date formatter explicitly uses Jakarta. The three Flutter adapters declare `Asia/Jakarta`, but current date rendering still relies on device-local time in multiple widgets and does not consume that constant. Cross-device Jakarta behavior is therefore an unresolved engineering blocker, not a verified capability.
