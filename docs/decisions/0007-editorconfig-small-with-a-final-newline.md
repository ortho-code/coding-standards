# `.editorconfig`: small, with `insert_final_newline = true`

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

The shipped block is eight settings, an `[*.md]` exception for trailing whitespace, and two-space indentation for `json`/`yaml`/`yml`/`neon`.
An IDE-exported `.editorconfig` of several hundred lines is what repositories tend to carry; the standard deliberately ships a file a person can read.

`max_line_length` is absent on purpose: a large value is a non-constraint, and any real value fights writing prose one sentence per line.

The global `insert_final_newline` is `true`, which inverts what existing repositories declared, and the `[*.php]` override disappears as redundant.

## Why

POSIX defines a line as ending in a newline, git and diff both mark its absence, and that marker becomes noise in every diff that touches the last line; PSR-12 restates it for PHP.
*Evidence*: of 442 tracked non-empty files in the first consumer, exactly **3** lacked a final newline — and they were precisely the files the old `false` applied to.
The declaration described 3 files and misdescribed 439.
