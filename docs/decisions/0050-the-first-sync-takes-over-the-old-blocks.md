# The first sync takes over the old workflow blocks

- **Date:** 2026-09-30 (the GitHub workflows are held to containment)
- **Area:** [README](../../README.md), upgrading

## Decision

Each rule names `ortho-code` as the block it replaces, so the first sync on this release removes that block's two marker lines, keeps the content, and adds the step ids.
Tests pin that label against each workflow in its earlier form, since the label and the takeover state the same thing twice.
Measured in this repository, against the engine's working copy and again against the released 0.4.0: the first sync removed the markers from both workflows, added ten ids, and every check passed.
The takeover stays until a release raises the engine requirement again ([roadmap](../roadmap/0016-dropping-the-takeover-of-the-old-workflow-blocks.md)); it costs nothing once no block is left to find.
