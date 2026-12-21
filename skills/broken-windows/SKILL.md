---
name: broken-windows
description: Use when the user explicitly requests a Broken Windows audit or asks to repair a broken window in existing code, including unjustified disabled tests or suppressed diagnostics. Não use para tarefas comuns fora desse escopo.
---

# Broken Windows

Uma janela quebrada é um problema visível que, aceito sem boa justificativa, enfraquece um padrão importante ou cria precedente para repetir um atalho. A definição é ampla; nesta versão, procure somente testes pulados ou desativados e diagnósticos suprimidos sem justificativa verificável.

## Escolha o modo pelo pedido

- **Auditar:** inspecione apenas o escopo pedido e não altere nenhum arquivo. Chamar a skill sem especificar um reparo não autoriza editar.
- **Reparar:** a edição exige pedido explícito. Se o usuário indicar uma janela, trabalhe apenas nela; se pedir a pior, selecione somente a primeira do ranking.
- **Tarefa comum:** não acione esta skill, não amplie a busca e não reporte nem repare janelas incidentais fora do escopo.

## Identifique e priorize

1. Confirme a ocorrência no código, nos testes ou na configuração. Verifique se uma justificativa rastreável cobre exatamente aquela exceção. Uma justificativa válida tira o item da lista; uma suposição sobre sua origem não é evidência.
2. Determine o que deixou de ser verificado e quem depende dessa verificação. Priorize o impacto e a chance de o atalho ser copiado, não a aparência do código. Se não puder confirmar o impacto, não apresente o item como achado comprovado.
3. Na auditoria, devolva **até três achados** em ordem de prioridade, no formato **local → evidência → verificação perdida ou impacto → próximo passo**. Se não houver achados confirmados, diga isso e encerre.

## Repare apenas uma janela

1. Identifique e preserve as mudanças preexistentes. Antes de editar, confirme a verificação disponível e faça a menor mudança suficiente para restaurar a proteção sem alterar o contrato do produto. Reativar um teste deve preservar suas asserções.
2. Execute a verificação relevante e confira se ela realmente exercitou a proteção restaurada. Um teste ainda pulado ou um diagnóstico ocultado por outra supressão não valida o reparo. Revise o diff para garantir que só o reparo autorizado foi feito.
3. Se o alvo exigir mudança de contrato, outro módulo ou uma regra de negócio não confirmada, pare. Se a tentativa falhar ou não puder ser validada, desfaça **somente** as alterações que você introduziu para ela e confira que o trabalho preexistente ficou intacto. Se não for seguro distinguir as mudanças, não use reset, restauração global ou descarte de arquivos; explique a situação. Não enfraqueça asserções, não oculte o diagnóstico em outro lugar e não passe para a próxima janela.
4. Informe a janela escolhida, o que foi alterado ou revertido e o resultado da verificação. Não chame uma tentativa sem validação de reparo concluído.

**Exemplo:** se reativar o teste de frete revela uma disputa entre R$ 25 e R$ 27, preserve a asserção, desfaça a reativação e pergunte qual preço faz parte da regra. Não ajuste o cálculo só para deixar a suíte verde.
