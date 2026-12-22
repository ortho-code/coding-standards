# Changelog

What changed in each release, for the repositories that adopt this standard.

## 0.4.1 — 2026-12-22

**The shared Rector set runs on Rector 2.9 again.** Rector 2.9 removed sets and a rule the set named, so `rector process` stopped with "Undefined constant" on any repository that installed it.
Both tiers now require `rector/rector` `^2.9.7`; the next `sync` raises your constraint, and `composer update rector/rector --with-all-dependencies` installs it, since Rector 2.9.7 needs PHPStan `^2.4`.
The PHP rules now run up to the tier's PHP version, where they used to apply only that version's own rules, so the first run after upgrading may propose changes such as `readonly` classes and first-class callables: run `composer app-rector-fix` once.

## 0.4.0 — 2026-10-01

**The GitHub workflows are no longer managed blocks.** `standards.yml` and `release.yml` from `PackageStandard`, and `standards.yml` from `ProjectGitHubStandard`, now only have to contain what the standard declares: every job, step and value in them must be there, and you may add your own steps, inputs, triggers and jobs, which stay.
Action and runner versions are minimums, so a newer one a bot proposes passes `sync --check` as it is.
Every step the standard declares now has an `id`; a step you add needs none, but one of yours carrying an id the standard uses in that job is taken as the standard's step.
The first sync removes the `ortho-code` block's two marker lines, keeps the content, and gives each of the standard's steps its id, so the first `sync --check` after upgrading fails until you run `sync` once and commit the workflows and `standards-sync.lock`.
This release requires `ortho-code/standards-sync` `^0.4`, whose lock also records the tool imports; raise your constraint on this package to `^0.4` to take it.

The shared Renovate preset now widens a runtime requirement when a new major appears, so `^8.1` becomes `^8.1 || ^9.0` instead of `^9.0`, and projects still on the old major can keep taking your releases; `require-dev` is unchanged.
Dropping the old major stays your edit: make it when your code needs the new one, which the `lowest` job reports by failing, or when the old major stops receiving security fixes.
The preset change reaches your repository on the bot's next run, ahead of any release of this package.

The preset also extends `abandonments:recommended`, so the dependency dashboard marks a dependency with no release for a year as abandoned.
Renovate only judges a package whose highest version is also its most recent release, so one that still ships fixes for an older major, or lists a newer development branch, is never marked.

## 0.3.3 — 2026-09-30

The shared Renovate preset now waits until a release is seven days old before proposing it, opens a pull request when Renovate renames an option your config uses, and no longer proposes changes to your `php` requirement, which the standard owns.
A preset change reaches your repository on the bot's next run, ahead of any release of this package.

`PackageStandard` now requires ECS `^13.3.2`, raised in your `composer.json` on the next sync: the shared set has loaded ECS's `SetList::PER_CS` since 0.2.2, and ECS 13.3.0 and 13.3.1 lack that constant, so `ecs check` stopped with an undefined constant on either.
Run `composer update symplify/easy-coding-standard` afterwards if your lock still holds one of them.

The GitHub workflow of `PackageStandard` gains a `lowest` job, which installs your dependencies at the lowest versions your `composer.json` allows and runs `app-run-tests`, so a constraint whose lower end no longer works fails your CI rather than your users' installs.
The first `sync --check` after upgrading fails until you run `sync` once and commit the workflow it rewrites; if the new job then fails, raise the constraint it names to the version your code needs.

## 0.3.2 — 2026-09-30

`PackageStandard` now requires PHPUnit `^13`, raised in your `composer.json` on the next sync; run `composer update phpunit/phpunit` afterwards if your lock still holds 12.
The synced `phpunit.xml` and its thirteen strictness flags are unchanged and valid under 13, but since the standard pins `failOnPhpunitDeprecation`, a test using an API that PHPUnit 13 deprecated now fails.

## 0.3.1 — 2026-09-30

`PackageStandard` now syncs a managed `.gitattributes` block that export-ignores what an installed copy of a library never needs: every file the standard syncs, under every name the engine accepts for it, `standards-sync.php` and `standards-sync.lock`, `tests/`, and a coding agent's project files — the README lists them all.
The first `sync --check` after upgrading fails until you run `sync` once and commit the `.gitattributes` it writes.
The block is appended to an existing `.gitattributes`, so export-ignore lines you already had that it now duplicates can go, and an override you already had (`/<path> -export-ignore`) has to move below the block, since git applies the later line.
Anything else your library should leave out of its installs stays a line of your own below the block, such as `/docs export-ignore`.
This package's own installs now carry only `src/`, `templates/`, the manifest, the licence, the readme and this changelog.

The GitHub workflows of `PackageStandard` and `ProjectGitHubStandard` now run on `ubuntu-26.04` instead of `ubuntu-latest`, with `actions/checkout@v7` and `ramsey/composer-install@v4`, so no action in them runs on the deprecated Node.js 20.
The first `sync --check` after upgrading fails until you run `sync` once and commit the workflows it rewrites.
The Bitbucket pipeline is unchanged.

## 0.3.0 — 2026-09-29

**Requires `ortho-code/standards-sync` 0.3.** A composer script the standard declares now keeps any command your repository added to it, and a later sync removes a command the standard stops declaring.
The engine records what the standard declared in `standards-sync.lock`, which you commit beside `standards-sync.php`; the first `sync --check` after upgrading fails until you run `sync` once and commit the lock.
**Adopting over scripts you already have:** your own command stays after the declared one, so a tool can run twice — after the first sync, delete your own line wherever it runs the same tool; the drift report names every line it kept.
`app-outdated` still stays out of the standard's `app-checks`, and a repository whose own `app-checks` runs it keeps that step.
A standard declared beside this one can now add a step to its `app-checks` without restating the list.

## 0.2.2 — 2026-09-29

**0.2.1 changed your code style, although its notes said it would not.** ECS 13.3 loads its PER-CS set as one of the prepared sets, and the sets loaded after it reset some of PER-CS's options: under 0.2.1, imports are sorted alphabetically, an anonymous class gains parentheses (`new class() extends`) and loses the space before its arguments, and empty bodies are relaid.
0.2.2 loads PER-CS after the other sets, which restores exactly the style 0.2.0 had.
If you ran `ecs check --fix` on 0.2.1, running it again on 0.2.2 undoes the parentheses, spacing and body changes; the alphabetical import order stays, because PER-CS keeps imports in whatever order it finds them, so revert that part by hand if you want your old order back — either order passes.

## 0.2.1 — 2026-09-29

The package tier's shared ECS set works with ECS 13.3, which removed two things it relied on: passing `perCS30:` to `withPhpCsFixerSets()` became a fatal error, and `withEditorConfig()` stopped reading anything.
PER-CS 3.0 now comes from ECS's own `perCs` prepared set, the same 62 rules with the same options, so your code style does not move.
The standard now requires ECS `^13.3`, raised in your `composer.json` on the next sync; run `composer update symplify/easy-coding-standard` afterwards if your lock still holds an older version.
Indentation and line endings are now stated in the set as four spaces and LF, which is what the synced `.editorconfig` declares; a repository indenting with tabs adds `->withSpacing(indentation: Option::INDENTATION_TAB)` to its own `ecs.php`.

## 0.2.0 — 2026-08-29

Adds the application tier. `ProjectStandard` syncs the same managed `.editorconfig` as the package tier and a `.gitignore` that leaves `composer.lock` tracked, seeds a phpunit config and pins eight strictness flags, imports a shared PHPStan ruleset at level 9 and a shared Rector set targeting the tier's own PHP floor, and requires php-cs-fixer, phpcs and editorconfig-cli with an `app-*` entry point each. It ships neither Psalm nor ECS.

CI is no longer part of a tier. It moves to a forge companion a consumer declares beside one — `ProjectGitHubStandard` or `ProjectBitbucketStandard` — because nothing removes a file, so a tier carrying one forge's CI cannot be adopted on another. `PackageStandard` is unchanged and still ships its own workflows.

Every package-tier consumer now also gains `roave/security-advisories` at `dev-latest` on its next sync.

Pre-release semantics: v0 minors may break.

## 0.1.0 — 2026-08-28

First release of the package tier. `PackageStandard` syncs a managed `.editorconfig` and `.gitignore`, seeds phpunit and psalm configs with values a project cannot loosen, registers the shared ECS and Rector sets and the shared PHPStan ruleset, extends the shared renovate preset, and makes all of it enforceable: the tools are required in the consumer's manifest, `app-checks` runs them, and a managed workflow calls that script.

Pre-release semantics: v0 minors may break.
