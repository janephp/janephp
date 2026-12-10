<?php

namespace Jane\Component\OpenApiCommon\Tests\Guesser;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\OpenApiCommon\Guesser\WhitelistedPaths;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WhitelistedPathsTest extends TestCase
{
    private const METHODS = ['DELETE', 'GET', 'HEAD', 'OPTIONS', 'PATCH', 'POST', 'PUT'];

    public function testAPathMatchingNoEntryIsNotWhitelisted(): void
    {
        self::assertNull(WhitelistedPaths::allowedMethods('/owners', ['^/pets'], self::METHODS));
    }

    public function testAnEntryWithoutMethodsAllowsEveryMethod(): void
    {
        self::assertSame(self::METHODS, WhitelistedPaths::allowedMethods('/pets', ['^/pets'], self::METHODS));
        self::assertSame(self::METHODS, WhitelistedPaths::allowedMethods('/pets', [['^/pets']], self::METHODS));
    }

    public function testTheMethodsOfEveryMatchingEntryAreMerged(): void
    {
        self::assertSame(['GET', 'POST', 'DELETE'], WhitelistedPaths::allowedMethods('/pets', [
            ['^/pets$', 'GET'],
            ['^/owners$', 'PUT'],
            ['^/pets', ['POST', 'GET']],
            ['/pets', ['DELETE']],
        ], self::METHODS));
    }

    public function testMethodsAreCaseInsensitive(): void
    {
        self::assertSame(['GET', 'POST'], WhitelistedPaths::allowedMethods('/pets', [['^/pets$', 'get'], ['^/pets$', ['Post']]], self::METHODS));
    }

    public function testAHashInAPathRegexNeedsNoEscaping(): void
    {
        self::assertSame(['GET'], WhitelistedPaths::allowedMethods('/pets#archived', [['^/pets#archived$', 'GET']], self::METHODS));
        self::assertSame(['GET'], WhitelistedPaths::allowedMethods('/pets#archived', [['^/pets\#archived$', 'GET']], self::METHODS));
        self::assertSame('#^/a\#b\#c$#', WhitelistedPaths::regex('^/a#b\#c$'));
    }

    /**
     * @return \Generator<string, array{0: array<mixed>, 1: string}>
     */
    public static function provideInvalidWhitelists(): \Generator
    {
        yield 'invalid regex' => [['^/pets($'], 'whitelisted-paths[0]: "^/pets($" is not a valid path regex: Compilation failed: missing closing parenthesis at offset 8.'];
        yield 'regex ending with a backslash' => [['^/pets\\'], 'whitelisted-paths[0]: "^/pets\\" is not a valid path regex'];
        yield 'not a string' => [[42], 'whitelisted-paths[0]: expected a path regex or a [path regex, method(s)] entry; int given.'];
        yield 'too many items' => [[['^/pets', 'GET', 'extra']], 'whitelisted-paths[0]: expected a path regex or a [path regex, method(s)] entry; array given.'];
        yield 'methods of a wrong type' => [[['^/pets', 42]], 'whitelisted-paths[0]: the methods must be a string or a list of strings; int given.'];
    }

    /**
     * @param array<mixed> $whitelistedPaths
     */
    #[DataProvider('provideInvalidWhitelists')]
    public function testAnInvalidWhitelistIsRejected(array $whitelistedPaths, string $message): void
    {
        $this->expectException(InvalidOptionException::class);
        $this->expectExceptionMessage($message);

        WhitelistedPaths::validate($whitelistedPaths);
    }

    public function testAValidWhitelistIsAccepted(): void
    {
        $this->expectNotToPerformAssertions();

        WhitelistedPaths::validate(['^/pets', ['^/owners#x'], ['^/a', 'get'], ['^/b', ['GET', 'post']]]);
    }
}
