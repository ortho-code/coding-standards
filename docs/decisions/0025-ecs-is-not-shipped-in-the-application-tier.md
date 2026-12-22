# ECS is not shipped in the application tier, and the fixer families are the reason

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier; [roadmap 0004](../roadmap/0004-ecs-in-the-application-tier.md)

## Decision

The application uses `php-cs-fixer` plus `phpcs` with about fifty-five `slevomat` sniffs, and ECS runs both — so the migration is possible, but it is a migration.
Adhering to what the consumer has means requiring those two tools and declaring their `app-*` entry points, while **their rule sets stay each repository's own**: nothing in the engine can carry a shared `php-cs-fixer` or `phpcs` ruleset, and those are two new rule families.

The honest limit of that: a tool required and run with no shared configuration is enforcement-shaped without enforcing anything shared.
It is a step, recorded as one.
