# Decisions

Why the standard is shaped the way it is, one record per decision with what it turned down, so a later reader does not re-open a settled question.
What the standard ships today is in the [README](../../README.md), and how it is written is in [authoring.md](../authoring.md); these records are the reasoning behind both.
A decision a later one replaces stays as it was written, marked **Replaced** here and under its title, or **Partly replaced** with the part that no longer holds, each linking to the decision that replaced it.
Records are numbered by the date of the decision, so a new one takes the number after the highest.

Every number in the package tier's records was measured against the engine repository ([`ortho-code/standards-sync`](https://github.com/ortho-code/standards-sync)), which is this standard's first consumer and the reason the measurements exist: a standard nothing consumes can never be caught being wrong.

| # | Date | Decision |
|---|---|---|
| [0001](0001-split-by-consumer-kind-in-one-composer-package.md) | 2026-08-28 | Split by consumer kind, in one composer package — **Partly replaced** by [0024](0024-psalm-is-not-shipped-and-find-unused-code-is-reversed.md) |
| [0002](0002-the-marker-label-is-the-vendor-name.md) | 2026-08-28 | The marker label is the vendor name |
| [0003](0003-public-published-early.md) | 2026-08-28 | Public, published early |
| [0004](0004-the-package-depends-on-the-published-engine.md) | 2026-08-28 | The package depends on the published engine |
| [0005](0005-mit-matching-the-engine.md) | 2026-08-28 | MIT, matching the engine |
| [0006](0006-measure-first-then-declare-never-a-committed-baseline.md) | 2026-08-28 | Measure first, then declare; never a committed baseline |
| [0007](0007-editorconfig-small-with-a-final-newline.md) | 2026-08-28 | `.editorconfig`: small, with `insert_final_newline = true` |
| [0008](0008-gitignore-differs-per-tier.md) | 2026-08-28 | `.gitignore` differs per tier, and that is the point |
| [0009](0009-one-script-per-tool-plus-an-aggregate.md) | 2026-08-28 | Toolchain shape: one script per tool, plus an aggregate |
| [0010](0010-phpunit-thirteen-strictness-flags.md) | 2026-08-28 | PHPUnit: thirteen strictness flags, defaults included — **Partly replaced** by [0041](0041-the-package-tier-requires-phpunit-13.md) |
| [0011](0011-ecs-per-cs-30-pinned-rather-than-aliased.md) | 2026-08-28 | ECS: PER-CS 3.0, pinned rather than aliased — **Partly replaced** by [0030](0030-per-cs-comes-from-a-prepared-set-and-ecs-carries-the-pin.md) |
| [0012](0012-rector-seven-sets-with-skips-that-each-defend-something.md) | 2026-08-28 | Rector: seven sets, with skips that each defend something — **Partly replaced** by [0054](0054-rector-follows-its-2-9-set-layout-from-2-9-7.md) |
| [0013](0013-with-editor-config-is-adopted.md) | 2026-08-28 | `withEditorConfig()` is adopted, and it cost the engine a release — **Replaced** by [0031](0031-spacing-is-stated-in-the-shared-set.md) |
| [0014](0014-phpstan-floor-6-measured.md) | 2026-08-28 | PHPStan: floor 6, measured |
| [0015](0015-psalm-error-level-2-unused-code-off-override-adopted.md) | 2026-08-28 | Psalm: errorLevel 2, unused code off, `#[\Override]` adopted |
| [0016](0016-ci-a-separate-workflow-the-standard-owns.md) | 2026-08-28 | CI: a separate workflow the standard owns — **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) |
| [0017](0017-release-the-mechanism-is-shared-the-prose-is-not.md) | 2026-08-28 | Release: the mechanism is shared, the prose is not — **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) |
| [0018](0018-a-renovate-preset-named-for-its-tier.md) | 2026-08-28 | Renovate: a preset in this repository, named for its tier |
| [0019](0019-a-package-that-ships-a-tool-links-its-own-binary.md) | 2026-08-28 | What the first consumer's adoption cost; a package that ships a tool links its own binary |
| [0020](0020-declared-at-what-a-consumer-can-pass-today.md) | 2026-08-29 | The application tier is declared at what a consumer can pass today, with the ratchet recorded |
| [0021](0021-ci-is-a-forge-companion-not-part-of-the-tier.md) | 2026-08-29 | CI is a forge companion, not part of the tier — **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) |
| [0022](0022-the-application-tier-measured-cost.md) | 2026-08-29 | The application tier's measured cost, and its PHPStan floor of 9 |
| [0023](0023-phpunit-eight-flags-and-a-two-schema-template.md) | 2026-08-29 | PHPUnit: eight flags, and a template written for two schemas |
| [0024](0024-psalm-is-not-shipped-and-find-unused-code-is-reversed.md) | 2026-08-29 | Psalm is not shipped in the application tier, and the `findUnusedCode` reasoning is reversed |
| [0025](0025-ecs-is-not-shipped-in-the-application-tier.md) | 2026-08-29 | ECS is not shipped in the application tier, and the fixer families are the reason |
| [0026](0026-editorconfig-cli-needs-no-config-file.md) | 2026-08-29 | `armin/editorconfig-cli` needs no config file, measured |
| [0027](0027-app-outdated-is-declared-and-not-aggregated.md) | 2026-08-29 | `app-outdated` is declared, and deliberately not aggregated — **Partly replaced** by [0035](0035-app-outdated-stays-out-of-what-the-standard-aggregates.md) |
| [0028](0028-roave-security-advisories-in-both-tiers.md) | 2026-08-29 | `roave/security-advisories` is settled in both tiers |
| [0029](0029-the-first-collision-between-two-standards.md) | 2026-08-29 | The first collision between two standards, and it is silent — **Replaced** by [0033](0033-two-standards-declaring-one-script-now-add-to-it.md) |
| [0030](0030-per-cs-comes-from-a-prepared-set-and-ecs-carries-the-pin.md) | 2026-09-29 | PER-CS 3.0 now comes from `withPreparedSets(perCs: true)`, and the ECS constraint carries the pin — **Partly replaced** by [0032](0032-per-cs-has-to-load-after-the-prepared-sets.md) |
| [0031](0031-spacing-is-stated-in-the-shared-set.md) | 2026-09-29 | Spacing is stated in the shared set, since `withEditorConfig()` no longer reads anything |
| [0032](0032-per-cs-has-to-load-after-the-prepared-sets.md) | 2026-09-29 | Correction, the same day: PER-CS has to load after the prepared sets — **Partly replaced** by [0044](0044-the-ecs-floor-is-13-3-2.md) |
| [0033](0033-two-standards-declaring-one-script-now-add-to-it.md) | 2026-09-29 | Two standards declaring one script now add to it |
| [0034](0034-adoption-keeps-a-consumers-own-script-commands.md) | 2026-09-29 | Adoption keeps a consumer's own script commands, and the standard documents the cleanup |
| [0035](0035-app-outdated-stays-out-of-what-the-standard-aggregates.md) | 2026-09-29 | `app-outdated` stays out of what the standard aggregates, not out of every `app-checks` |
| [0036](0036-the-package-tier-ships-an-export-ignore-block.md) | 2026-09-30 | The package tier ships an export-ignore block |
| [0037](0037-this-repositorys-renovate-config-reads-templates.md) | 2026-09-30 | This repository's renovate config reads `templates/` |
| [0038](0038-the-bitbucket-image-is-left-to-the-application-tiers-floor.md) | 2026-09-30 | The Bitbucket template's image is left to the application tier's floor |
| [0039](0039-actions-move-to-their-node-24-majors.md) | 2026-09-30 | The shipped workflows' actions move to their Node 24 majors |
| [0040](0040-the-runner-label-is-pinned-to-ubuntu-2604.md) | 2026-09-30 | The runner label is pinned, to `ubuntu-26.04` |
| [0041](0041-the-package-tier-requires-phpunit-13.md) | 2026-09-30 | The package tier requires PHPUnit 13 |
| [0042](0042-a-weeks-wait-config-migration-and-php-left-to-the-standard.md) | 2026-09-30 | The package preset: a week's wait, config migration, and PHP left to the standard |
| [0043](0043-libraries-still-commit-no-lock.md) | 2026-09-30 | Libraries still commit no lock |
| [0044](0044-the-ecs-floor-is-13-3-2.md) | 2026-09-30 | The ECS floor is 13.3.2 |
| [0045](0045-libraries-test-their-lowest-dependencies.md) | 2026-09-30 | Libraries test their lowest dependencies: a second job runs the tests at the lowest versions the manifest allows |
| [0046](0046-the-preset-widens-a-librarys-runtime-constraints.md) | 2026-09-30 | The preset widens a library's runtime constraints |
| [0047](0047-the-preset-flags-abandoned-dependencies.md) | 2026-09-30 | The preset flags abandoned dependencies: `abandonments:recommended`, kept although it rarely has the data |
| [0048](0048-the-github-workflows-are-held-to-containment.md) | 2026-09-30 | The shipped GitHub workflows are `GitHubWorkflow` rules, not managed blocks |
| [0049](0049-every-template-step-carries-an-id.md) | 2026-09-30 | Every template step carries an `id` |
| [0050](0050-the-first-sync-takes-over-the-old-blocks.md) | 2026-09-30 | The first sync takes over the old workflow blocks |
| [0051](0051-this-release-requires-engine-0-4-and-is-0-4-0.md) | 2026-09-30 | This release requires engine `^0.4`, and is 0.4.0 |
| [0052](0052-the-roadmap-is-a-folder-of-items.md) | 2026-12-22 | The roadmap is a folder of numbered items |
| [0053](0053-decisions-are-numbered-records.md) | 2026-12-22 | Decisions are numbered records |
| [0054](0054-rector-follows-its-2-9-set-layout-from-2-9-7.md) | 2026-12-22 | Rector follows its 2.9 set layout, from 2.9.7 |
