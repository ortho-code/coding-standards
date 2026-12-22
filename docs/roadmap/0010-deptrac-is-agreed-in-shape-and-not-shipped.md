# Deptrac is agreed in shape and not shipped

The decision, taken while the tiers were being designed, was a tool requirement and a check-script entry with **no depfile template**: a layerless depfile analyses clean — exit 0, zero violations, zero uncovered, and still exit 0 under `--fail-on-uncovered` — so requiring deptrac org-wide imposes no shared layer model, and a consumer with no depfile fails loudly until it declares its own layers.
No phase ever landed it, which is why it appears here rather than in the decision records.

Trigger: none needed — it is a family to pick up, and the upgrade path if shared layers ever appear is the engine's import rule pointing at a shared template.
