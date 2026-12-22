# Public, published early

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

The package went public and reached a `0.1.0` tag as soon as the first tier was real, and that decides other things rather than being a preference.
The engine is public, so a private standard could not be a dev dependency of it — every outside contributor's `composer install` would fail — and the engine's synced configs, which name `vendor/ortho-code/coding-standards/templates/…`, could not be committed either.
The consequence held throughout the build: adoption by the first consumer stayed uncommitted until the package was published, synced into a scratch copy and read as a diff instead.

*A trap worth stating once*: a repository that consumes a standard which in turn requires that repository's own package cannot install it, because the root package is `dev-main` and does not match a release constraint.
Composer reports its own `dep-on-root` link on the failure.
The fix is `extra.branch-alias` on the root, kept in step with its release line, and it is needed only while that repository consumes the standard.
