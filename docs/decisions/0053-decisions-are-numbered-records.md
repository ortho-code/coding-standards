# Decisions are numbered records

- **Date:** 2026-12-22
- **Area:** [decisions/](README.md)

## Decision

The single, dated, append-only `decisions.md` became `decisions/`: one numbered file per decision, numbered by the date it was made, each stating the decision, why, and what was turned down.
A record is never rewritten: a later record that changes it says so, and the earlier one is marked **Replaced** or **Partly replaced** with the part that no longer holds, linking forward.

The file's decisions were rewritten into records once, on this date: the text moved as it stood, with only the headings and one sentence per line changed; a measurement that backs a decision went into that decision's record.

## Why

The file grouped decisions under the date they were agreed, so a later change was a note pointing back at an earlier section rather than a mark on that section, and a decision had no link of its own beyond a heading anchor.
A record per decision gets a stable link and an index that lists every decision with its date, and the engine's record took the same shape the same day.

## Turned down

- Starting records from this date and freezing the file: decisions would then have two homes, and the older ones no index.
