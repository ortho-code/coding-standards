# The preset flags abandoned dependencies: `abandonments:recommended`, kept although it rarely has the data

- **Date:** 2026-09-30
- **Area:** [README](../../README.md), Renovate

## Decision

The preset extends `abandonments:recommended`, which marks a dependency with no release for a year as abandoned on the dependency dashboard.
Measured on the engine, it judged 2 of the 13 Composer dependencies Renovate looked up and flagged neither, and it never judged `colinodell/json5`, whose last release dates from February 2024.
Renovate judges abandonment only when a package's highest version is also its most recent release, and a package that lists a newer development branch, or still ships fixes for an older major, fails that test.
It stays because it costs nothing and catches the case where the data is there.
Packagist's own abandoned flag, which a package's maintainer sets, is the more reliable signal; `composer audit` reports it, and nothing in the standard runs that command.
