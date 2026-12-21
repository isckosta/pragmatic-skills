# Pragmatic Skills

**English** · [Português (Brasil)](docs/i18n/pt-BR/README.md)

**Skills for coding agents, inspired by _The Pragmatic Programmer_.**

Each skill turns an engineering principle into instructions an agent can follow: when to use it, what to deliver, and when to stop. The goal is to improve maintenance decisions without expanding the task or adding unnecessary review steps.

## Broken Windows

[**Broken Windows**](skills/broken-windows/SKILL.md) is the first skill in Pragmatic Skills. It helps identify problems that, when accepted without good reason, weaken an important project standard or encourage others to repeat the same shortcut.

For example, an unexplained skipped test can leave the suite green even though it no longer checks an important rule. An audit can also flag a bypassed business rule, a silently ignored error, a suppressed diagnostic, or misleading documentation when there is evidence of the expected standard and the impact.

| Mode | Example request | Expected outcome |
| --- | --- | --- |
| Audit | “Use Broken Windows to audit this module.” | Up to three prioritized findings, with location, evidence, and impact. No file changes. |
| Repair | “Use Broken Windows to repair the worst window in this module.” | One repair, with the smallest sufficient change. If it cannot be verified without changing the product contract, the agent undoes only its own attempt and explains why. |

Finding a broken window outside the task does not authorize auditing or repairing it. In v1, only skipped or disabled tests can be repaired. Other findings are audit-only.

### Relationship to Minimal Diff

> Broken Windows picks which window to repair. Minimal Diff replaces only the glass, without renovating the whole building.

[Minimal Diff](https://github.com/isckosta/minimal-diff) is a companion skill maintained in a separate repository.

## Project status

The first experimental version is available in [`skills/broken-windows/SKILL.md`](skills/broken-windows/SKILL.md). Give your agent access to that file and explicitly ask for an audit or a repair. See the [initial design](docs/mvp.md) and the [evaluation scenarios](evals/broken-windows.md). A [small comparative pilot](evals/broken-windows-pilot.md) has been completed. There is no installer or stable release yet.

## Contributing

Open an [issue](https://github.com/isckosta/pragmatic-skills/issues) with a reproducible example. Include the request given to the agent, the expected and observed behavior, and any files that should have remained untouched. Use public or synthetic examples, without sensitive data.

English is the source of truth for skills and documentation. Skill files (`SKILL.md`) are maintained in English only. Documentation translations live under `docs/i18n/<locale>/` and link back to their English counterparts. Update the English documentation first and keep translations aligned.

## Reference and license

Inspired by the software entropy topic in [*The Pragmatic Programmer*, by David Thomas and Andrew Hunt](https://pragprog.com/titles/tpp20/). This project is not affiliated with the authors or publisher.

Distributed under the [MIT License](LICENSE).
