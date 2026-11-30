<?php

declare(strict_types=1);

namespace Simpay\Test;

use PHPUnit\Framework\TestCase;
use Simpay\Configuration;
use Simpay\HttpClientFactory;

final class HttpClientFactoryTest extends TestCase
{
    /**
     * @test
     */
    public function should_limit_how_long_a_request_can_take(): void
    {
        $client = (new HttpClientFactory(new Configuration('key', 'password')))->create();

        $this->assertSame(10, $client->getConfig('connect_timeout'));
        $this->assertSame(30, $client->getConfig('timeout'));
    }
}
