# PHPStan: floor 6, measured

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md), the package tier; [roadmap](../roadmap/README.md)

## Decision

Analysing the first consumer's `src` with `treatPhpDocTypesAsCertain: false`: **1 error at level 4 and at level 6, 24 at level 8, 29 at level 9**.
The single finding at 6 was real, so 6 is one fix from clean and is declared as the floor; level 8 costs 23 more and level 9 costs 28, recorded as the ratchet.

*The finding set aside to reach those numbers*: eleven of the twelve raw errors at level 4 were `return.unusedType` — "the method never returns null, so null can be removed from the return type" — against a contract where the wide type is the point.
`checkTooWideReturnTypesInProtectedAndPublicMethods: false` is accepted by PHPStan 2.2 but does not govern that check; the working lever is `ignoreErrors` on the identifier.

**The shared ruleset stays neutral and the consumer carries the suppression.**
A suppression belongs where the contract that justifies it lives, and a shared ruleset should not blanket-disable a useful check for every consumer because one of them has a deliberate contract.

The ruleset is imported natively rather than copied, so it rides `composer update`, and the package's own suite pins the shipped ruleset's level against the floor the standard enforces.
