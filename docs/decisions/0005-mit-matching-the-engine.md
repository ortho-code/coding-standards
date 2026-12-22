# MIT, matching the engine

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

The package is MIT-licensed.

## Why

The package is config templates plus a thin declaration class, and its second job is to be what another organisation copies as a starting point; MIT removes every obstacle to that and is what consumers expect from composer metadata.

## Turned down

- CC0-1.0: defensible for barely-copyrightable config, but unusual in composer metadata, distrusted by some corporate policies, and the parts that clearly are copyrightable (the standard classes, the prose) are what MIT covers cleanly.
- Apache-2.0: heavier than anything here needs.
- `proprietary`: contradicts publishing.
