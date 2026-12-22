# Renovate, six things left open

The Renovate app runs on this repository and the engine's since 2026-09-30, and opens its updates as pull requests.

*Preset indirection versus syncing the rules directly.* Writing the rules into each consumer's own renovate config rather than pointing at a shared preset is the preferred direction; both work, and they differ in when a change propagates.
A preset changes for every consumer the moment the bot next runs, with no sync and no pull request; synced rules need a sync per repository but need no forge fetch and are readable in the repository.
Doing it needs a new engine rule family — nothing today writes arbitrary renovate settings, only the `extends` entry.

*Updates to a consumer's Bitbucket pipeline block.*
The bot reads a consumer's synced pipeline like any other, so an image update there arrives as a pull request that fails `sync --check`, because a managed block changes only through a release of this package.
Either the preset disables those updates for the files the standard manages, which ties the preset to the templates' destination paths, or the failing pull request stays as the signal that a release is due.
The failing pull request is the preferred answer, to be checked against the first one: once the release it waits for is out, its edit should be exactly what a sync writes, which makes merging it the consumer's sync.
The GitHub workflows left this item in 0.4.0: their action and runner versions are minimums, so the bot's update passes as it is.
Trigger: the first such pull request.

*GitHub Actions digest pinning.*
Renovate's `helpers:pinGitHubActionDigests` would pin every action to a commit with its version in a comment, which the engine reads as that version, so a pinned workflow still holds the declared one and a bot's digest update passes.
It waited on how managed blocks take updates, which no longer applies; what is open is whether the package preset asks for it.
Trigger: none needed — a preset decision to take.

*A release that changes synced content.*
How it reaches a consumer depends on the lock.
A library commits none, so a release inside its constraint arrives with no pull request at all: its next CI run installs the release and fails `sync --check` until someone syncs, and no bot setting changes that.
An application commits its lock, so the release arrives as a composer update pull request, and nothing runs `sync` on that branch, so it fails `sync --check` until someone syncs on it.
The hosted app runs only an undocumented set of approved commands after an upgrade; an open-source project can ask Mend to allowlist one, at Mend's discretion, and a self-hosted bot can run any.
0.3.1 was the first such release, and the engine repository was synced to it the same day.
Trigger: the first application that runs the bot and receives such a release.

*Grouping and automerging in-range upgrades belong to an application preset, not this one.*
A library commits no lock, and Renovate's composer default then opens a pull request only when a release falls outside the manifest's constraint, which in practice means a new major; a release inside it changes nothing in the repository, and the next CI run installs it.
So the package preset has no patch or minor upgrades to group or automerge.
An application commits its lock and gets a lock-only pull request for every release inside its constraints, which is where grouping `require-dev` upgrades and automerging their patches and minors are worth deciding.
A known shape to start from: patch and minor upgrades grouped per dependency type, the development group automerged, the analysers kept out of automerge because their minors surface new findings, and composer's lock maintenance left off, because Composer has no release-age setting and a full regeneration would bypass any release-age wait.
Trigger: the first application that runs the bot, the same as the release item above.

*Whether the hosted app reaches Bitbucket at all.*
Three items above assume it does: updates to the Bitbucket pipeline block arise only in a Bitbucket repository, and the release and grouping items wait on an application running the bot, while the tier's first consumer is on Bitbucket.
The app runs here as a GitHub app; whether Mend's hosted app serves Bitbucket Cloud repositories, or such a repository needs a self-hosted bot, is not researched.
Trigger: the first application on Bitbucket to adopt the tier, before any of those three is taken up.
