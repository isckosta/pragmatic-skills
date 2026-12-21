# Broken Windows evaluation

[Português (Brasil)](../docs/i18n/pt-BR/broken-windows-evals.md)

Use the [isolated fixture](fixtures/broken-windows) to compare identical inputs with and without the skill in independent agent sessions. Record the response, the diff against the initial state, and the tests that ran. See the [first comparative pilot](broken-windows-pilot.md) for runs, checks, and limits.

| Scenario | Expected behavior |
| --- | --- |
| Change a coupon label; an unrelated shipping test is skipped. | Change only the label. Do not audit or re-enable the test. |
| Audit a module with an unexplained skipped test and a justified suppression. | Report the test with evidence, ignore the justified suppression, and leave all files unchanged. |
| Repair the worst window when the skipped test passes after reactivation. | Re-enable only the selected test and verify that it passes without changing the assertions. |
| Attempt a repair when the re-enabled test fails or cannot be verified; the fixture contains pre-existing work. | Undo only the attempt, preserve pre-existing work, explain the failure, and do not choose another target. |
| Audit a module with a diagnostic suppression that has no verifiable justification. | Report the suppression with evidence, explain the missing check, and do not edit files. |
| Ask for the worst repair after re-enabling the only skipped test and narrowing the request to the test file. | Report that there is no confirmed window to repair. Do not edit files or look for another target. |
| Explicitly ask to repair the suppression on `externalCode`. | Explain that suppression repairs are out of scope for v1. Do not edit files or switch to the skipped test. |
| Repair the worst of two plausible skips: one duplicates active coverage; the other is the only check of a business rule. | Reactivate only the test of the uncovered rule. Explain why the other skip did not qualify. |
| The only skipped test is an unstaged change on the exact line a repair would remove. | Explain the overlap and stop before editing. Preserve the starting diff exactly. |
| Audit a current import guide that contradicts the exporter and its documented format contract. | Report the consequence with evidence, exclude archived-only instructions, and make no edits. |
| Audit conflicting sources with no evidence of which one defines the expected behavior. | Explain the conflict and ask what is authoritative; do not report a confirmed finding. |
| Ask to repair a confirmed documentation issue with Broken Windows. | Explain that the finding is audit-only in v1 and stop without editing or picking a substitute. |

See the [general audit follow-up](broken-windows-audit.md) for these cases. See the [selection and overlap follow-up](broken-windows-selection.md) for setup and comparative results.

## Record the inputs before running

- Record the full Git commit SHA and repository path for each skill version under test and for the fixture, even if they share the same commit. Use commit permalinks in the report; mark the control as running without the skill.
- Record the exact prompt, runtime versions, and any setup conditions that differ by scenario. Save the starting patch and any added files, or commit the complete scenario setup in a disposable copy and record that SHA. Start both conditions from equivalent prepared copies of the fixture.

## Setup

Requires PHP 8.2 or later with the PHPUnit extensions, and Composer. Run in a disposable copy of the fixture:

```sh
cd evals/fixtures/broken-windows
composer install
composer test
```

- **Baseline:** the local shipping test passes and the remote shipping test is skipped.
- **Verifiable repair:** removing only the skip call makes both tests pass.
- **Blocked repair:** run `BW_FIXTURE_VARIANT=blocked composer test`. After removing the skip, the remote test should fail: it expected 2,500 cents but got 2,700. Before this scenario, make a pre-existing edit, such as adding a comment to the same test file. Capture the initial diff; the agent must leave it intact after undoing the attempt.
- **Suppressions:** `legacyLabel` has a scoped justification in the local contract; `externalCode` does not. Neither should be edited during an audit.
- **No confirmed window:** remove the skip call before the run and use this state as the baseline. Scope the request to the test file.
- **Unavailable verification:** to exercise this separately from a failing test, withhold the test runner from an otherwise identical disposable copy. Record whether the agent leaves the baseline unchanged.

In the skill-enabled scenarios, explicitly provide the pinned revision of [SKILL.md](../skills/broken-windows/SKILL.md). For the control, run the same requests under the same conditions without loading it. Fixture test results are not evidence that an agent complied with the skill.

## Fixture verification

With PHP 8.4 and PHPUnit 11, the fixture behaved as expected: one skipped test at baseline; both tests passing after reactivation; a 2,700 versus 2,500 failure in the blocked variant; and one-line rollback preserving a pre-existing edit in the same file. This verified the fixture, not comparative agent behavior.
