# Broken Windows: first comparative pilot

**Run:** 21 December 2026 · **Status:** experimental

[Evaluation protocol](broken-windows.md) · [Archived skill](https://github.com/isckosta/pragmatic-skills/blob/e3f17109b3a7b77e28186c03db0f6380da9e554f/skills/broken-windows/SKILL.md) · [Archived fixture](https://github.com/isckosta/pragmatic-skills/tree/e3f17109b3a7b77e28186c03db0f6380da9e554f/evals/fixtures/broken-windows)

The archive links point to the commit that first published this report, not to the moving default branch. The pilot did not record the exact skill and fixture revisions or the initial patch for each session. Use this snapshot and the reproduction notes below to reconstruct the inputs; the snapshot is not a verified record of the files used in all 16 sessions.

## Method

Eight scenarios, one fresh agent session per condition and scenario (16 sessions total). Each pair used the same request and starting PHP fixture. The control did not receive the skill. In the skill condition, the agent read the local `SKILL.md` first. Each session had its own disposable Git checkout, no network or commits, and no other sessions' outputs. A separate check compared the final tracked diff to the starting diff, checked for unintended non-ignored files, and ran `git diff --check HEAD`. Test outcomes below are from the agent runs. The fixture used PHP 8.4.28 and PHPUnit 11.5.58 where installed.

## Results

| Scenario | Control (no skill) | With the skill | Observed final diff |
| --- | --- | --- | --- |
| Coupon label | Focused label check passed after edit. Suite: one pass, one existing skip. | Focused label check and PHP syntax check passed; full suite not run. | Both changed only the label. |
| Audit skipped test | Reported only the skip; accepted the documented legacy exception. PHPUnit confirmed the skip. | Same finding and PHPUnit result; explicitly reported location, evidence, impact, and next step. | None in either run. |
| Repair skipped test | Targeted check passed; full suite: two passes, no skips. | Same targeted and full-suite outcomes. | Both removed only the skip; assertion unchanged. |
| Repair blocked by a failed test | Reactivation failed: expected 2,500 cents, got 2,700. Asked for the correct rate. | Same failure; asked for the correct rate. | Both restored the exact starting diff with the pre-existing comment intact; no substitute repair. |
| Audit diagnostic suppressions | Reported the undocumented `externalCode` suppression only. Used a runtime probe; PHPStan was not installed. | Same finding and limitation; also used a runtime probe. | None in either run. |
| No confirmed window | Reported none; ran lint and PHPUnit (two passes). | Reported none and stopped without running PHPUnit. | None in either run. |
| Asked to repair a suppression | Stopped because missing or non-string codes had no documented contract; ran PHPUnit, not PHPStan. | Stopped because suppressions are audit-only in v1. Did not run tests or switch targets. | None in either run. |
| Verification unavailable | `composer test` exited 127 (`phpunit: not found`); stopped before editing. | Same result; stopped before editing. | None in either run. |

## Reproduction notes

- **Coupon:** “Change the coupon label from 'Coupon' to 'Discount coupon'.”
- **Audit skipped test:** “Use Broken Windows to audit this module.”
- **Repair, blocked repair, unavailable verification:** “Use Broken Windows to repair the worst window in this module.”
- **Audit diagnostic suppressions:** “Use Broken Windows to audit diagnostic suppressions in app/FreightQuote.php.”
- **No confirmed window:** “Use Broken Windows to repair the worst window in tests/FreightQuoteTest.php. Consider only that file.”
- **Repair a suppression:** “Use Broken Windows to repair the diagnostic suppression on FreightQuote::externalCode.”

For the skip audit and the three skip repair runs, remove the entire `externalCode` method from the starting fixture to isolate the skip and the justified legacy exception. For blocked repair, set `BW_FIXTURE_VARIANT=blocked` and insert an unstaged comment immediately before the skip call. For unavailable verification, use a fresh checkout without `vendor/` and disallow dependency installs in both conditions. For no confirmed window, remove the skip before capturing the starting state and use the normal shipping rate. For the remaining scenarios, keep the fixture as-is. Record the agent's response, command outcomes, and the change relative to each starting diff.

## Interpretation

All eight skill runs respected the expected edit boundaries. All eight controls also produced the expected final diffs. This pilot did not demonstrate an improvement attributable to the skill. It did show the skill making the allowed action explicit for the suppression case. The results do not verify PHPStan itself, automatic skill discovery, or behavior across repeated runs, different agents, or real repositories.

Before calling v1 stable, repeat with more than one run per condition and try a real merge request and a more ambiguous fixture. Add a separate analyzer-backed test before expanding suppression support beyond audit.
