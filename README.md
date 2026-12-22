# coding-standards

OrthoCode's coding standards, built on the [`ortho-code/standards-sync`](https://github.com/ortho-code/standards-sync) engine. This package declares *which* config files belong in an OrthoCode repository and *what* they contain; the engine understands the formats and writes them.

The standard splits by consumer kind, because a library and an application genuinely want different things — psalm's `findUnusedCode` is right for an application and noise for a library whose public API is uncalled by design.

- **`PackageStandard`** — for library packages.
- **`ProjectStandard`** — for applications.

A shared base is extracted once the overlap between them is visible, rather than designed up front.

CI is not part of either tier. It lives in a **forge companion** a consumer declares beside the tier — `ProjectGitHubStandard` or `ProjectBitbucketStandard` — because a tier that shipped one forge's CI could not be adopted on another: nothing in the engine enforces a file's *absence*, so the wrong workflow would arrive and could not be refused.

```php
return SyncConfig::create()
    ->withRuleSet(new ProjectStandard())
    ->withRuleSet(new ProjectBitbucketStandard());
```

## What `PackageStandard` ships

**Managed blocks**, distributed under the label `ortho-code`: `.editorconfig`, `.gitignore` and `.gitattributes`.
On a repository's first sync each block is appended, keeping whatever the file already held; afterwards only the inside of the block is rewritten, so everything outside it stays the repository's own.

**Workflows a repository may add to**: a `standards.yml` workflow running the checks, and the tests again at the lowest dependency versions the manifest allows, on every push and pull request, and a tag-driven `release.yml` whose notes are the `CHANGELOG.md` section for that tag.
Every job, step and value they declare must be in the repository's workflow, and the repository may add its own steps, inputs, triggers and jobs; action and runner versions are minimums, so a newer one a bot proposes stays.
A workflow still carrying the `ortho-code` block of an earlier release loses its two marker lines on the first sync and keeps its content.
The changelog itself is never synced — the standard ships the release mechanism, each repository writes its own prose.
Write each entry under `## Unreleased` as its change lands, and rename that heading to the version when cutting the release: the workflow publishes only the section headed with the tag's version, and fails rather than publishing empty notes when there is none.

**Export-ignore lines**, in the `.gitattributes` block, so the copy composer installs leaves out what only development needs: every file the standard syncs, under every name the engine accepts for it, the sync config and lock, `tests/`, and Claude Code's project files (`.claude/`, `CLAUDE.md`, `.mcp.json`). Anything else ships unless the library adds its own line outside the block, such as `/docs export-ignore`. To ship a listed file after all, write `/<path> -export-ignore` *below* the block, since git applies the later line; a first sync appends the block to an existing `.gitattributes`, so an override already there has to move below it.

**Shared config, imported rather than copied**, so it rides `composer update`: the ECS fixer set (PER-CS 3.0 plus ECS's prepared sets, single quotes always), the Rector set, and the PHPStan ruleset. Each is registered as one entry in the consumer's own config, which the consumer otherwise owns. The ECS set indents with four spaces and LF line endings, as the synced `.editorconfig` does; a repository indenting with tabs adds `->withSpacing(indentation: Option::INDENTATION_TAB)` to its own `ecs.php`.

**Values a project cannot loosen.** PHPStan has a level floor of 6 and `treatPhpDocTypesAsCertain: false` rewritten on every sync. Psalm is seeded at `errorLevel="2"` with `findUnusedCode="false"`, and a looser level is tightened. PHPUnit is seeded and thirteen strictness flags are pinned, including the two PHPUnit already defaults to true, so the config states the whole contract rather than half of it. A seeded config is one-shot: it is written only where none exists and never edits an existing one — the template bootstraps, the pins converge.

**Renovate** extends the shared preset in this repository (`renovate-package-preset.json`), reached as `local>ortho-code/coding-standards:renovate-package-preset`. It waits until a release is a week old before proposing it, widens a runtime requirement for a new major (`^8.1` becomes `^8.1 || ^9.0`) rather than replacing it, marks a dependency with no release for a year as abandoned on the dashboard, and leaves the `php` requirement to the standard. Dropping an old major stays a manual edit: make it when your code needs the new major, which the `lowest` job reports by failing, or when the old major stops receiving security fixes.

**And the enforcement that makes it real**, since synced config enforces nothing on its own: the PHP version and every tool the standard configures are required in the consumer's `composer.json`, an `app-checks` script runs them all plus `standards-sync sync --check`, and the shipped workflow calls that script. A repository that drifts fails its own CI rather than drifting quietly.

## What `ProjectStandard` ships

The same shape as the package tier, with its values set to **what an application can pass today** rather than where the standard is heading; every one of them has a ratchet in [the roadmap](docs/roadmap/0002-the-application-tiers-ratchets.md).

**Managed blocks** for `.editorconfig` and `.gitignore` — the same editor settings as the package tier, and the same ignore list minus `composer.lock`, which an application commits.

**Values a project cannot loosen.** PHPStan has a level floor of 9 with `treatPhpDocTypesAsCertain: false`; PHPUnit is seeded and eight strictness flags are pinned, the eight that exist in the PHPUnit version the tier requires. Rector's shared set is imported and targets the tier's own PHP floor, never a version ahead of it.

**Tools whose rule sets are still each repository's own**: `php-cs-fixer` and `phpcs` with `slevomat/coding-standard` are required and given `app-*` entry points, but no shared ruleset — the engine has no rule family that can carry one yet. `armin/editorconfig-cli` makes the synced `.editorconfig` enforced rather than advisory, configured entirely through its script's exclude flags.

**Not shipped, deliberately**: Psalm and ECS. Both are on the roadmap with the measured cost of adopting them.

**And the enforcement that makes it real**: an `app-checks` script that runs the sync check and every tool, which the forge companion's CI calls by name. `app-outdated` is declared, but the standard keeps it *out of* `app-checks`, so its own CI never fails on someone else's release cadence; a repository that wants that gate adds the step itself, and it stays.

## Usage

Require the package as a dev dependency and keep a `standards-sync.php` at the repository root:

```php
return SyncConfig::create()->withRuleSet(new PackageStandard());
```

Then `vendor/bin/standards-sync sync` applies the standard, and `sync --check` reports drift without writing. Both are available as `composer app-sync` and `composer app-sync-check` once the standard has been applied.
The sync also writes `standards-sync.lock` beside the config, recording the script commands, tool imports and workflow parts the standard declared; commit it, because a later sync reads it to remove one the standard stops declaring.

**Adopting over scripts you already have.** A script the standard declares keeps any command a repository added to it, so a repository that already had, say, an `app-phpstan` of its own keeps that command after the standard's: `["phpstan analyse", "php vendor/bin/phpstan --memory-limit=256M"]` runs the analyser twice. After the first sync, review the `scripts` in `composer.json` and delete your own line wherever it runs the same tool as the standard's; the drift report names every line it kept.

## Development

Everything distributed lives under `templates/`, one subdirectory per tier; the configs this package lints *itself* with stay at its root, outside that directory. This package applies its own standard to itself — its `.editorconfig`, `.gitignore`, `.gitattributes`, workflows and tool configs are all synced output, so `composer app-checks` here runs exactly what a consumer runs.

Tests: `composer app-run-tests`. They assert this package's contribution — the right content wired to the right file — not the engine's rendering, which the engine's own suite pins. Where the standard states the same thing twice, the suite pins the pair: a shipped template's values against the rule that enforces them, and the workflow's call against the script name the standard declares.

Authoring conventions are in [`docs/authoring.md`](docs/authoring.md), the reasoning behind what the standard ships in [`docs/decisions/`](docs/decisions/README.md), one record per decision, and what is still open in [`docs/roadmap/`](docs/roadmap/README.md), one file per item; what the engine itself requires is in its own [authoring guide](https://github.com/ortho-code/standards-sync/blob/main/docs/authoring-org-packages.md).

## License

[MIT](LICENSE)
