# Currency standard

The default display currency is Indonesian rupiah: code `IDR`, symbol `Rp`.

## Display

- Place a space between symbol and amount: `Rp 25.000`.
- Use `.` for thousands and `,` for decimals: `Rp 1.234,56`.
- Default rupiah displays use zero decimal places; preserve meaningful fractional values when a domain value contains them.
- Backend and clients must use their centralized formatter and backend-provided symbol/code when available.

## Contracts

- Keep API monetary values numeric or decimal-dot strings exactly as currently contracted.
- Keep database precision and arithmetic unchanged.
- Payment gateways may require provider-specific currency codes and minor units. Validate those independently; never replace them as a cosmetic localization change.

## Freeze status

Default code/symbol resolution and the shared backend, web, and Flutter formatters conform. Legacy presentation paths still concatenate symbols and format two-decimal US-style values; see the release report. Payment-provider literals such as Razorpay INR remain provider constraints outside this milestone rather than localization defaults.
