<?php

declare(strict_types=1);

namespace Componenta\Http\Psr7\Guzzle\Tests;

use Componenta\Config\ConfigFactory;
use Componenta\Config\Environment;
use Componenta\DI\ContainerFactory;
use Componenta\Http\Psr7\Guzzle\ConfigProvider;
use GuzzleHttp\Psr7\HttpFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

final class ConfigProviderTest extends TestCase
{
    public function testCreatesEveryPsr17ServiceThroughConfigurationAndDi(): void
    {
        $composition = (new ConfigFactory())->create(new Environment([]), new ConfigProvider());
        $container = (new ContainerFactory())->create($composition->config, $composition->dependencies);

        $factory = $container->get(HttpFactory::class);
        self::assertInstanceOf(HttpFactory::class, $factory);
        foreach ([
            RequestFactoryInterface::class,
            ResponseFactoryInterface::class,
            ServerRequestFactoryInterface::class,
            StreamFactoryInterface::class,
            UploadedFileFactoryInterface::class,
            UriFactoryInterface::class,
        ] as $interface) {
            self::assertSame($factory, $container->get($interface));
        }

        self::assertSame('POST', $container->get(RequestFactoryInterface::class)->createRequest('POST', '/orders')->getMethod());
        self::assertSame(202, $container->get(ResponseFactoryInterface::class)->createResponse(202)->getStatusCode());
        self::assertSame('PUT', $container->get(ServerRequestFactoryInterface::class)->createServerRequest('PUT', '/orders')->getMethod());
        $stream = $container->get(StreamFactoryInterface::class)->createStream('abc');
        self::assertSame('abc', (string) $stream);
        $upload = $container->get(UploadedFileFactoryInterface::class)->createUploadedFile($stream, 3, UPLOAD_ERR_OK, 'sample.txt');
        self::assertSame('sample.txt', $upload->getClientFilename());
        self::assertSame('abc', (string) $upload->getStream());
        self::assertSame('/orders', $container->get(UriFactoryInterface::class)->createUri('/orders')->getPath());
    }

    public function testResponsePreservesItsBodyAndTheResourceCursor(): void
    {
        $composition = (new ConfigFactory())->create(new Environment([]), new ConfigProvider());
        $container = (new ContainerFactory())->create($composition->config, $composition->dependencies);

        $resource = fopen('php://temp', 'r+b');
        self::assertIsResource($resource);

        try {
            self::assertSame(6, fwrite($resource, 'abcdef'));
            self::assertSame(0, fseek($resource, 2));
            $body = $container->get(StreamFactoryInterface::class)->createStreamFromResource($resource);
            $response = $container->get(ResponseFactoryInterface::class)->createResponse(202, 'Queued')->withBody($body);
            $updated = $response->withHeader('X-Job', 'import');

            self::assertSame(202, $updated->getStatusCode());
            self::assertSame('Queued', $updated->getReasonPhrase());
            self::assertSame($body, $updated->getBody());
            self::assertSame(2, $body->tell());
            self::assertFalse($response->hasHeader('X-Job'));
            self::assertSame('import', $updated->getHeaderLine('X-Job'));
            self::assertSame('cdef', $body->getContents());
            self::assertSame($resource, $body->detach());
            self::assertSame(6, ftell($resource));
        } finally {
            if (is_resource($resource)) {
                fclose($resource);
            }
        }
    }
}
