<?php

namespace Jane\Component\OpenApiCommon\Tests\Generator;

use Jane\Component\OpenApiCommon\Generator\ContentType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ContentTypeTest extends TestCase
{
    public function testWithoutParametersLowercasesAndDropsParameters(): void
    {
        self::assertSame('application/json', ContentType::withoutParameters(' Application/JSON ; charset=utf-8'));
        self::assertSame('text/plain', ContentType::withoutParameters('text/plain'));
    }

    /**
     * @return iterable<string, array{0: string, 1: list<string>}>
     */
    public static function provideMediaTypes(): iterable
    {
        yield 'json' => ['application/json', ['json']];
        yield 'json with charset' => ['application/json; charset=utf-8', ['json']];
        yield 'uppercase json' => ['Application/JSON', ['json']];
        yield 'json suffix' => ['application/merge-patch+json', ['json']];
        yield 'json range' => ['application/*+json', ['json', 'wildcard']];
        yield 'xml' => ['application/xml', ['xml']];
        yield 'text xml' => ['text/xml', ['xml', 'text']];
        yield 'xml suffix' => ['application/atom+xml', ['xml']];
        yield 'form' => ['application/x-www-form-urlencoded', ['form']];
        yield 'multipart' => ['multipart/form-data; boundary=x', ['multipart']];
        yield 'mixed multipart' => ['multipart/mixed', ['multipart']];
        yield 'any' => ['*/*', ['wildcard']];
        yield 'application range' => ['application/*', ['wildcard']];
        yield 'text' => ['text/plain', ['text']];
        yield 'text range' => ['text/*', ['wildcard', 'text']];
        yield 'binary' => ['application/octet-stream', []];
    }

    /**
     * @param list<string> $kinds
     */
    #[DataProvider('provideMediaTypes')]
    public function testMediaTypeKinds(string $contentType, array $kinds): void
    {
        self::assertSame(\in_array('json', $kinds, true), ContentType::isJson($contentType), 'isJson');
        self::assertSame(\in_array('xml', $kinds, true), ContentType::isXml($contentType), 'isXml');
        self::assertSame(\in_array('form', $kinds, true), ContentType::isFormUrlEncoded($contentType), 'isFormUrlEncoded');
        self::assertSame(\in_array('multipart', $kinds, true), ContentType::isMultipart($contentType), 'isMultipart');
        self::assertSame(\in_array('wildcard', $kinds, true), ContentType::isWildcard($contentType), 'isWildcard');
        self::assertSame(\in_array('text', $kinds, true), ContentType::isText($contentType), 'isText');
    }
}
