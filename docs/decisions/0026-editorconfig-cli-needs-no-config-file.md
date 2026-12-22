# `armin/editorconfig-cli` needs no config file, measured

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier

## Decision

The consumer runs `ec` through a Symfony Finder config.
It does not need one: `ec -e vendor -e node_modules -e var` produces byte-identical output to that finder config, because `-e` matches a directory *name* at any depth.

Bare `ec` is **not** equivalent — it reports 4 issues under a compiled asset tree, because `ec` excludes what `.gitignore` excludes and that tree is committed.
So the excludes are load-bearing, and they fit in the script.
The family is therefore a requirement plus two scripts, with no template and no new engine rule.
