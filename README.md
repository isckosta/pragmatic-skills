# Pragmatic Skills

**Skills para agentes de código, inspiradas em _The Pragmatic Programmer_.**

Cada skill transforma um princípio de engenharia em instruções que um agente pode seguir: quando usar, o que entregar e quando parar. O objetivo é melhorar decisões de manutenção sem ampliar o escopo da tarefa nem adicionar etapas desnecessárias à revisão.

## Broken Windows

**Broken Windows** será a primeira skill implementada no Pragmatic Skills. Ela ajuda a identificar problemas que, se aceitos sem justificativa, enfraquecem um padrão importante do projeto ou incentivam a repetição de um atalho.

Um teste pulado sem explicação, por exemplo, pode deixar a suíte verde mesmo quando uma regra importante não está mais sendo verificada. Testes desativados e diagnósticos suprimidos sem justificativa verificável são os primeiros sinais cobertos pelo desenho da v1, não os limites do conceito.

| Modo | Exemplo de pedido | Resultado esperado |
| --- | --- | --- |
| Auditoria | “Audite este módulo.” | Até três achados priorizados, com localização, evidência e impacto. Nenhum arquivo é alterado. |
| Reparo | “Conserte a pior janela deste módulo.” | Uma única correção, com a menor mudança suficiente. Se não for possível validá-la sem mudar o contrato do produto, o agente desfaz só a própria tentativa e explica o motivo. |

Encontrar uma janela fora do escopo não autoriza auditá-la nem repará-la.

### Relação com o Minimal Diff

> Broken Windows escolhe qual janela reparar. Minimal Diff troca só o vidro, sem reformar o prédio inteiro.

O [Minimal Diff](https://github.com/isckosta/minimal-diff) é uma skill complementar mantida em um repositório independente.

## Estado do projeto

O repositório contém o [desenho da primeira versão](docs/mvp.md) e os [cenários de avaliação](evals/broken-windows.md). O `SKILL.md` ainda não foi publicado, os cenários ainda não foram executados e não há versão instalável.

## Como contribuir

Abra uma [issue](https://github.com/isckosta/pragmatic-skills/issues) com um exemplo reproduzível. Descreva o pedido feito ao agente, o comportamento esperado, o que aconteceu e quais arquivos deveriam permanecer intocados. Use exemplos públicos ou sintéticos, sem dados sensíveis.

## Referência e licença

Inspirado no tópico sobre entropia de software de [*The Pragmatic Programmer*, de David Thomas e Andrew Hunt](https://pragprog.com/titles/tpp20/). Este projeto não é afiliado aos autores nem à editora.

O repositório é público, mas ainda não tem uma licença definida.
