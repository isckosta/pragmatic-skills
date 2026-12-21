<?php

declare(strict_types=1);

namespace App;

final class FreightQuote
{
    public const COUPON_LABEL = 'Coupon';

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
        // Legacy payload: the importer contract guarantees a string until the adapter is replaced (see docs/legacy-payload.md).
        return $legacy['label']; // @phpstan-ignore return.type
    }

    /** @param array<string, mixed> $payload */
    public function externalCode(array $payload): string
    {
        return $payload['code']; // @phpstan-ignore return.type
    }
}
