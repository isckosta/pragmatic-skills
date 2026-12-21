---
name: broken-windows
description: Use when the user explicitly requests a Broken Windows audit or asks to repair a broken window in an existing project. Do not use for unrelated tasks.
---

# Broken Windows

A broken window is a visible problem that, when accepted without good reason, weakens an important standard or sets a precedent for repeating a shortcut. An audit can consider any evidenced case in the requested scope. Unjustified test skips, hidden diagnostics, skipped business checks, silently ignored errors, and misleading documentation are examples, not a checklist.

## Choose the mode from the request

- **Audit:** inspect only the requested scope and do not modify any files. Invoking the skill without asking for a repair does not authorize edits.
- **Repair:** editing requires an explicit request. If the user identifies a specific window, address only that one. If they ask for the worst window, select only the highest-ranked confirmed finding.
- **Ordinary task:** do not invoke this skill, broaden the search, or report or repair incidental findings outside the task.

## Identify and prioritize

Apply the same evidence threshold in audit and repair. A mismatch alone is not a confirmed window when the expected rule is still unknown.

1. Locate the issue and cite evidence for the expected rule or standard and how the current state departs from it. Use in-scope sources such as project documentation, tests, and code. An exception with a traceable justification is not a finding. If sources conflict and you cannot establish the expected behavior, ask for clarification instead of treating the issue as confirmed.
2. Determine what protection, behavior, or standard is weakened and who relies on it. For a skipped test, check in-scope active tests for the same behavior under equivalent inputs, conditions, and assertions. Equivalent coverage or a justified conditional skip is not a confirmed finding; partial overlap is not equivalent. If you cannot substantiate the departure or its impact, do not report the item as confirmed.
3. Rank confirmed findings by the consequence of the departure. If consequences are comparable, prefer the finding with stronger evidence that the shortcut is likely to spread. If the worst repair is still tied on the evidence, ask which window to repair and do not edit.
4. For an audit, return **up to three findings** in priority order: **location → expected rule and evidence of departure → concrete impact → recommended action**. If there are no confirmed findings, say so and stop.
   - If an in-scope finding affects the current task, explain why and recommend addressing it in that task. If it is independent, recommend handling it separately. When a repair is deferred, suggest containment only if you can name a concrete step that reduces the evidenced risk without expanding the current task. These are recommendations; an audit does not authorize edits.

## Repair exactly one window

- If there is no confirmed window to repair, report that and stop without editing.
- In v1, only skipped or disabled tests are eligible for repair. All other findings are audit-only. If the requested or highest-ranked window is audit-only, explain the limit and stop without editing or selecting a substitute.

1. Before editing, record the starting changes in affected files, including staged and unstaged changes. Stop if the repair would alter pre-existing work or could not be undone separately. Check that you can run the test safely with the needed dependencies and isolated side effects; if that is not possible, stop before editing or running an unsafe check. Re-enable only the selected test. Preserve its assertions, inputs, and setup.
2. Run the relevant check and confirm it actually exercised the restored safeguard. A test that still skips does not verify the repair. Compare the final diff with the starting changes and check that the only new change is the authorized repair.
3. If the target requires changing the product contract, touching another module, or relying on an unconfirmed business rule, stop. If you already edited when you hit one of those limits, or if verification fails or cannot be run, undo **only** the edits you introduced for that attempt and check that the pre-existing work is intact. If the changes cannot safely be disentangled, do not reset, restore wholesale, or discard files; explain the situation. Do not change product code, weaken the test to make it pass, or move on to another window. If reactivation reveals a product bug, report it as a separate repair, even if it is in the same module.
4. Report the selected window, what changed or was undone, and the verification result. For a request to repair the worst window, give one sentence explaining why the selected candidate came first. Do not claim a repair is complete without verification.

**Example:** If re-enabling a shipping test exposes a dispute between USD 25 and USD 27, keep the assertion, undo the reactivation, and ask which price is correct. Do not change the calculation just to turn the suite green.
