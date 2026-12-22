# What the first consumer's adoption cost; a package that ships a tool links its own binary

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

The bill came in as measured: ECS 97 findings, Rector 17 files, Psalm 23 after the 69-attribute sweep, PHPStan 1 plus the scoped `return.unusedType` ignore.
Two Psalm findings were real rather than notational, which is the argument for the analysers paying for themselves.

One fact surfaced that no measurement predicted: **a package that ships a tool must link its own binary.**
Composer's bin directory holds *dependencies'* binaries and never the root package's own, so a repository that ships the very tool the standard's `sync --check` script calls cannot find it by name.
A `post-install-cmd` linking the binary fixes it, and the engine's authoring guide records the general form.
