[English](../../mvp.md) · **Português (Brasil)**

# Primeira entrega: Broken Windows

## Escopo

Entregar uma skill independente, chamada explicitamente para auditoria ou reparo. No Coincidence, o seletor, o roteamento automático, as demais skills e alterações no projeto Minimal Diff estão fora desta entrega. Os cenários anteriores de roteamento foram mantidos como referência histórica, sem execução prevista nesta fase.

## Comportamento esperado

- **Auditoria:** somente leitura. Reportar de zero a três achados priorizados pelo impacto no projeto, com localização, evidência e consequência. Não tratar estilo pessoal nem uma exceção com justificativa verificável como defeito.
- **Reparo:** atuar somente na janela solicitada ou na primeira do ranking, conforme o pedido. Preservar o contrato do produto e alterações preexistentes. Se a tentativa não passar na verificação, não puder ser validada ou depender de uma regra de negócio incerta, desfazer apenas a tentativa, relatar o motivo e parar sem escolher outro alvo.
- **Tarefa comum:** encontrar uma janela fora do escopo não autoriza auditá-la ou repará-la.
- **Sinais da v1:** testes desativados e diagnósticos suprimidos, ambos sem justificativa verificável. Esses sinais limitam a cobertura inicial, não a definição de janela quebrada. Supressões de diagnóstico são apenas auditadas. Se não houver janela confirmada ou se a janela escolhida só puder ser auditada, pare sem editar nem escolher outro alvo.

## Ordem de trabalho

1. Preparar um [fixture PHP com o container do Laravel](../../../evals/fixtures/broken-windows); ele não é uma aplicação Laravel completa.
2. Disponibilizar a [primeira versão experimental da skill](../../../skills/broken-windows/SKILL.md) com gatilhos, exclusões, entregas e critérios de parada.
3. Comparar os [mesmos cenários](broken-windows-evals.md) com e sem instruções em sessões independentes. Só considerar a v1 validada quando os resultados demonstrarem os limites de auditoria e reparo, inclusive em tarefas fora do escopo.
