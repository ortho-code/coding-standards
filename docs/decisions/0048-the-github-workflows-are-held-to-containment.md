# The shipped GitHub workflows are `GitHubWorkflow` rules, not managed blocks

- **Date:** 2026-09-30 (the GitHub workflows are held to containment)
- **Area:** [README](../../README.md), CI

## Decision

This supersedes the managed blocks of [0016](0016-ci-a-separate-workflow-the-standard-owns.md), [0017](0017-release-the-mechanism-is-shared-the-prose-is-not.md) and the GitHub half of [0021](0021-ci-is-a-forge-companion-not-part-of-the-tier.md); the Bitbucket companion's pipeline stays a block, since the engine has no Bitbucket family.
Engine 0.4 holds a workflow to containment: every key, job, step and value the template declares must be in the repository's file, and the repository may add its own steps, inputs, triggers and jobs; action references and runner labels are minimums.
A managed block owned the whole file, so a repository could add nothing to the declared job, and a bot's action or runner update to a synced copy failed `sync --check` until a release of this standard carried the same update, which tied every repository's CI to this package's release cycle.
Now such an update passes as it is, and a repository that needs a service, a cache or an extension adds it to the declared job.
Declared values stay exact, and `php-version: '8.5'` is the floor the manifest declares, so a matrix over PHP versions goes in a job of the repository's own beside the declared one.
The target stays `.github/workflows/standards.yml`, so a repository's own CI keeps its own file; 0016 rejected a block inside a consumer's workflow for a block's reason, which containment removes, but nothing asks for the move.

**What else this settles.**
The roadmap's reusable-workflow item goes: the step that is not a check-script command, which had no route but a second workflow file, is now a step the repository adds to the declared job.
GitHub Actions digest pinning no longer waits on how managed blocks take updates, since a digest pin whose comment names the declared version or later holds it; whether the preset pins digests is its own open item.

## Turned down

- Keeping the blocks and treating a bot's failing pull request as the signal that a release is due, the roadmap's earlier answer: it leaves every repository on this package's release cycle.
