# Safer refactoring opportunities

These are candidates only after a baseline test/contract harness exists; none should alter API or database contracts in place.

- Add focused tests around pure geometry methods in `DeliveryZoneService` and payment status mapping.
- Extract read-only API DTO/type aliases from the customer web response mega-file.
- Add small format adapters for currency/date display, initially delegating to existing behavior.
- Wrap map/geocoding provider calls behind interfaces without changing callers’ payloads.
- Introduce a payment provider interface beside existing controller dispatch, then migrate one path at a time.
- Split large web modals by presentation-only child components.
- Extract Flutter BLoC equality props with characterization tests.
- Establish shared test helper naming/namespaces and restore backend test execution.

Every item should be independently deployable, preserve existing endpoints, and include a rollback path.
