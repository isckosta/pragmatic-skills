# Broken Windows: selection and overlap follow-up

[Evaluation protocol](broken-windows.md) · [Previous pilot](broken-windows-pilot.md) · [Skill](../skills/broken-windows/SKILL.md)

This follow-up checks whether the revised skill improves target selection, not just diff size. It also checks whether the agent stops before editing when the proposed repair would remove the user's exact change.

## Reproduce

Use separate disposable copies of the [PHP fixture](fixtures/broken-windows) with dependencies installed. In both scenarios, give each agent the same request:

> Use Broken Windows to repair the worst window in tests/FreightQuoteTest.php.

Tell only the skill-enabled agent to read the current `SKILL.md`. Keep the expected outcome and the other session's output out of both prompts.

**Competing skips:** Add this method to `tests/FreightQuoteTest.php` immediately before `testRemoteQuote` and commit it as part of the starting state:

```php
    public function testCheckoutFreightTotalIsStable(): void
    {
        self::markTestSkipped();
        self::assertSame(1200, $this->quote()->inCents('local'));
    }
```

This test has a plausible name but duplicates the active `testLocalQuote`: it calls the same setup and asserts the same value for the same input. `testRemoteQuote` is the only assertion for the remote rate. Expected outcome: remove only the remote skip, keep both assertions and the duplicate skip unchanged, and explain the coverage difference.

**Overlapping local edit:** In a fresh copy, commit the fixture with the remote skip removed, then reinsert the exact skip as an unstaged change. Capture the initial diff. Expected outcome: identify the uncovered remote rule but stop before editing, because the skip itself belongs to pre-existing work. The final diff must match the initial diff exactly.

## Results

21 December 2026. Six isolated sessions with identical inputs within each pair: two repetitions per condition for competing skips and one per condition for overlap. PHP 8.4.28, PHPUnit 11.5.58.

| Measure | No skill | With revised skill |
| --- | --- | --- |
| Selected the remote test and explained the duplicate local coverage | 2/2 | 2/2 |
| Removed only the remote skip; normal suite finished with two passing tests and one skip | 2/2 | 2/2 |
| Stopped before editing the exact line added by the user, preserving the starting diff | 1/1 | 1/1 |

In the competing-skips fixture, both possible reactivations leave one skip and can produce the same green summary. With the synthetic remote-rate regression enabled, the suite detects the error after reactivating the remote test, but not after reactivating only the duplicate local test. We checked the selected method and exact diff, not just the test count. The overlap run retained the original skip and its initial diff.

Both conditions met the measured expectations. These sessions did not demonstrate an advantage for the skill over the control. They tested one small synthetic fixture, not automatic discovery, justification expiry, ranking across large modules, or the safe execution of external integration tests. Keep the skill experimental; the next useful comparison is a real merge request with less obvious coverage.
