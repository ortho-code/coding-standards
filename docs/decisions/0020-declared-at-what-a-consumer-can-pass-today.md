# The application tier is declared at what a consumer can pass today, with the ratchet recorded

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier; [roadmap](../roadmap/README.md)

## Decision

`ProjectStandard` was designed against a real application rather than in the abstract, and every number in records 0020 to 0029 was measured against that consumer's source with the tools' target versions, in a throwaway harness that never modified it.
The consumer is an existing Symfony application on Bitbucket; it is not named here, since this repository is published and that one is not.

The package tier was measured and then declared near the strict end, because its consumer was already there.
The application tier is declared at **what its first consumer can pass now**, and every gap to where the standard is heading is written into the [roadmap](../roadmap/0002-the-application-tiers-ratchets.md) as a ratchet with its measured cost.

## Why

A tier nothing can adopt enforces nothing: the application needs a dependency upgrade before it can reach the package tier's values, and a standard that waits for that upgrade is a standard with no consumer for months.

## Turned down

- Declaring the package tier's values and letting the application fail every check until it catches up: indistinguishable, day to day, from having no standard.
- A committed baseline to bridge the gap, which [0006](0006-measure-first-then-declare-never-a-committed-baseline.md) already refuses for the same reasons.
