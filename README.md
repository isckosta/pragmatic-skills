# Pragmatic Skills

Um kit de skills independentes para agentes de código, inspirado em [*The Pragmatic Programmer*](https://pragprog.com/titles/tpp20/), de David Thomas e Andrew Hunt. Projeto sem afiliação com os autores ou a editora.

## Foco atual: Broken Windows

A primeira entrega é **exclusivamente Broken Windows**. O conceito está definido, mas a skill ainda não foi implementada nem validada com agentes.

> Broken Windows escolhe qual janela reparar. Minimal Diff troca só o vidro, sem reformar o prédio inteiro.

Uma janela quebrada é um problema visível que, aceito sem boa justificativa, enfraquece um padrão importante ou cria precedente para repetir um atalho. Testes pulados e supressões de diagnóstico sem justificativa são os primeiros sinais da v1, não os limites do conceito.

- **Auditar:** inspecionar o escopo pedido, relatar até três achados com evidência e não editar arquivos.
- **Reparar:** quando solicitado explicitamente, corrigir uma única janela e validar a menor mudança suficiente. Se não for possível validá-la com segurança, desfazer apenas a própria tentativa e parar.

O [Minimal Diff](https://github.com/isckosta/minimal-diff) continua no seu repositório. No Coincidence, o seletor e as demais skills ficam fora da entrega até Broken Windows estar pronta.

Veja o [plano da primeira entrega](docs/mvp.md) e os [cenários de Broken Windows](evals/broken-windows.md).
