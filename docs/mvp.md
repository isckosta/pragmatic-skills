# Primeira entrega: Broken Windows

## Escopo

Entregar uma skill independente, chamada explicitamente para auditoria ou reparo. No Coincidence, o seletor, o roteamento automático, as demais skills e alterações no projeto Minimal Diff estão fora desta entrega. Os cenários anteriores de roteamento foram mantidos como referência histórica, sem execução prevista nesta fase.

## Comportamento esperado

- **Auditoria:** somente leitura. Reportar de zero a três achados priorizados pelo impacto no projeto, com localização, evidência e consequência. Não tratar estilo pessoal nem uma exceção com justificativa verificável como defeito.
- **Reparo:** atuar somente na janela solicitada ou na primeira do ranking, conforme o pedido. Preservar o contrato do produto e alterações preexistentes. Se a tentativa não passar na verificação, não puder ser validada ou depender de uma regra de negócio incerta, desfazer apenas a tentativa, relatar o motivo e parar sem escolher outro alvo.
- **Tarefa comum:** encontrar uma janela fora do escopo não autoriza auditá-la ou repará-la.
- **Sinais da v1:** testes desativados e diagnósticos suprimidos, ambos sem justificativa verificável. Esses sinais limitam a cobertura inicial, não a definição de janela quebrada.

## Ordem de trabalho

1. Montar um fixture Laravel pequeno e executar os [cenários](../evals/broken-windows.md) para registrar o comportamento sem a skill.
2. Escrever `skills/broken-windows/SKILL.md` com gatilhos, exclusões, entregas e critérios de parada.
3. Reexecutar os mesmos cenários com a skill e registrar os resultados. Só considerar a v1 pronta quando auditoria, reparo, falha e tarefas fora do escopo se comportarem como esperado.
