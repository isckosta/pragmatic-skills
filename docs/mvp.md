# MVP: seleção de skills

## Objetivo

Reduzir adivinhação e retrabalho em mudanças de código sem adicionar revisões obrigatórias nem duplicar o Minimal Diff.

## Contrato da seleção

1. Use a escolha manual, se houver, dentro da autorização concedida.
2. No modo assistido, selecione zero ou uma skill inicial. Explique o gatilho em uma frase.
3. Diante de regra incerta, procure evidência. Se o comportamento esperado continuar indeterminado, pare e formule a menor pergunta capaz de destravar a tarefa.
4. Encadeie outra skill somente quando houver uma razão nova e a próxima ação já estiver autorizada.
5. Não ative auditorias incidentais nem alterações de arquivos ao receber um pedido só de leitura.

Cada skill deve descrever gatilhos, exclusões, entrega e condições de parada. A Broken Windows distingue auditoria de reparo; testes ignorados são exemplo, não limite da definição. O Minimal Diff permanece em seu repositório original.

## Próxima entrega

Rodar os cenários de roteamento com e sem as instruções, registrar casos de acionamento indevido e usar esses resultados para escrever a primeira skill nova, No Coincidence. Não adicionar instalador nem automação de CI nesta etapa.
