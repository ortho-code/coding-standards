# Adoption keeps a consumer's own script commands, and the standard documents the cleanup

- **Date:** 2026-09-29 (adopting on the 0.3 engine)
- **Area:** [README](../../README.md), usage

## Decision

From engine 0.3 a `ComposerScript` declares commands a script runs rather than owning the whole script: every declared command is enforced present, and every other command in the script is the consumer's and stays.
A repository adopting the standard over scripts it already has under the same names therefore keeps its old command after the declared one — `["phpstan analyse", "php vendor/bin/phpstan --memory-limit=256M"]` runs the analyser twice until the repository deletes its line.

*Measured* on the application tier's first consumer, an existing Symfony application on Bitbucket, with its current `scripts` section synced in a scratch copy: **ten of its ten tool scripts** keep a command of their own beside the declared one — `app-phpstan`, `app-run-tests`, `app-ec` and `app-ec-fix`, `app-csfixer` and `app-csfixer-fix`, `app-phpcs` and `app-phpcs-fix`, `app-rector` and `app-rector-fix`.
Until they are deleted, CI runs each tool twice, and the old runs use the repository's previous flags and configs, so they can fail for reasons the standard no longer has.

**The standard documents the cleanup rather than working around it**: the README's usage section tells an adopter to review the synced `scripts` and delete their own line wherever it runs the same tool.
The engine's behaviour is deliberate — it never removes what a repository wrote and retracts only what it recorded declaring — and its drift report already names every line it kept.

## Turned down

- `acceptsArguments` on the tool scripts to absorb the old commands: they are spelled differently (`php vendor/bin/phpstan …` is not `phpstan analyse` followed by arguments), so tolerance would not match them, and it would open the scripts to weakening flags besides.
- Leaving it to the drift report alone: it names the kept lines one script at a time, which does not tell an adopter up front that every tool script needs the same look.
