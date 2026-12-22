# `roave/security-advisories` is settled in both tiers

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md)

## Decision

Recorded here because the roadmap carried it as open long after it stopped being so.
It was originally dropped because `ComposerRequirement` refused a branch constraint and that package publishes only `dev-master` and `dev-latest`; the engine removed that refusal on 2026-08-29, pinning a constraint that names only a branch, since branches have no ordering to floor.
Both tiers declare it at `dev-latest`, and an explicit dev constraint needs no stability flag of its own.
