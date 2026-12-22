# The extraction of `OrthoCodeStandard`

Both tiers exist now, so the overlap is visible and the base can be extracted from them rather than designed ahead of them ([decision 0001](../decisions/0001-split-by-consumer-kind-in-one-composer-package.md)).
What is genuinely shared today: the `.editorconfig` block, `treatPhpDocTypesAsCertain: false`, `sort-packages`, `roave/security-advisories`, the sync scripts, and the shape of every `app-*` entry point.
What is not, and should stay per tier: the lock file in `.gitignore`, the export-ignore block in `.gitattributes`, which only a library needs, the PHP floor, the PHPStan level, the analyser set, and CI.
Read [0015, moving a template](0015-moving-a-template-is-free-once-consumers-run-engine-0-4.md), before starting — it constrains how the extraction may move files.
