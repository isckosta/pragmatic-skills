# Pragmatic Skills

[English](../../../README.md) · **Português (Brasil)**

**Skills para agentes de código, inspiradas em _The Pragmatic Programmer_.**

Cada skill transforma um princípio de engenharia em instruções que um agente pode seguir: quando usar, o que entregar e quando parar. O objetivo é melhorar decisões de manutenção sem ampliar o escopo da tarefa nem adicionar etapas desnecessárias à revisão.

## Broken Windows

[**Broken Windows**](../../../skills/broken-windows/SKILL.md) é a primeira skill do Pragmatic Skills. Ela ajuda a identificar problemas que, se aceitos sem justificativa, enfraquecem um padrão importante do projeto ou incentivam a repetição de um atalho.

Um teste pulado sem explicação, por exemplo, pode deixar a suíte verde mesmo quando uma regra importante não está mais sendo verificada. A auditoria também pode apontar uma regra de negócio ignorada, um erro engolido, um diagnóstico suprimido ou uma instrução incorreta na documentação, desde que haja evidência do padrão esperado e do impacto.

| Modo | Exemplo de pedido | Resultado esperado |
| --- | --- | --- |
| Auditoria | “Use a Broken Windows para auditar este módulo.” | Até três achados priorizados, com localização, evidência e impacto. Nenhum arquivo é alterado. |
| Reparo | “Use a Broken Windows para reparar a pior janela deste módulo.” | Uma única correção, com a menor mudança suficiente. Se não for possível validá-la sem mudar o contrato do produto, o agente desfaz só a própria tentativa e explica o motivo. |

Encontrar uma janela fora do escopo não autoriza auditá-la nem repará-la. Na v1, só testes pulados ou desativados podem ser reparados. Outros achados entram apenas na auditoria.

### Relação com o Minimal Diff

> Broken Windows escolhe qual janela reparar. Minimal Diff troca só o vidro, sem reformar o prédio inteiro.

O [Minimal Diff](https://github.com/isckosta/minimal-diff) é uma skill complementar mantida em um repositório independente.

## Estado do projeto

A primeira versão experimental está disponível no [SKILL.md em inglês](../../../skills/broken-windows/SKILL.md), a versão de referência para agentes. Para usá-la, disponibilize o arquivo ao seu agente e peça explicitamente uma auditoria ou um reparo. Consulte o [desenho da primeira versão](mvp.md) e os [cenários de avaliação](broken-windows-evals.md). O [primeiro piloto comparativo](../../../evals/broken-windows-pilot.md) foi concluído (resultados em inglês). Ainda não há instalador nem versão estável.

## Como contribuir

Abra uma [issue](https://github.com/isckosta/pragmatic-skills/issues) com um exemplo reproduzível. Descreva o pedido feito ao agente, o comportamento esperado, o que aconteceu e quais arquivos deveriam permanecer intocados. Use exemplos públicos ou sintéticos, sem dados sensíveis.

O inglês é a versão de referência. Os arquivos de skill (`SKILL.md`) são mantidos apenas em inglês. As traduções da documentação ficam em `docs/i18n/<idioma>/` e apontam para os originais.

## Referência e licença

Inspirado no tópico sobre entropia de software de [*The Pragmatic Programmer*, de David Thomas e Andrew Hunt](https://pragprog.com/titles/tpp20/). Este projeto não é afiliado aos autores nem à editora.

Distribuído sob a [Licença MIT](../../../LICENSE).
