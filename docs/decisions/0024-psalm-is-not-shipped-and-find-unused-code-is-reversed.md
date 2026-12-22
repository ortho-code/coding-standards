# Psalm is not shipped in the application tier, and the `findUnusedCode` reasoning is reversed

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier; [roadmap 0003](../roadmap/0003-psalm-in-the-application-tier.md)

## Decision

The application does not use Psalm, and the tier does not add it.
The measured floor it could adopt — errorLevel 6, reachable with a single `psalm --alter --issues=MissingOverrideAttribute` sweep — is recorded in the roadmap so the cost is known when it is picked up.

More importantly, this **supersedes the `findUnusedCode` reasoning in [0001](0001-split-by-consumer-kind-in-one-composer-package.md)**, which made it the headline example of why the tiers split: right for an application, noise for a library.
Measured, that is wrong.
Turning it on adds 60 findings, and **all 20 `UnusedClass` entries are framework- or test-runner-instantiated** — 10 test classes, 5 controllers, 3 template extensions, 1 event subscriber, 1 constraint validator.
Not one is real dead code.
The library rationale — public API uncalled from inside — has an exact analogue in a dependency-injected application, where the container is the caller Psalm cannot see.
It could only be turned on together with a framework-aware plugin, which belongs to a framework standard rather than to a tier.

The tier split still earns its keep; the lock file, the PHP floor, the analyser set and the CI shape all differ.
It is only this one example that did not survive contact with a real application.
