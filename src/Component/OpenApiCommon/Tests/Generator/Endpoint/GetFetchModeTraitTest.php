<?php

namespace Jane\Component\OpenApiCommon\Tests\Generator\Endpoint;

use Jane\Component\OpenApiCommon\Generator\Endpoint\GetFetchModeTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GetFetchModeTraitTest extends TestCase
{
    private static function targetClass(string $method, array $outputTypes, bool $ghostableResponses = true): string
    {
        $generator = new class() {
            use GetFetchModeTrait;
        };
        $operation = new OperationGuess(new \stdClass(), new \stdClass(), '/pets', $method, '#/paths');

        return (new Standard())->prettyPrint($generator->getTargetClassMethod($operation, $outputTypes, $ghostableResponses)->stmts);
    }

    public function testASingleModelIsTheTargetClass(): void
    {
        self::assertSame('return \Ns\Model\Pet::class;', self::targetClass('get', ['\Ns\Model\Pet']));
        self::assertSame('return \Ns\Model\Pet::class;', self::targetClass('head', ['\Ns\Model\Pet']));
    }

    /**
     * @return iterable<string, array{string, list<string>, bool}>
     */
    public static function provideNotGhostable(): iterable
    {
        yield 'a response that can be null (a 304, an undeclared status...)' => ['get', ['\Ns\Model\Pet', 'null'], true];
        yield 'null first' => ['get', ['null', '\Ns\Model\Pet'], true];
        yield 'an enum, a subclass or a union branch' => ['get', ['\Ns\Model\Pet'], false];
        yield 'a list' => ['get', ['\Ns\Model\Pet[]'], true];
        yield 'a union' => ['get', ['\Ns\Model\Cat|\Ns\Model\Dog'], true];
        yield 'two models' => ['get', ['\Ns\Model\Cat', '\Ns\Model\Dog'], true];
        yield 'a scalar' => ['get', ['string'], true];
        yield 'a mutating verb' => ['post', ['\Ns\Model\Pet'], true];
    }

    #[DataProvider('provideNotGhostable')]
    public function testNotGhostableResponsesHaveNoTargetClass(string $method, array $outputTypes, bool $ghostableResponses): void
    {
        self::assertSame('return null;', self::targetClass($method, $outputTypes, $ghostableResponses));
    }
}
