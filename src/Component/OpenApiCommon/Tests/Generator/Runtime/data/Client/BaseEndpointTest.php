<?php

declare(strict_types=1);

namespace Jane\Component\OpenApiCommon\Tests\Generator\Runtime\data\Client;

use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\OptionsResolver\Exception\UndefinedOptionsException;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

// The real, namespace-less runtime templates are exercised directly: they are
// the exact files copied into generated clients.
if (!interface_exists('Endpoint', false) || !class_exists('BaseEndpoint', false)) {
    $runtimeTemplateDir = __DIR__ . '/../../../../../Generator/Runtime/Client';

    if (!interface_exists('Endpoint', false)) {
        require_once $runtimeTemplateDir . '/Endpoint.php';
    }

    if (!class_exists('BaseEndpoint', false)) {
        require_once $runtimeTemplateDir . '/BaseEndpoint.php';
    }
}

final class BaseEndpointTest extends TestCase
{
    public static function queryParamsProvider(): iterable
    {
        yield 'string' => [['queryParam' => 'test'], 'queryParam=test'];
        yield 'string with reserved character' => [['queryParam' => 'te?st'], 'queryParam=te%3Fst'];
        yield 'int' => [['queryParam' => 1], 'queryParam=1'];
        yield 'bool' => [['queryParam' => false], 'queryParam=0'];
        yield 'multiple params' => [['queryParam' => 'test', 'anotherParam' => 'test2'], 'queryParam=test&anotherParam=test2'];
        yield 'string array' => [['queryParam' => ['test1', 'test2']], 'queryParam%5B0%5D=test1&queryParam%5B1%5D=test2'];
        yield 'int array' => [['queryParam' => [1, 2, 3]], 'queryParam%5B0%5D=1&queryParam%5B1%5D=2&queryParam%5B2%5D=3'];
        yield 'array with string keys' => [['queryParam' => ['key' => 1]], 'queryParam%5Bkey%5D=1'];
        yield 'nested array' => [['queryParam' => ['key' => ['test' => 'test1']]], 'queryParam%5Bkey%5D%5Btest%5D=test1'];
        yield 'array with a reserved character in the key' => [['queryParam' => ['unit:mm' => 'width']], 'queryParam%5Bunit%3Amm%5D=width'];
        yield 'array with a separator character in the key' => [['queryParam' => ['span&low' => 'ten']], 'queryParam%5Bspan%26low%5D=ten'];
        yield 'nested array with reserved characters in the keys' => [['queryParam' => ['group:one' => ['unit:mm' => 'width']]], 'queryParam%5Bgroup%3Aone%5D%5Bunit%3Amm%5D=width'];
    }

    public static function queryParamsProviderWithAllowingReservedCharacters(): iterable
    {
        yield 'string' => [['queryParam' => 'te?st'], ['queryParam'], 'queryParam=te?st'];
        yield 'array' => [['queryParam' => ['te?st', 'tes*&']], ['queryParam'], 'queryParam%5B0%5D=te?st&queryParam%5B1%5D=tes*%26'];
        yield 'characters with a meaning in a query string stay encoded' => [['queryParam' => 'a/b&c#d+e[f] g%'], ['queryParam'], 'queryParam=a/b%26c%23d%2Be%5Bf%5D%20g%25'];
        yield 'percent-encoded triples pass through' => [['queryParam' => 'a%2Fb%zz'], ['queryParam'], 'queryParam=a%2Fb%25zz'];
    }

    public static function styledQueryParamsProvider(): iterable
    {
        $form = ['style' => 'form'];
        yield 'form exploded object drops parent key' => [
            ['search' => ['name' => 'john', 'country' => 'SE']],
            ['search' => ['style' => 'form', 'explode' => true]],
            'name=john&country=SE',
        ];
        yield 'form exploded array repeats parameter name' => [
            ['param' => ['a', 'b']],
            ['param' => ['style' => 'form', 'explode' => true]],
            'param=a&param=b',
        ];
        yield 'form exploded object with nested array uses bracket notation' => [
            ['search' => ['name' => 'john', 'tags' => ['a', 'b']]],
            ['search' => ['style' => 'form', 'explode' => true]],
            'name=john&tags%5B0%5D=a&tags%5B1%5D=b',
        ];
        yield 'form exploded object with nested object uses bracket notation' => [
            ['search' => ['name' => 'john', 'address' => ['city' => 'NY']]],
            ['search' => ['style' => 'form', 'explode' => true]],
            'name=john&address%5Bcity%5D=NY',
        ];
        yield 'form exploded object with a reserved character in the nested key' => [
            ['layout' => ['group:one' => ['unit:mm' => 'width']]],
            ['layout' => ['style' => 'form', 'explode' => true]],
            'group%3Aone%5Bunit%3Amm%5D=width',
        ];
        yield 'form exploded array of objects uses bracket notation' => [
            ['points' => [['x' => 1], ['x' => 2]]],
            ['points' => ['style' => 'form', 'explode' => true]],
            'points%5B0%5D%5Bx%5D=1&points%5B1%5D%5Bx%5D=2',
        ];
        yield 'form non exploded array is comma separated' => [
            ['color' => ['blue', 'black']],
            ['color' => ['style' => 'form', 'explode' => false]],
            'color=blue,black',
        ];
        yield 'form non exploded object interleaves keys and values' => [
            ['color' => ['R' => '100', 'G' => '200']],
            ['color' => ['style' => 'form', 'explode' => false]],
            'color=R,100,G,200',
        ];
        yield 'space delimited array' => [
            ['color' => ['blue', 'black']],
            ['color' => ['style' => 'spaceDelimited', 'explode' => false]],
            'color=blue%20black',
        ];
        yield 'pipe delimited array' => [
            ['color' => ['blue', 'black']],
            ['color' => ['style' => 'pipeDelimited', 'explode' => false]],
            'color=blue|black',
        ];
        yield 'pipe delimited exploded array repeats parameter name' => [
            ['color' => ['blue', 'black']],
            ['color' => ['style' => 'pipeDelimited', 'explode' => true]],
            'color=blue&color=black',
        ];
        yield 'space delimited exploded array repeats parameter name' => [
            ['color' => ['blue', 'black']],
            ['color' => ['style' => 'spaceDelimited', 'explode' => true]],
            'color=blue&color=black',
        ];
        yield 'deep object flat' => [
            ['filter' => ['from' => 'a', 'to' => 'b']],
            ['filter' => ['style' => 'deepObject', 'explode' => true]],
            'filter%5Bfrom%5D=a&filter%5Bto%5D=b',
        ];
        yield 'deep object nested' => [
            ['filter' => ['range' => ['from' => 'a']]],
            ['filter' => ['style' => 'deepObject', 'explode' => true]],
            'filter%5Brange%5D%5Bfrom%5D=a',
        ];
        yield 'deep object with a reserved character in the key' => [
            ['bounds' => ['unit:mm' => 'width']],
            ['bounds' => ['style' => 'deepObject', 'explode' => true]],
            'bounds%5Bunit%3Amm%5D=width',
        ];
        yield 'deep object with a separator character in the key' => [
            ['bounds' => ['span&low' => 'ten']],
            ['bounds' => ['style' => 'deepObject', 'explode' => true]],
            'bounds%5Bspan%26low%5D=ten',
        ];
        yield 'deep object nested with reserved characters in the keys' => [
            ['bounds' => ['group:one' => ['unit:mm' => 'width']]],
            ['bounds' => ['style' => 'deepObject', 'explode' => true]],
            'bounds%5Bgroup%3Aone%5D%5Bunit%3Amm%5D=width',
        ];
        yield 'null value is omitted' => [
            ['search' => null, 'other' => 'kept'],
            ['search' => ['style' => 'form', 'explode' => true]],
            'other=kept',
        ];
        yield 'empty object is omitted' => [
            ['search' => []],
            ['search' => ['style' => 'form', 'explode' => true]],
            '',
        ];
        yield 'exploded scalar values are encoded' => [
            ['search' => ['name' => 'jo hn?']],
            ['search' => ['style' => 'form', 'explode' => true]],
            'name=jo%20hn%3F',
        ];
    }

    public static function styledQueryParamsWithAllowingReservedCharactersProvider(): iterable
    {
        yield 'form exploded reserved characters' => [
            ['search' => ['name' => 'jo?hn&']],
            ['search'],
            ['search' => ['style' => 'form', 'explode' => true]],
            'name=jo?hn%26',
        ];
        yield 'pipe delimited reserved characters' => [
            ['color' => ['bl|ue', 'bla*ck']],
            ['color'],
            ['color' => ['style' => 'pipeDelimited', 'explode' => false]],
            // `|` is not a reserved character: an item holding it stays distinct from the delimiter
            'color=bl%7Cue|bla*ck',
        ];
    }

    public static function invalidStyledQueryParamsProvider(): iterable
    {
        yield 'nested value with space delimited style' => [
            ['color' => [['nested']]],
            ['color' => ['style' => 'spaceDelimited']],
        ];
        yield 'nested value with form non exploded style' => [
            ['color' => [['nested']]],
            ['color' => ['style' => 'form', 'explode' => false]],
        ];
        yield 'unknown style' => [
            ['color' => ['blue']],
            ['color' => ['style' => 'matrix']],
        ];
    }

    #[DataProvider('queryParamsProvider')]
    public function testQueryParamsWillBeProperlyEncoded(array $queryParams, string $expectedQueryString): void
    {
        $endpoint = $this->getEndpoint($queryParams);

        self::assertEquals($expectedQueryString, $endpoint->getQueryString());
        self::assertEquals(http_build_query($queryParams, encoding_type: \PHP_QUERY_RFC3986), $endpoint->getQueryString());
    }

    #[DataProvider('queryParamsProviderWithAllowingReservedCharacters')]
    public function testQueryParamsWillBeProperlyEncodedWithReservedCharacters(
        array $queryParams,
        array $allowedQueryParams,
        string $expectedQueryString,
    ): void {
        $endpoint = $this->getEndpoint($queryParams, $allowedQueryParams);

        self::assertEquals($expectedQueryString, $endpoint->getQueryString());
    }

    #[DataProvider('headerParamsProvider')]
    public function testHeaderParamsWillBeResolvedCaseInsensitively(array $headerParams, array $expectedHeaders): void
    {
        $endpoint = new class($headerParams) extends \BaseEndpoint {
            public function __construct(array $headerParameters)
            {
                $this->headerParameters = $headerParameters;
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }

            protected function getHeadersOptionsResolver(): OptionsResolver
            {
                return (new OptionsResolver())
                    ->setDefined(['X-USER-ID'])
                    ->setRequired([])
                    ->setDefaults([])
                    ->addAllowedTypes('X-USER-ID', ['string']);
            }
        };

        self::assertEquals($expectedHeaders, $endpoint->getHeaders());
    }

    public static function headerParamsProvider(): iterable
    {
        yield 'same case as definition' => [['X-USER-ID' => '11'], ['X-USER-ID' => '11']];
        yield 'lowercase input' => [['x-user-id' => '11'], ['X-USER-ID' => '11']];
        yield 'mixed case input' => [['X-User-Id' => '11'], ['X-USER-ID' => '11']];
        yield 'no header parameter' => [[], []];
    }

    public function testRequiredHeaderParamCanBePassedWithADifferentCase(): void
    {
        $endpoint = new class(['x-user-id' => '11']) extends \BaseEndpoint {
            public function __construct(array $headerParameters)
            {
                $this->headerParameters = $headerParameters;
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }

            protected function getHeadersOptionsResolver(): OptionsResolver
            {
                return (new OptionsResolver())
                    ->setDefined(['X-USER-ID'])
                    ->setRequired(['X-USER-ID'])
                    ->setDefaults([])
                    ->addAllowedTypes('X-USER-ID', ['string']);
            }
        };

        self::assertEquals(['X-USER-ID' => '11'], $endpoint->getHeaders());
    }

    public function testUnknownHeaderParamStillThrowsAnException(): void
    {
        $endpoint = new class(['unknown-header' => '11']) extends \BaseEndpoint {
            public function __construct(array $headerParameters)
            {
                $this->headerParameters = $headerParameters;
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }

            protected function getHeadersOptionsResolver(): OptionsResolver
            {
                return (new OptionsResolver())
                    ->setDefined(['X-USER-ID'])
                    ->setRequired([])
                    ->setDefaults([])
                    ->addAllowedTypes('X-USER-ID', ['string']);
            }
        };

        $this->expectException(UndefinedOptionsException::class);
        $endpoint->getHeaders();
    }

    #[DataProvider('styledQueryParamsProvider')]
    public function testStyledQueryParamsWillBeProperlyEncoded(array $queryParams, array $styles, string $expectedQueryString): void
    {
        $endpoint = $this->getEndpoint($queryParams, [], $styles);

        self::assertEquals($expectedQueryString, $endpoint->getQueryString());
    }

    #[DataProvider('styledQueryParamsWithAllowingReservedCharactersProvider')]
    public function testStyledQueryParamsWillBeProperlyEncodedWithReservedCharacters(
        array $queryParams,
        array $allowedQueryParams,
        array $styles,
        string $expectedQueryString,
    ): void {
        $endpoint = $this->getEndpoint($queryParams, $allowedQueryParams, $styles);

        self::assertEquals($expectedQueryString, $endpoint->getQueryString());
    }

    #[DataProvider('invalidStyledQueryParamsProvider')]
    public function testInvalidStyledQueryParamsThrowException(array $queryParams, array $styles): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $endpoint = $this->getEndpoint($queryParams, [], $styles);
        $endpoint->getQueryString();
    }

    public function testDeserializeListResponseReturnsTheDeserializedList(): void
    {
        $serializer = $this->createMock(SerializerInterface::class);
        $serializer->expects($this->once())
            ->method('deserialize')
            ->with('body', 'Acme\Model\Item[]', 'json')
            ->willReturn(['first', 'second']);

        $endpoint = new class() extends \BaseEndpoint {
            public function callDeserializeListResponse(SerializerInterface $serializer, string $body, string $type, string $format = 'json'): array
            {
                return $this->deserializeListResponse($serializer, $body, $type, $format);
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }
        };

        self::assertSame(['first', 'second'], $endpoint->callDeserializeListResponse($serializer, 'body', 'Acme\Model\Item[]'));
    }

    /**
     * A malformed JSON body read through the serializer throws the MalformedJsonException of a
     * body decoded by the generated code, for a model and for a list.
     */
    public function testDeserializeResponseTurnsMalformedJsonIntoAMalformedJsonException(): void
    {
        $serializer = new Serializer([new ArrayDenormalizer()], [new JsonEncoder()]);
        $endpoint = $this->getDeserializingEndpoint();

        foreach (['deserializeResponse' => \stdClass::class, 'deserializeListResponse' => \stdClass::class . '[]'] as $method => $type) {
            try {
                $endpoint->deserialize($method, $serializer, '{"broken": ', $type, 'json');
                self::fail($method . ' did not throw.');
            } catch (MalformedJsonException $exception) {
                self::assertSame('Malformed JSON response body.', $exception->getMessage());
                self::assertInstanceOf(NotEncodableValueException::class, $exception->getPrevious());
            }
        }
    }

    /**
     * Another format keeps the exception of the serializer: it may mean the serializer has no
     * decoder for that format.
     */
    public function testDeserializeResponseKeepsTheExceptionOfAnotherFormat(): void
    {
        $serializer = new Serializer([], [new JsonEncoder()]);

        $this->expectException(NotEncodableValueException::class);
        $this->getDeserializingEndpoint()->deserialize('deserializeResponse', $serializer, 'a=b', \stdClass::class, 'form');
    }

    public function testDeserializeResponseReturnsTheDeserializedValue(): void
    {
        $serializer = $this->createStub(SerializerInterface::class);
        $model = new \stdClass();
        $serializer->method('deserialize')->willReturn($model);

        self::assertSame($model, $this->getDeserializingEndpoint()->deserialize('deserializeResponse', $serializer, '{}', \stdClass::class, 'json'));
    }

    private function getDeserializingEndpoint(): object
    {
        return new class() extends \BaseEndpoint {
            public function deserialize(string $method, SerializerInterface $serializer, string $body, string $type, string $format): mixed
            {
                return $this->{$method}($serializer, $body, $type, $format);
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }
        };
    }

    public function testDeserializeListResponsePreservesTraversableKeys(): void
    {
        $deserialized = new \ArrayIterator(['b' => 'two', 'a' => 'one']);
        $serializer = $this->createStub(SerializerInterface::class);
        $serializer->method('deserialize')->willReturn($deserialized);

        $endpoint = new class() extends \BaseEndpoint {
            public function callDeserializeListResponse(SerializerInterface $serializer, string $body, string $type, string $format = 'json'): array
            {
                return $this->deserializeListResponse($serializer, $body, $type, $format);
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }
        };

        self::assertSame(['b' => 'two', 'a' => 'one'], $endpoint->callDeserializeListResponse($serializer, 'body', 'Acme\Model\Item[]'));
    }

    public static function styledPathParamsProvider(): iterable
    {
        // OpenAPI style examples, https://spec.openapis.org/oas/v3.1.0.html#style-examples
        yield 'simple primitive' => ['id', 5, ['id' => ['style' => 'simple', 'explode' => false]], '5'];
        yield 'simple array' => ['id', [3, 4, 5], ['id' => ['style' => 'simple', 'explode' => false]], '3,4,5'];
        yield 'simple object non exploded' => ['role', ['role' => 'admin', 'firstName' => 'Alex'], ['role' => ['style' => 'simple', 'explode' => false]], 'role,admin,firstName,Alex'];
        yield 'simple object exploded' => ['role', ['role' => 'admin', 'firstName' => 'Alex'], ['role' => ['style' => 'simple', 'explode' => true]], 'role=admin,firstName=Alex'];
        yield 'label primitive' => ['id', 5, ['id' => ['style' => 'label', 'explode' => false]], '.5'];
        yield 'label array non exploded' => ['id', [3, 4, 5], ['id' => ['style' => 'label', 'explode' => false]], '.3,4,5'];
        yield 'label array exploded' => ['id', [3, 4, 5], ['id' => ['style' => 'label', 'explode' => true]], '.3.4.5'];
        yield 'label object non exploded' => ['role', ['role' => 'admin', 'firstName' => 'Alex'], ['role' => ['style' => 'label', 'explode' => false]], '.role,admin,firstName,Alex'];
        yield 'label object exploded' => ['role', ['role' => 'admin', 'firstName' => 'Alex'], ['role' => ['style' => 'label', 'explode' => true]], '.role=admin.firstName=Alex'];
        yield 'matrix primitive' => ['id', 5, ['id' => ['style' => 'matrix', 'explode' => false]], ';id=5'];
        yield 'matrix array non exploded' => ['id', [3, 4, 5], ['id' => ['style' => 'matrix', 'explode' => false]], ';id=3,4,5'];
        yield 'matrix array exploded' => ['id', [3, 4, 5], ['id' => ['style' => 'matrix', 'explode' => true]], ';id=3;id=4;id=5'];
        yield 'matrix object non exploded' => ['id', ['role' => 'admin', 'firstName' => 'Alex'], ['id' => ['style' => 'matrix', 'explode' => false]], ';id=role,admin,firstName,Alex'];
        yield 'matrix object exploded' => ['id', ['role' => 'admin', 'firstName' => 'Alex'], ['id' => ['style' => 'matrix', 'explode' => true]], ';role=admin;firstName=Alex'];

        yield 'default style keeps separators literal (issue #1165)' => ['ids', ['1', '2', '3'], [], '1,2,3'];
        yield 'default style on an object' => ['role', ['role' => 'admin'], [], 'role,admin'];
        yield 'values are percent encoded, delimiters stay literal' => ['ids', ['a b', 'c?d'], [], 'a%20b,c%3Fd'];
        yield 'matrix name is percent encoded' => ['unit:mm', 5, ['unit:mm' => ['style' => 'matrix']], ';unit%3Amm=5'];
        yield 'null items are skipped' => ['ids', ['a', null, 'b'], [], 'a,b'];
        yield 'empty array with label style' => ['ids', [], ['ids' => ['style' => 'label']], ''];
        yield 'int and bool values are stringified' => ['id', [1, false], [], '1,0'];
    }

    #[DataProvider('styledPathParamsProvider')]
    public function testStyledPathParamsWillBeProperlyEncoded(string $name, mixed $value, array $pathStyles, string $expected): void
    {
        $endpoint = $this->getPathEndpoint($pathStyles);

        self::assertSame($expected, $endpoint->callEncodePathStyledValue($name, $value));
    }

    public function testUnsupportedPathStyleThrowsException(): void
    {
        $endpoint = $this->getPathEndpoint(['id' => ['style' => 'form']]);

        $this->expectException(\InvalidArgumentException::class);

        $endpoint->callEncodePathStyledValue('id', ['a']);
    }

    public function testNestedPathValueThrowsException(): void
    {
        $endpoint = $this->getPathEndpoint(['ids' => ['style' => 'simple']]);

        $this->expectException(\InvalidArgumentException::class);

        $endpoint->callEncodePathStyledValue('ids', [['nested']]);
    }

    private function getPathEndpoint(array $pathStyles = []): object
    {
        return new class($pathStyles) extends \BaseEndpoint {
            private array $pathStyles;

            public function __construct(array $pathStyles)
            {
                $this->pathStyles = $pathStyles;
            }

            public function callEncodePathStyledValue(string $name, mixed $value): string
            {
                return $this->encodePathStyledValue($name, $value);
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }

            protected function getPathStyles(): array
            {
                return $this->pathStyles;
            }
        };
    }

    private function getEndpoint(array $queryParams, array $allowReserved = [], array $queryStyles = []): object
    {
        return new class($queryParams, $allowReserved, $queryStyles) extends \BaseEndpoint {
            private array $allowReserved;
            private array $queryStyles;

            public function __construct(array $queryParams, array $allowReserved, array $queryStyles)
            {
                $this->queryParameters = $queryParams;
                $this->allowReserved = $allowReserved;
                $this->queryStyles = $queryStyles;
            }

            public function getMethod(): string
            {
                return 'GET';
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], null];
            }

            public function getUri(): string
            {
                return '/test';
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            protected function transformResponseBody(
                ResponseInterface $response,
                SerializerInterface $serializer,
                ?string $contentType = null,
            ) {
                return null;
            }

            public function getFetchMode(): string
            {
                return 'lazy';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return $response;
            }

            protected function getQueryOptionsResolver(): OptionsResolver
            {
                $optionsResolver = parent::getQueryOptionsResolver();
                $optionsResolver->setDefined(array_keys($this->queryParameters));

                return $optionsResolver;
            }

            protected function getQueryAllowReserved(): array
            {
                return $this->allowReserved;
            }

            protected function getQueryStyles(): array
            {
                return $this->queryStyles;
            }
        };
    }
}
