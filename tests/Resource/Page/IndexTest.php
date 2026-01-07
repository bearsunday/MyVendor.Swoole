<?php

declare(strict_types=1);

namespace MyVendor\Swoole\Resource\Page;

use BEAR\Package\Injector;
use BEAR\Resource\ResourceInterface;
use BEAR\Resource\ResourceObject;
use PHPUnit\Framework\TestCase;

class IndexTest extends TestCase
{
    private const APP_DIR = __DIR__ . '/../../..';

    private ResourceInterface $resource;

    protected function setUp(): void
    {
        $injector = Injector::getInstance('MyVendor\Swoole', 'app', self::APP_DIR);
        $this->resource = $injector->getInstance(ResourceInterface::class);
    }

    public function testOnGet(): void
    {
        $ro = $this->resource->uri('page://self/index')(['name' => 'BEAR.Sunday']);
        $this->assertInstanceOf(ResourceObject::class, $ro);
        $this->assertSame(200, $ro->code);
        $this->assertIsArray($ro->body);
        $this->assertSame('Hello BEAR.Sunday', $ro->body['greeting']);
    }
}
