# A generic seed-if-absent rule, for changelogs and their like

The release family shipped the workflow as a managed block and left `CHANGELOG.md` to each repository ([decision 0017](../decisions/0017-release-the-mechanism-is-shared-the-prose-is-not.md)).
Seeding one has no rule today: the engine's one-shot seeds are all tool-specific, and a managed block is wrong for a file of human prose that must not carry markers.

Trigger: a second repository where starting the changelog by hand is friction rather than a one-line chore.
