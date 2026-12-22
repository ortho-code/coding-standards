# The package preset: a week's wait, config migration, and PHP left to the standard

- **Date:** 2026-09-30 (what the package preset asks of Renovate)
- **Area:** [README](../../README.md), Renovate

## Decision

The preset now holds every update until its release is seven days old, opens a pull request when Renovate renames one of its own options, and never proposes a change to the `php` requirement.
The wait is the supply-chain guard Renovate's upgrade guidance recommends, and it lets first-day bugs surface; with Renovate's default `internalChecksFilter`, no pull request opens before it has passed.
A lookup dry run confirmed it: with PHPUnit 13.3.6 and Psalm 6.19.1 a day old, the preset proposed 13.3.4 and 6.18.0, the newest releases older than a week.
Pin and digest updates change no version and skip the wait, and so do Docker images, since some publish no timestamp and Renovate's default `minimumReleaseAgeBehaviour` would then hold them back for good.
In a library the wait applies to majors only, the one kind of Composer update the bot proposes without a lock; a release inside the constraints reaches the next CI run unwaited.
`php` is the PHP floor, which the standard declares and moves; left to the bot, PHP 9 would arrive as `^8.5` → `^9.0` in every library, and that passes `sync --check`, since the requirement is a floor.

## Turned down

- `config:best-practices` wholesale: its dev-dependency pinning matches npm's dependency types and not Composer's `require-dev`, its release-age preset is npm-only, and its lock file maintenance has no lock to maintain; what applies to a library is taken here piece by piece, and its GitHub Actions digest pinning waits on how a consumer's managed workflow blocks take updates ([roadmap](../roadmap/0012-renovate-six-things-left-open.md)).
- Holding major updates for approval on the dashboard: in a library they are the only updates the bot proposes, so it would hold everything.
