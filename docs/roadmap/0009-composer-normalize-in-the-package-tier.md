# `ergebnis/composer-normalize` in the package tier

A library's `composer.json` gets a normalised shape the same way its PHP gets ECS: a requirement, a check step in `app-checks` running it with `--dry-run`, and an entry point that fixes.
It also settles a gap the engine leaves: a requirement a sync adds lands at the end of its section, and composer itself has no command that only sorts.
Unchecked so far: whether its package order matches composer's own `sort-packages` order, how much more of the file it rewrites than the order, and whether it keeps a manifest's indentation.
It installs as a composer plugin, so it meets the `allow-plugins` question recorded for `ProjectStandard` in [0017](0017-project-standard-and-composers-allow-plugins.md).

Trigger: none needed — a family to pick up soon.
