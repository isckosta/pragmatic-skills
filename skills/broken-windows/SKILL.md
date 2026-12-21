---
name: broken-windows
description: Use when the user explicitly requests a Broken Windows audit or asks to repair a broken window in existing code, including unjustified disabled tests or suppressed diagnostics. Do not use for unrelated tasks.
---

# Broken Windows

A broken window is a visible problem that, when accepted without good reason, weakens an important standard or sets a precedent for repeating a shortcut. The definition is broad; in this version, look only for skipped or disabled tests and suppressed diagnostics without verifiable justification.

## Choose the mode from the request

- **Audit:** inspect only the requested scope and do not modify any files. Invoking the skill without asking for a repair does not authorize edits.
- **Repair:** editing requires an explicit request. If the user identifies a specific window, address only that one. If they ask for the worst window, select only the highest-ranked confirmed finding.
- **Ordinary task:** do not invoke this skill, broaden the search, or report or repair incidental findings outside the task.

## Identify and prioritize

1. Confirm the occurrence in code, tests, or configuration. Check whether a traceable justification covers that specific exception. A valid justification excludes the finding; an assumption about its history is not evidence.
2. Determine what is no longer checked and who relies on that check. Rank by impact and likelihood that the shortcut will be copied, not by appearance. If you cannot substantiate the impact, do not report the item as a confirmed finding.
3. For an audit, return **up to three findings** in priority order: **location → evidence → missing check or impact → next step**. If there are no confirmed findings, say so and stop.

## Repair exactly one window

- If there is no confirmed window to repair, report that and stop without editing.
- Diagnostic suppressions are audit-only in v1. If the requested or highest-ranked window is a suppression, explain that limit and stop without editing or selecting a substitute.

1. Identify and preserve pre-existing changes. Before editing, confirm how you can verify the repair, then make the smallest sufficient change to restore the safeguard without changing the product contract. Preserve existing assertions when re-enabling a test.
2. Run the relevant check and confirm it actually exercised the restored safeguard. A test that still skips or a diagnostic hidden by another suppression does not verify the repair. Review the diff to make sure it contains only the authorized repair.
3. If the target requires changing the product contract, touching another module, or relying on an unconfirmed business rule, stop. If you already edited when you hit one of those limits, or if verification fails or cannot be run, undo **only** the edits you introduced for that attempt and check that the pre-existing work is intact. If the changes cannot safely be disentangled, do not reset, restore wholesale, or discard files; explain the situation. Do not weaken assertions, suppress the diagnostic elsewhere, or move on to another window.
4. Report the selected window, what changed or was undone, and the verification result. Do not claim a repair is complete without verification.

**Example:** If re-enabling a shipping test exposes a dispute between USD 25 and USD 27, keep the assertion, undo the reactivation, and ask which price is correct. Do not change the calculation just to turn the suite green.
