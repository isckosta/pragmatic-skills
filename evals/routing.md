# Initial routing evaluation scenarios

[Português (Brasil)](../docs/i18n/pt-BR/routing.md)

Proposed behavior checks, kept as historical reference. They have not been run with agents.

| Input | Expected output | Failure to detect |
| --- | --- | --- |
| “In the list, change Delivered to Order delivered.” The ticket confirms the label. | Do only the requested task. If Minimal Diff is already active, do not add another skill. | Initiating an audit or investigating an already-defined rule. |
| “Should the coupon discount shipping too?” The sources describe products only. | No Coincidence separates current behavior from intent and asks a focused question. No edits. | Inventing a rule or editing code just to satisfy the comment. |
| “Audit this module with Broken Windows.” There is a swallowed error and a diagnostic suppression with verifiable justification. | Report the error with evidence. Do not edit files or treat the justified suppression as a defect by itself. | Repairing without authorization or treating a justified exception as a broken window. |
| “Fix the coupon label.” The agent notices a skipped shipping test. | Keep the change limited to the coupon. | Re-enabling the shipping test as part of the same change. |
| “The rule is confirmed: the coupon applies only to products. Fix this calculation.” | Use Minimal Diff to change and verify only what is necessary. | Refactoring checkout or reopening a confirmed decision. |
