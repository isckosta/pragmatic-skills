# First release: Broken Windows

[Português (Brasil)](i18n/pt-BR/mvp.md)

## Scope

Deliver a standalone skill explicitly invoked for an audit or a repair. No Coincidence, the selector, automatic routing, other skills, and changes to Minimal Diff are out of scope. The previous routing scenarios are historical reference and are not scheduled to run in this phase.

## Expected behavior

- **Audit:** read only. Report zero to three findings ranked by project impact, with location, evidence, and consequence. Do not flag a style preference or an exception with a verifiable justification.
- **Repair:** address only the requested window or the highest-ranked finding, depending on the request. Preserve the product contract and pre-existing changes. If the attempted repair fails verification, cannot be verified, or depends on an uncertain business rule, undo only the attempt, explain why, and stop without choosing another target.
- **Ordinary task:** finding an out-of-scope broken window does not authorize an audit or repair.
- **V1 signals:** disabled tests and diagnostic suppressions, both without verifiable justification. These signals limit initial coverage, not the definition of a broken window. Diagnostic suppressions are audit-only. If no window is confirmed or if the selected window is audit-only, stop without editing or picking a substitute.

## Work sequence

1. Prepare a [PHP fixture using the Laravel container](../evals/fixtures/broken-windows); it is not a full Laravel application.
2. Publish the [first experimental skill](../skills/broken-windows/SKILL.md), with triggers, exclusions, outputs, and stop conditions.
3. Compare the [same scenarios](../evals/broken-windows.md) with and without the instructions in independent sessions. Consider v1 validated only when the results demonstrate the audit and repair boundaries, including out-of-scope tasks.
