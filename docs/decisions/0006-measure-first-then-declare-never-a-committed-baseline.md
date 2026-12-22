# Measure first, then declare; never a committed baseline

- **Date:** 2026-08-28 (the package tier)
- **Area:** [authoring.md](../authoring.md)

## Decision

For the mechanical tools — ECS and Rector — the target is declared and the code is fixed (`ecs check --fix`, `rector process`).
For the analysers the floor is **measured before it is written**: run the tool against a real consumer, read the numbers, then declare the floor and record the next rung as a ratchet.

## Turned down

- Committed baseline files: they are a per-repository artefact a shared standard cannot manage, and they rot silently.
