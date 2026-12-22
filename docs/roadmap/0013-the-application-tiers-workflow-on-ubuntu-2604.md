# The application tier's GitHub workflow has never run on `ubuntu-26.04`

No CI this standard owns runs `ProjectGitHubStandard`'s workflow, so PHP 8.2 on the pinned runner, whose image preinstalls 8.5 and leaves `setup-php` to install 8.2, is untried ([decision 0040](../decisions/0040-the-runner-label-is-pinned-to-ubuntu-2604.md)).
The package tier's workflow runs on it in this repository's own CI and passes.

Trigger: the first application declaring `ProjectGitHubStandard`, whose first CI run is the check, or the tier's PHP floor rising to 8.5, whichever comes first, since 8.5 on that runner is what this repository's CI already runs.
