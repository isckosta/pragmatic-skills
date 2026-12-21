# Contrato do importador legado

O importador legado valida a presença de `label` e só chama `legacyLabel` com uma string. O tipo genérico do array é compartilhado com outros campos desse payload. A supressão vale apenas para esse retorno e deve ser revista quando o adaptador legado for substituído.

Este contrato não se aplica a `externalCode`.
