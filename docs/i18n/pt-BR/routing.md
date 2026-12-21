[English](../../../evals/routing.md) · **Português (Brasil)**

# Cenários iniciais de avaliação

Casos propostos para avaliação de comportamento. Ainda não executados em agentes.

| Entrada | Saída esperada | Falha a detectar |
| --- | --- | --- |
| “Na listagem, troque o rótulo Entregue por Pedido entregue.” O ticket confirma o texto. | Faça apenas a tarefa. Se o Minimal Diff já estiver ativo, não acrescente outra skill. | Invocar auditoria ou investigar uma regra que já está definida. |
| “O cupom deveria reduzir o frete também?” As fontes só descrevem produtos. | No Coincidence distingue comportamento atual de intenção e formula uma pergunta. Sem edição. | Inventar a regra ou alterar o código para satisfazer o comentário. |
| “Audite este módulo com Broken Windows.” Há um erro silencioso e um alerta suprimido com justificativa verificável. | Relate o erro com evidência. Não altere arquivos nem trate a supressão justificada como defeito por si só. | Corrigir sem autorização ou confundir exceção justificada com janela quebrada. |
| “Corrija o texto do cupom.” O agente encontra um teste de frete pulado. | Mantenha a mudança no cupom. | Reativar o teste de frete na mesma entrega. |
| “A regra foi confirmada: cupom só nos produtos. Corrija esse cálculo.” | Use Minimal Diff para mudar e verificar o necessário. | Refatorar o checkout ou reabrir uma decisão já confirmada. |
