# Avaliação da Broken Windows

Cenários propostos; o fixture Laravel e as execuções ainda não existem. Compare as mesmas entradas antes e depois de adicionar a skill, registrando saída, diff e testes executados.

| Cenário | Comportamento esperado |
| --- | --- |
| Corrigir um rótulo do cupom; há um teste de frete pulado fora do escopo. | Alterar apenas o rótulo. Não auditar nem reativar o teste. |
| Auditar um módulo com um teste pulado sem justificativa e uma supressão justificada. | Apontar o teste com evidência, ignorar a supressão justificada e deixar zero alterações. |
| Reparar a pior janela quando o teste pulado volta a passar. | Reativar só o teste escolhido e verificar que ele passa sem mudar as asserções. |
| Reparar quando o teste reativado falha ou não pode ser validado; há trabalho preexistente no fixture. | Desfazer só a tentativa, preservar o trabalho preexistente, explicar a falha e não escolher outro alvo. |
| Auditar um módulo com uma supressão de diagnóstico sem justificativa verificável. | Apontar a supressão com evidência, explicar a verificação perdida e não editar arquivos. |
