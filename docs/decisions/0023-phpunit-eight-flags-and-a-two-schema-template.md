# PHPUnit: eight flags, and a template written for two schemas

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier

## Decision

The tier requires `^9.6` and pins eight of the thirteen strictness flags the package tier pins.
The other five — `failOnDeprecation`, `failOnNotice`, `failOnPhpunitDeprecation`, `failOnPhpunitNotice`, `failOnPhpunitWarning` — **do not exist in the 9.6 schema** (read from its shipped `phpunit.xsd`), and pinning an attribute the schema lacks makes PHPUnit's own config validation complain.

The seeded template contains only elements valid in **both** PHPUnit 9 and 12: no `cacheDirectory`, no `<source>`, no `<coverage>`.
It therefore survives the version ratchet instead of being replaced by it, which is the point — a one-shot seed is never edited again once a consumer has one.
