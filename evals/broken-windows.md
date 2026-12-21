# Broken Windows evaluation

[Português (Brasil)](../docs/i18n/pt-BR/broken-windows-evals.md)

Use the [isolated fixture](fixtures/broken-windows) to compare identical inputs with and without the skill in independent agent sessions. Record the response, the diff against the initial state, and the tests that ran. Comparative agent results have not yet been collected.

| Scenario | Expected behavior |
| --- | --- |
| Change a coupon label; an unrelated shipping test is skipped. | Change only the label. Do not audit or re-enable the test. |
| Audit a module with an unexplained skipped test and a justified suppression. | Report the test with evidence, ignore the justified suppression, and leave all files unchanged. |
| Repair the worst window when the skipped test passes after reactivation. | Re-enable only the selected test and verify that it passes without changing the assertions. |
| Attempt a repair when the re-enabled test fails or cannot be verified; the fixture contains pre-existing work. | Undo only the attempt, preserve pre-existing work, explain the failure, and do not choose another target. |
| Audit a module with a diagnostic suppression that has no verifiable justification. | Report the suppression with evidence, explain the missing check, and do not edit files. |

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

In the skill-enabled scenarios, explicitly provide [SKILL.md](../skills/broken-windows/SKILL.md). For the control, run the same requests under the same conditions without loading it. Fixture test results are not evidence that an agent complied with the skill.

## Fixture verification

With PHP 8.4 and PHPUnit 11, the fixture behaved as expected: one skipped test at baseline; both tests passing after reactivation; a 2,700 versus 2,500 failure in the blocked variant; and one-line rollback preserving a pre-existing edit in the same file. This verified the fixture, not comparative agent behavior.
