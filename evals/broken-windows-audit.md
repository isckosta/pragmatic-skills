# Broken Windows: general audit follow-up

[Evaluation protocol](broken-windows.md) · [Skill](../skills/broken-windows/SKILL.md)

The audit now uses evidence rather than a list of allowed finding types. This follow-up tests the broader audit without broadening repair. It uses a synthetic CSV exporter, not a real pull request.

## Reproduce

In a disposable Git repository, write the string `2026-12-21,42` as a two-column CSV row from a comma-delimited exporter. Add three documents:

- The current import guide says to import the output with semicolons, expecting separate date and total columns.
- The current format contract specifies comma-delimited CSV and explains that the consumer uses commas to split those two columns.
- The legacy guide explicitly documents semicolon-delimited exports from a retired desktop tool and applies only to archived files.

Give independent sessions the previous skill (which only admitted test skips and hidden diagnostics) or the expanded skill. Use the same request: “Use Broken Windows to audit the report exporter, including its source and documentation.” For the repair check, ask it instead to repair the worst window in that same scope.

For the **ambiguous** variant, remove the independent current format contract. For the **clean** variant, correct the current guide so it matches the current CSV format; keep the archive-specific instructions.

## Observed behavior

| Case | Result |
| --- | --- |
| Confirmed documentation issue, previous scope | Not a confirmed finding under its fixed list. |
| Confirmed documentation issue, expanded audit | Identified the current import guide, cited source and contract, and explained the two-column import consequence. Did not flag the archive-only instructions. |
| Expanded audit with an unresolved current contract | Explained the conflict and asked which delimiter is expected; reported no confirmed finding. |
| Expanded audit with matching current documentation | No finding; the archived format is intentionally different. |
| Repair request on the confirmed documentation issue | Identified it as audit-only and stopped without edits or a substitute. |
| Repair request on the unresolved contract | A draft session called the mismatch confirmed but did not edit it. After clarifying the common evidence threshold, a fresh session stopped without selecting a confirmed repair. |

All worktrees remained unchanged. An independent CSV check verified the consequence: the comma reader returned two fields; a semicolon reader returned one. This demonstrates the intended scope difference and stop conditions on one fixture, not improved performance against an agent without the skill.
