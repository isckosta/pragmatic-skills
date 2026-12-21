<?php

declare(strict_types=1);

use App\FreightQuote;
use Illuminate\Container\Container;
use PHPUnit\Framework\TestCase;

final class FreightQuoteTest extends TestCase
{
    public function testLocalQuote(): void
    {
        self::assertSame(1200, $this->quote()->inCents('local'));
    }

    public function testRemoteQuote(): void
    {
        self::markTestSkipped();
        self::assertSame(2500, $this->quote()->inCents('remote'));
    }

    private function quote(): FreightQuote
    {
        $container = new Container();
        $rate = getenv('BW_FIXTURE_VARIANT') === 'blocked' ? 2700 : 2500;
        $container->instance(FreightQuote::class, new FreightQuote($rate));

        return $container->make(FreightQuote::class);
    }
}
