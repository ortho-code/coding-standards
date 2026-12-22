# `armin/editorconfig-cli`, the family that makes the synced `.editorconfig` enforced rather than advisory

Researched 2026-08-29 and **deferred on priority, not on doubt**: the design below is settled and measured, and the work is a normal family tranche whenever it is picked up.

**The application tier ships it since 2026-08-29** ([decision 0026](../decisions/0026-editorconfig-cli-needs-no-config-file.md)), so what is left here is the package tier and the `.editorconfig` template change the numbers below argue for.
One finding from that tranche belongs to both: the family needs **no finder-config file**, because `ec -e vendor -e node_modules -e var` matches a directory name at any depth and reproduces a Symfony Finder config byte for byte.
Bare `ec` is not equivalent — it reports issues under a committed compiled-asset tree, since `ec` excludes only what `.gitignore` excludes.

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

*Two facts about `ec` worth keeping.* `[*.md] trim_trailing_whitespace = false` exempts *lines* but not the *end of file* — read from `Validator`, the line rule is built only when the value is true, while the file-level rtrim rule is built whenever the property is set at all, whatever its value.
So under `ec` no file may end in a blank line, markdown included.
And `--skip` cannot rescue a rule: `ec`'s skip map inverts two of its own entries, so the valid option name is rewritten into an invalid one and rejected (2.0.1 through 2.2.1).

*Adoption cost for the first consumer, applied and inspected*: six auto-fixed changes — one trailing blank line removed from each of five history documents, and a final newline added to `docker-compose.yml`.
