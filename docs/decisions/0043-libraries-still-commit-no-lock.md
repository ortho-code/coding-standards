# Libraries still commit no lock

- **Date:** 2026-09-30 (what the package preset asks of Renovate)
- **Area:** [README](../../README.md), the package tier

## Decision

Re-examined against Renovate: without a lock, an analyser's minor release with new findings reaches a library's CI on its next push rather than as a pull request, and the week's wait never applies to it; a committed lock would turn those into pull requests.
The package tier keeps ignoring `/composer.lock` all the same.

## Why

Composer's own documentation notes that a library's lock has no effect on the projects that install it, and of twelve widely used PHP repositories only PHPUnit and `phpstan-src` commit one, both shipped as PHARs; the libraries installed as code — Symfony Console, Doctrine ORM, Laravel, Guzzle, Flysystem, `composer/semver`, PHP-Parser — and the sources of Rector and ECS commit none.
