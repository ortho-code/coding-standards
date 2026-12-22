# `app-outdated` is declared, and deliberately not aggregated

- **Date:** 2026-08-29 (the application tier)
- **Partly replaced** by [0035](0035-app-outdated-stays-out-of-what-the-standard-aggregates.md) on 2026-09-29: on the 0.3 engine this governs only what the standard itself declares into `app-checks`.
- **Area:** [README](../../README.md), the scripts

## Decision

[0009](0009-one-script-per-tool-plus-an-aggregate.md) rejected `composer outdated --strict` *among the checks*, because it fails on other people's release cadence.
That rejection is about the aggregate, not the command: the tier declares `app-outdated` as a standalone script a developer can run, and keeps it out of `app-checks`.
An extended aggregate that includes it is left for when a second such script exists.
