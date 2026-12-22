# The package tier requires PHPUnit 13

- **Date:** 2026-09-30
- **Area:** [README](../../README.md), the package tier

## Decision

The floor moves to `^13`, now that Psalm installs beside it.
This supersedes the floor in [0010](0010-phpunit-thirteen-strictness-flags.md); the thirteen flags are unchanged.
`^12` was chosen while Psalm 6.14 to 6.16, the first lines to run on PHP 8.5, could not install beside PHPUnit 13.2 and later over `sebastian/diff`; Psalm 6.17.0 accepts the major those need.
Measured in this repository and the engine on PHPUnit 13.3.6 beside Psalm 6.19.1: every check passes, and `phpunit --validate-configuration` accepts both configs, so all thirteen flags exist in 13.
PHPUnit 13 needs PHP 8.4.1, below the tier's `^8.5`.
With the move, every tool floor the tier declares sits on its current major.

## Turned down

- Keeping `^12`: as a floor it holds nobody back from 13, but with its reason gone it only leaves each library on the older major until it moves by itself.
