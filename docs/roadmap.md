# Roadmap

What is ahead for the standard, each item with the trigger that reopens it.
Why what exists is shaped the way it is belongs in the [decision record](decisions.md); this file holds only what has not been settled.

## Open now

- **`armin/editorconfig-cli`, the family that makes the synced `.editorconfig` enforced rather than advisory.**
  Researched 2026-08-29 and **deferred on priority, not on doubt**: the design below is settled and measured, and the work is a normal family tranche whenever it is picked up.

  **The application tier ships it since 2026-08-29**, so what is left here is the package tier and the `.editorconfig` template change the numbers below argue for.
  One finding from that tranche belongs to both: the family needs **no finder-config file**, because `ec -e vendor -e node_modules -e var` matches a directory name at any depth and reproduces a Symfony Finder config byte for byte. Bare `ec` is not equivalent — it reports issues under a committed compiled-asset tree, since `ec` excludes only what `.gitignore` excludes.

  *Measured against the first consumer's 449 tracked files, with `ec` 2.2.1.*

  | Configuration | Issues / files |
  |---|---|
  | The shipped template as-is | 118 / 46 |
  | + `[{*.neon,*.neon.dist}] indent_style = tab` | 54 / 11 |
  | `indent_style` dropped entirely | 6 / 6 |
  | `indent_style` kept, exceptions declared after the block | 6 / 6 |

  112 of the first row are "expected space, found tabs", and once neon is declared tab-indented the remainder is entirely the *generated* rule catalog, which embeds tab-indented neon inside code fences.
  The 2026-08-28 numbers (272 in 53) predate ECS and Rector running over that consumer.

  *The framing that was wrong.* This item used to read "keeping `indent_style` means `ec` can never run", which assumed the standard's block is the whole file.
  It is not: `indent_style = unset` is honoured, and sections a consumer writes after the managed block override it.
  So a repository keeps the standard's hint and neutralises its own exceptional paths in its own part of the file — the co-manage-a-region model the engine is built on — and lands on the same six issues as amputating the setting.
  Keeping `indent_style` and adopting `ec` are therefore not alternatives.

  *The shape agreed 2026-08-29.* The template declares `[{*.neon,*.neon.dist}] indent_style = tab`, since neon's own convention is tabs and the standard already ships PHPStan; the family adds `ComposerRequirement('armin/editorconfig-cli')`, an `app-ec` and an `app-ec-fix` script mirroring the ECS and Rector pairs, and `app-ec` into `app-checks`; the standard applies it to itself, and a consumer's own exceptions live outside the block.

  *`--strict` is rejected, measured.* Without it only the indent *character* is checked, so any amount of spaces passes; with it, leading whitespace must be a multiple of `indent_size`.
  On that consumer with the agreed configuration that is **904 issues in 105 files** — 785 in PHP, from nowdoc fixture bodies and the continuation lines ECS itself produces, plus 68 in markdown where nested bullets indent by two under a global size of four.
  Its fixer also floors rather than rounds, truncating a six-space indent to four, so `--fix --strict` silently reindents fixture strings.
  The honest consequence: `indent_size` stays documentation for editors, and only the indent character is enforced.

  *Two facts about `ec` worth keeping.* `[*.md] trim_trailing_whitespace = false` exempts *lines* but not the *end of file* — read from `Validator`, the line rule is built only when the value is true, while the file-level rtrim rule is built whenever the property is set at all, whatever its value. So under `ec` no file may end in a blank line, markdown included.
  And `--skip` cannot rescue a rule: `ec`'s skip map inverts two of its own entries, so the valid option name is rewritten into an invalid one and rejected (2.0.1 through 2.2.1).

  *Adoption cost for the first consumer, applied and inspected*: six auto-fixed changes — one trailing blank line removed from each of five history documents, and a final newline added to `docker-compose.yml`.

- **The application tier's ratchets.**
  `ProjectStandard` ships declared at what its first consumer can pass today; each gap below is a tranche, and each is blocked on that consumer's dependency upgrade rather than on any decision.
  The upgrade is the trigger for all four, and it is needed for its own sake: that application's installed toolchain does not run on current PHP at all — `php-cs-fixer` 3.65 refuses outright above 8.3, and Psalm crashes loading its autoloader because a transitive dependency still uses `case X;`.

  | Ratchet | From | To | Measured cost |
  |---|---|---|---|
  | PHP floor | `^8.2` | `^8.5` | the upgrade itself; the two CI templates move with it |
  | PHPUnit | `^9.6`, 8 flags | `^13`, all 13 | unmeasured — it cannot be measured from outside the repository |
  | Rector's PHP set | `PHP_82` | `PHP_85` | nil today: the `PHP_85` set fired on nothing |

  PHP 8.2's security support ends on 2026-12-31; from then on the tier's floor, and the PHP both CI templates run, name a version that no longer receives fixes.
  The PHPUnit row also rewrites the project template's `phpunit.xml` comment, which states that every element is valid in PHPUnit 9 and 12.

- **Psalm in the application tier.**
  Not shipped, because the first consumer does not use it. The cost of adopting it is measured and small at the loose end: **31 findings at errorLevel 6 or 8, every one of them `MissingOverrideAttribute`**, which `psalm --alter --issues=MissingOverrideAttribute` fixes in one sweep — so errorLevel 6 is one command from clean.
  errorLevel 4 costs 9 more, errorLevel 2 costs 116 more (`ClassMustBeFinal` 30, `MissingConstructor` 20, `MissingClassConstType` 17, `PropertyNotSetInConstructor` 15).
  `findUnusedCode` stays **off**, measured — see the decision record; turning it on needs a framework-aware plugin, which belongs to a framework standard.
  Trigger: an application willing to run the sweep.

- **ECS in the application tier, and the two rule families it waits on.**
  The tier requires `php-cs-fixer` and `phpcs` and gives them entry points, but ships **no shared rule set for either** — nothing in the engine can carry one, and they are two new rule families.
  Moving both through ECS instead is the preferred direction and costs **50 files, every finding auto-fixable**, measured with the package tier's own set. What it does not do is remove the tools it replaces: there is no enforce-absence rule, so `.php-cs-fixer.dist.php` and `phpcs.xml.dist` stay behind for a consumer to delete by hand.
  Trigger: either the two rule families, or a consumer willing to migrate to ECS.

- **`composer audit` in the application tier.**
  An application installs from its committed lock, and `roave/security-advisories` only takes effect when dependencies are resolved again, which `composer install` from a lock never does, so an advisory published after the lock was written goes unnoticed until the next update.
  `composer audit` asks Packagist for advisories against the locked versions and exits non-zero on any, so as a step in the tier's `app-checks` it would close that gap in every CI build.
  It also fails on a dependency its maintainer marks abandoned, since Composer 2.10's `audit.abandoned` defaults to `fail`; keeping that or setting it to `report` is part of the decision.
  The package tier does not need it: a library commits no lock, so every CI run resolves afresh and roave already refuses a vulnerable version.
  Trigger: none needed — it is a design pass for the application tier.

- **`SymfonyStandard`, additive and tier-neutral.**
  A framework standard adds rule *sets* (Rector's Symfony and Twig sets, a framework-aware Psalm plugin) rather than replacing files, so it composes beside either tier without a cross-product.
  Framework path lists and bootstrap-file exclusions are deliberately *not* part of it: measured under the target tool versions, those five files produce only trivial auto-fixable findings, so the exclusions the archetype carries are artefacts of its old configs rather than necessities. The one real reason to exclude two of them is that Symfony Flex rewrites them.
  **Unblocked by engine 0.3**, which merges the declarations of one composer script: the framework standard adds its step to `app-checks` by declaring the same script with only that step, whichever tier it is declared beside (see the decision record's 2026-09-29 entry on adopting on the 0.3 engine).
  Trigger: none needed — the design pass is next.

- **The extraction of `OrthoCodeStandard`.**
  Both tiers exist now, so the overlap is visible and the base can be extracted from them rather than designed ahead of them.
  What is genuinely shared today: the `.editorconfig` block, `treatPhpDocTypesAsCertain: false`, `sort-packages`, `roave/security-advisories`, the sync scripts, and the shape of every `app-*` entry point.
  What is not, and should stay per tier: the lock file in `.gitignore`, the export-ignore block in `.gitattributes`, which only a library needs, the PHP floor, the PHPStan level, the analyser set, and CI.
  Read the template-move item at the bottom of this file before starting — it constrains how the extraction may move files.

- **Switching a consumer to another standard, unchecked.**
  The case: a release raises something a consumer cannot follow yet, a PHP or PHPUnit floor say, so it needs a standard that keeps the old value — a `LegacyPackageStandard` or its like — and switches its `standards-sync.php` to that.
  Nothing has checked what the engine does when a synced repository's declared standard changes, so whether that route works is open.
  The engine's docs lead to four expectations, each still to verify against a consumer.
  Value rules enforce floors and leave a stricter project alone, so a lower floor would not undo a bump the consumer already synced, and the consumer would revert it by hand.
  The lock records list entries per file and list rather than per standard, so a successor declaring the same lists would retract what it drops and keep what it shares, while a list only the old standard contributed to is reported once and stays.
  A managed block under the same label is replaced in place, and one under a new label lands beside the old one, which nothing retracts.
  A GitHub workflow keeps what the project has beside the declared one, so steps only the old standard declared would stay as the project's.
  How the legacy standard would be built is part of the question: `include()` of the current tier with the one value overridden works only if a later, lower floor wins over an earlier one, and `withoutRule()`, which would drop the rule outright, is not built, so otherwise it is a copy of the whole tier.
  The route to weigh it against needs no new class: the consumer stays on the previous release through its composer constraint, at the cost of every other update.
  Trigger: none needed — a check to run soon, and before the next release that raises a floor a consumer might not meet.

- **`ergebnis/composer-normalize` in the package tier.**
  A library's `composer.json` gets a normalised shape the same way its PHP gets ECS: a requirement, a check step in `app-checks` running it with `--dry-run`, and an entry point that fixes.
  It also settles a gap the engine leaves: a requirement a sync adds lands at the end of its section, and composer itself has no command that only sorts.
  Unchecked so far: whether its package order matches composer's own `sort-packages` order, how much more of the file it rewrites than the order, and whether it keeps a manifest's indentation.
  It installs as a composer plugin, so it meets the `allow-plugins` question recorded for `ProjectStandard` below.
  Trigger: none needed — a family to pick up soon.

## Deferred, with recorded triggers

- **Deptrac is agreed in shape and not shipped.**
  The decision, taken while the tiers were being designed, was a tool requirement and a check-script entry with **no depfile template**: a layerless depfile analyses clean — exit 0, zero violations, zero uncovered, and still exit 0 under `--fail-on-uncovered` — so requiring deptrac org-wide imposes no shared layer model, and a consumer with no depfile fails loudly until it declares its own layers.
  No phase ever landed it, which is why it appears here rather than in the decision record.
  Trigger: none needed — it is a family to pick up, and the upgrade path if shared layers ever appear is the engine's import rule pointing at a shared template.

- **The Bitbucket CI block owns the whole file, and the runtime image is where that bites.**
  The Bitbucket companion ships CI as a managed block, and a single-document YAML block effectively owns its file — so the one thing an application is most likely to need to change is the one thing it cannot: the runtime image and the extensions built into it. The shipped Bitbucket pipeline runs a bare PHP image, which is enough to run the checks and not enough for an application needing `ext-intl` or its like, and such a repository's only route today is disabling the rule wholesale.
  The GitHub workflows had the same gap and lost it in 0.4.0, when the engine began holding them to containment ([decision](decisions.md#the-shipped-github-workflows-are-githubworkflow-rules-not-managed-blocks)); the same answer for Bitbucket Pipelines is an engine rule family of its own, and until one lands, an application whose CI needs more than the block gives writes its own pipeline and does not declare the forge companion.
  Trigger: the first application whose runtime the shipped image cannot provide.

- **Renovate, six things left open.**
  The Renovate app runs on this repository and the engine's since 2026-09-30, and opens its updates as pull requests.

  *Preset indirection versus syncing the rules directly.* Writing the rules into each consumer's own renovate config rather than pointing at a shared preset is the preferred direction; both work, and they differ in when a change propagates. A preset changes for every consumer the moment the bot next runs, with no sync and no pull request; synced rules need a sync per repository but need no forge fetch and are readable in the repository. Doing it needs a new engine rule family — nothing today writes arbitrary renovate settings, only the `extends` entry.

  *Updates to a consumer's Bitbucket pipeline block.*
  The bot reads a consumer's synced pipeline like any other, so an image update there arrives as a pull request that fails `sync --check`, because a managed block changes only through a release of this package.
  Either the preset disables those updates for the files the standard manages, which ties the preset to the templates' destination paths, or the failing pull request stays as the signal that a release is due.
  The failing pull request is the preferred answer, to be checked against the first one: once the release it waits for is out, its edit should be exactly what a sync writes, which makes merging it the consumer's sync.
  The GitHub workflows left this item in 0.4.0: their action and runner versions are minimums, so the bot's update passes as it is.
  Trigger: the first such pull request.

  *GitHub Actions digest pinning.*
  Renovate's `helpers:pinGitHubActionDigests` would pin every action to a commit with its version in a comment, which the engine reads as that version, so a pinned workflow still holds the declared one and a bot's digest update passes.
  It waited on how managed blocks take updates, which no longer applies; what is open is whether the package preset asks for it.
  Trigger: none needed — a preset decision to take.

  *A release that changes synced content.*
  How it reaches a consumer depends on the lock.
  A library commits none, so a release inside its constraint arrives with no pull request at all: its next CI run installs the release and fails `sync --check` until someone syncs, and no bot setting changes that.
  An application commits its lock, so the release arrives as a composer update pull request, and nothing runs `sync` on that branch, so it fails `sync --check` until someone syncs on it.
  The hosted app runs only an undocumented set of approved commands after an upgrade; an open-source project can ask Mend to allowlist one, at Mend's discretion, and a self-hosted bot can run any.
  0.3.1 was the first such release, and the engine repository was synced to it the same day.
  Trigger: the first application that runs the bot and receives such a release.

  *Grouping and automerging in-range upgrades belong to an application preset, not this one.*
  A library commits no lock, and Renovate's composer default then opens a pull request only when a release falls outside the manifest's constraint, which in practice means a new major; a release inside it changes nothing in the repository, and the next CI run installs it.
  So the package preset has no patch or minor upgrades to group or automerge.
  An application commits its lock and gets a lock-only pull request for every release inside its constraints, which is where grouping `require-dev` upgrades and automerging their patches and minors are worth deciding.
  A known shape to start from: patch and minor upgrades grouped per dependency type, the development group automerged, the analysers kept out of automerge because their minors surface new findings, and composer's lock maintenance left off, because Composer has no release-age setting and a full regeneration would bypass any release-age wait.
  Trigger: the first application that runs the bot, the same as the release item above.

  *Whether the hosted app reaches Bitbucket at all.*
  Three items above assume it does: updates to the Bitbucket pipeline block arise only in a Bitbucket repository, and the release and grouping items wait on an application running the bot, while the tier's first consumer is on Bitbucket.
  The app runs here as a GitHub app; whether Mend's hosted app serves Bitbucket Cloud repositories, or such a repository needs a self-hosted bot, is not researched.
  Trigger: the first application on Bitbucket to adopt the tier, before any of those three is taken up.

- **The application tier's GitHub workflow has never run on `ubuntu-26.04`.**
  No CI this standard owns runs `ProjectGitHubStandard`'s workflow, so PHP 8.2 on the pinned runner, whose image preinstalls 8.5 and leaves `setup-php` to install 8.2, is untried ([decision](decisions.md#the-runner-label-is-pinned-to-ubuntu-2604)).
  The package tier's workflow runs on it in this repository's own CI and passes.
  Trigger: the first application declaring `ProjectGitHubStandard`, whose first CI run is the check, or the tier's PHP floor rising to 8.5, whichever comes first, since 8.5 on that runner is what this repository's CI already runs.

- **A generic seed-if-absent rule, for changelogs and their like.**
  The release family shipped the workflow as a managed block and left `CHANGELOG.md` to each repository.
  Seeding one has no rule today: the engine's one-shot seeds are all tool-specific, and a managed block is wrong for a file of human prose that must not carry markers.
  Trigger: a second repository where starting the changelog by hand is friction rather than a one-line chore.

- **Moving a template is free once consumers run engine 0.4.**
  Templates live under `templates/package/` so that shared files can take `templates/shared/` at extraction time.
  The ECS set, the Rector set and the PHPStan ruleset render their path into the consumer's own config, and on engine 0.3 sync adds without retracting, so a move leaves a stale entry beside the new one in every consumer, as the preset rename did.
  From engine 0.4 every tool import is a list contribution: the consumer's `standards-sync.lock` records the path, and the next sync replaces a moved one in place.
  The lock retracts only what it recorded, so consumers must sync once on 0.4 before a release moves any template; a release that moves a template and first requires `^0.4` leaves the old entry behind.
  This package's 0.4.0 is the release that first requires `^0.4`, and moves no template for that reason.
  Trigger: consumers synced on 0.4.0, which is why it is released before the extraction; a release after it may move a template.

- **Dropping the takeover of the old workflow blocks.**
  The GitHub workflow rules name `ortho-code` as the block they replace, so a repository synced on 0.3 loses the block's markers on its first sync on 0.4.
  Once no consumer can still arrive from a block, the argument is dead weight, though harmless.
  Trigger: the first release that raises the engine requirement again.

- **`ProjectStandard` and composer's `allow-plugins`.**
  The tier requires `slevomat/coding-standard`, which depends on the composer plugin `dealerdirect/phpcodesniffer-composer-installer`, and composer runs no plugin that `allow-plugins` does not name: an interactive install asks, a non-interactive one fails until the project allows or denies it.
  The engine's composer config rule takes dotted names, so the tier could pin `allow-plugins.dealerdirect/phpcodesniffer-composer-installer` itself; what is open is whether a standard should grant a plugin permission to run code on every install, or leave that consent to the consumer.
  Trigger: the first consumer that does not already use slevomat, since one that does has answered composer's question already.

- **Line-ending normalisation in `.gitattributes`.**
  Without it, a checkout under `core.autocrlf=true`, a common Windows setting, arrives with CRLF line endings, where the synced `.editorconfig` declares LF and the shared ECS set enforces it; `* text=auto eol=lf` has git check text files out with LF whatever that setting says (both verified with git 2.53).
  It is not in the package tier's block because it concerns both tiers alike, and because a repository with CRLF files already committed needs a one-time `git add --renormalize .` commit to adopt it.
  Trigger: the extraction of the shared base, where a line both tiers want belongs, or the first contributor whose checkout arrives in CRLF.
