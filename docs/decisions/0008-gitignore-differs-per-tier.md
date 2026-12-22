# `.gitignore` differs per tier, and that is the point

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

The package tier ignores `/vendor/`, `/.idea/`, `/.phpunit.cache/`, `/.phpunit.result.cache`, `/.deptrac.cache`, `.DS_Store` and `/composer.lock`.
The project tier will ship the same list minus the lock, which applications commit.

## Why

A per-tier difference in one small file is the cheapest possible demonstration that the tier split earns its keep.
