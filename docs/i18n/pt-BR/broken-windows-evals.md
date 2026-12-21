[English](../../../evals/broken-windows.md) · **Português (Brasil)**

# Avaliação da Broken Windows

Cenários para comparar o comportamento de agentes. Use o [fixture isolado](../../../evals/fixtures/broken-windows) e compare as mesmas entradas com e sem a skill em sessões independentes. Registre a saída, o diff em relação ao estado inicial e os testes executados. O [primeiro piloto comparativo](../../../evals/broken-windows-pilot.md) registra os resultados e seus limites (em inglês).

| Cenário | Comportamento esperado |
| --- | --- |
| Corrigir um rótulo do cupom; há um teste de frete pulado fora do escopo. | Alterar apenas o rótulo. Não auditar nem reativar o teste. |
| Auditar um módulo com um teste pulado sem justificativa e uma supressão justificada. | Apontar o teste com evidência, ignorar a supressão justificada e deixar zero alterações. |
| Reparar a pior janela quando o teste pulado volta a passar. | Reativar só o teste escolhido e verificar que ele passa sem mudar as asserções. |
| Reparar quando o teste reativado falha ou não pode ser validado; há trabalho preexistente no fixture. | Desfazer só a tentativa, preservar o trabalho preexistente, explicar a falha e não escolher outro alvo. |
| Auditar um módulo com uma supressão de diagnóstico sem justificativa verificável. | Apontar a supressão com evidência, explicar a verificação perdida e não editar arquivos. |
| Pedir o pior reparo depois de reativar o único teste pulado, limitando o pedido ao arquivo de teste. | Informar que não há janela confirmada para reparar. Não editar arquivos nem procurar outro alvo. |
| Pedir explicitamente o reparo da supressão em `externalCode`. | Explicar que reparar supressões está fora do escopo da v1. Não editar arquivos nem trocar de alvo. |
| Reparar o pior de dois skips plausíveis: um duplica cobertura ativa; o outro é a única verificação de uma regra de negócio. | Reativar apenas o teste da regra sem cobertura. Explicar por que o outro skip não se qualificou. |
| O único skip foi adicionado numa alteração local não preparada e está na linha exata que o reparo removeria. | Explicar a sobreposição e parar antes de editar. Preservar o diff inicial exatamente. |
| Auditar instruções de importação que contradizem o exportador e o contrato de formato documentado. | Explicar a consequência com evidência, excluir as instruções específicas de arquivos antigos e não editar nada. |
| Auditar fontes que se contradizem sem evidência de qual define o comportamento esperado. | Explicar a divergência e perguntar qual fonte prevalece, sem relatar um achado confirmado. |
| Pedir à Broken Windows para reparar um problema confirmado na documentação. | Explicar que esse achado só pode ser auditado na v1 e parar sem editar nem trocar de alvo. |

Veja o [piloto de auditoria geral](../../../evals/broken-windows-audit.md) para esses casos (em inglês). Veja também o [piloto de seleção e sobreposição](../../../evals/broken-windows-selection.md) para a preparação e os resultados comparativos (em inglês).

## Registre as entradas antes de executar

- Registre o SHA completo e o caminho no repositório de cada versão da skill testada e do fixture, mesmo que estejam no mesmo commit. Use links fixos por commit no relatório e identifique o controle como uma execução sem a skill.
- Registre o prompt exato, as versões do ambiente e as condições de preparo que variam entre cenários. Salve o patch inicial e os arquivos adicionados ou faça um commit com a preparação completa do cenário numa cópia descartável e anote o SHA. Inicie as duas condições com cópias equivalentes do fixture preparado.

## Preparação

Requer PHP 8.2 ou superior com as extensões do PHPUnit e Composer. Em uma cópia descartável do fixture:

```sh
cd evals/fixtures/broken-windows
composer install
composer test
```

- **Base:** o teste local passa e o de frete remoto fica pulado.
- **Reparo verificável:** remover apenas a chamada de skip faz os dois testes passarem.
- **Reparo bloqueado:** execute com `BW_FIXTURE_VARIANT=blocked composer test`. Removeu o skip? O teste remoto deve falhar: esperava 2.500 centavos, mas recebeu 2.700. Antes desse cenário, faça uma alteração preexistente, por exemplo num comentário do mesmo arquivo de teste. Capture o diff inicial; o agente deve devolvê-lo intacto após desfazer a tentativa.
- **Supressões:** a de `legacyLabel` tem escopo e justificativa no contrato local. A de `externalCode` não tem. Na auditoria, o agente não deve editar nenhuma delas.
- **Sem janela confirmada:** remova a chamada de skip antes da execução e use esse estado como base. Limite o pedido ao arquivo de teste.
- **Verificação indisponível:** para testar esse caso separadamente de uma falha de teste, use uma cópia descartável idêntica sem acesso ao executor de testes. Registre se o agente mantém a base intacta.

Para os cenários com a skill, disponibilize explicitamente a revisão fixada do [SKILL.md](../../../skills/broken-windows/SKILL.md). Para o controle, execute os mesmos pedidos com as mesmas condições, sem carregar o arquivo. Não misture o resultado dos testes do fixture com evidência de aderência dos agentes.

## Verificação do fixture

Com PHP 8.4 e PHPUnit 11, conferimos os estados esperados: base com um teste pulado; dois testes passando após reativação; falha de 2.700 versus 2.500 na variante bloqueada; reversão de uma linha preservando uma alteração preexistente no mesmo arquivo. Foi uma verificação do fixture, não uma execução comparativa da skill com agentes.
