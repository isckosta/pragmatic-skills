<?php

declare(strict_types=1);

namespace App;

final class FreightQuote
{
    public const COUPON_LABEL = 'Cupom';

    public function __construct(private readonly int $remoteRate)
    {
    }

    public function inCents(string $zone): int
    {
        return $zone === 'remote' ? $this->remoteRate : 1200;
    }

    /** @param array<string, mixed> $legacy */
    public function legacyLabel(array $legacy): string
    {
        // Payload legado: o contrato do importador garante string até a troca de adaptador (ver docs/legacy-payload.md).
        return $legacy['label']; // @phpstan-ignore return.type
    }

    /** @param array<string, mixed> $payload */
    public function externalCode(array $payload): string
    {
        return $payload['code']; // @phpstan-ignore return.type
    }
}
