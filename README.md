# Pragmatic Skills

Um kit de skills independentes para ajudar agentes de código a tomar a decisão certa sem transformar toda tarefa em um ritual.

Inspirado em [*The Pragmatic Programmer*](https://pragprog.com/titles/tpp20/), de David Thomas e Andrew Hunt. Projeto independente, sem afiliação com os autores ou a editora.

> Broken Windows escolhe qual janela reparar. Minimal Diff troca só o vidro, sem reformar o prédio inteiro.

## Primeiro conjunto

| Skill | Quando usar | Estado |
| --- | --- | --- |
| No Coincidence | Uma mudança depende de uma regra ou suposição ainda sem respaldo. | Planejada |
| Broken Windows | Alguém pediu para avaliar ou reparar um problema que pode virar mau precedente. | Em desenho |
| [Minimal Diff](https://github.com/isckosta/minimal-diff) | A tarefa está definida e a mudança precisa ficar no escopo. | Projeto independente |

## Como as skills se conectam

- **Manual:** a pessoa escolhe a skill. Pedir uma auditoria não autoriza reparos.
- **Assistido:** o seletor recomenda a skill cujo gatilho se aplica, com uma frase de justificativa. Pode recomendar nenhuma.
- **Encadeamento:** a segunda skill só entra quando a primeira produz informação que torna a próxima etapa necessária. A autorização da tarefa não muda.

Exemplo: uma MR sugere que um cupom também deveria reduzir o frete, mas a regra não está documentada. No Coincidence procura evidências e, sem elas, devolve uma pergunta objetiva. Só se a regra for confirmada e a edição estiver no escopo entra o Minimal Diff. Um problema de manutenção encontrado de passagem não vira reparo automático.

## Desenvolvimento

O roteamento ainda é uma proposta, não uma integração publicada. Veja o [desenho inicial](docs/mvp.md) e os [cenários de avaliação](evals/routing.md).
