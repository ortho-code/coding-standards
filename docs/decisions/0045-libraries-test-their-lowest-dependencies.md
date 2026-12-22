# Libraries test their lowest dependencies: a second job runs the tests at the lowest versions the manifest allows

- **Date:** 2026-09-30
- **Area:** [README](../../README.md), CI

## Decision

The package tier's workflow gains a `lowest` job beside the checks: it installs with `ramsey/composer-install`'s `dependency-versions: lowest`, which without a lock runs `composer update --prefer-lowest --prefer-stable`, and runs `app-run-tests`.
Without a lock, the checks only ever run against the newest versions inside each constraint, so nothing showed that a constraint's lower end still works; a library whose code needs a newer minor than its constraint allows now fails this job instead of its users' installs.
Measured on this repository and the engine: both suites pass at their lowest versions — PHPUnit 13.0.0, Psalm 6.15.1, Symfony 8.1.0, `composer/semver` 3.4.0, and each other at 0.3.0 — and running ECS there is what found [the floor corrected in 0044](0044-the-ecs-floor-is-13-3-2.md).
A test pins the script name the job calls, as one already did for the checks.

## Turned down

- The whole `app-checks` at the lowest versions: the lowest analysers test the toolchain rather than the library: the sync check fails against an older release of this standard, and Psalm 6.15.1 crashes on PHP 8.5 loading the oldest `amphp` release its constraints allow.
