<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecClientTrait;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Finder\Finder;

/**
 * The name of a body parameter becomes a PHP variable: it is normalized like
 * the name of every other parameter.
 */
class BodyParameterNameTest extends TestCase
{
    use InlineSpecClientTrait;

    private const VARIABLE_NAME = '/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    public function testBodyParameterNameIsSanitized(): void
    {
        $directory = $this->generate('a){}}echo(1);?>');

        $this->assertGeneratedCodeParses($directory);

        foreach (['Client.php', 'Endpoint/UpdatePet.php'] as $file) {
            $names = $this->variableNames($directory . '/' . $file);

            self::assertNotSame([], $names);

            foreach ($names as $name) {
                self::assertMatchesRegularExpression(self::VARIABLE_NAME, $name, \sprintf('Invalid variable name in %s.', $file));
            }
        }

        self::assertSame('aEcho1', $this->bodyParameterName($directory));
    }

    /**
     * @dataProvider regularNameProvider
     */
    public function testRegularBodyParameterNamesAreUnchanged(string $name, string $expected): void
    {
        $directory = $this->generate($name);

        $this->assertGeneratedCodeParses($directory);
        self::assertSame($expected, $this->bodyParameterName($directory));
    }

    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function regularNameProvider(): iterable
    {
        yield 'plain' => ['body', 'body'];
        yield 'dash' => ['user-data', 'userData'];
        yield 'underscore' => ['user_data', 'userData'];
    }

    private function generate(string $bodyParameterName): string
    {
        return $this->generateClientFromSpec([
            'swagger' => '2.0',
            'info' => ['title' => 'Body parameter name', 'version' => '1.0.0'],
            'paths' => [
                '/pets' => [
                    'post' => [
                        'operationId' => 'updatePet',
                        'consumes' => ['application/json'],
                        'parameters' => [
                            [
                                'name' => $bodyParameterName,
                                'in' => 'body',
                                'required' => true,
                                'schema' => ['$ref' => '#/definitions/Pet'],
                            ],
                        ],
                        'responses' => [
                            '204' => ['description' => 'Updated'],
                        ],
                    ],
                ],
            ],
            'definitions' => [
                'Pet' => [
                    'type' => 'object',
                    'properties' => ['name' => ['type' => 'string']],
                ],
            ],
        ], 'JaneTest\OpenApi2BodyParameterName');
    }

    /**
     * Every generated file is valid PHP: the parser throws on a syntax error.
     */
    private function assertGeneratedCodeParses(string $directory): void
    {
        $files = 0;

        foreach ((new Finder())->in($directory)->files()->name('*.php') as $file) {
            $this->parse($file->getPathname());
            ++$files;
        }

        self::assertGreaterThan(0, $files);
    }

    /**
     * @return list<string>
     */
    private function variableNames(string $file): array
    {
        $names = [];

        foreach ((new NodeFinder())->findInstanceOf($this->parse($file), Node\Expr\Variable::class) as $variable) {
            self::assertIsString($variable->name);
            $names[] = $variable->name;
        }

        return $names;
    }

    /**
     * Name of the first parameter of the endpoint constructor, which is the body.
     */
    private function bodyParameterName(string $directory): string
    {
        $constructor = (new NodeFinder())->findFirst($this->parse($directory . '/Endpoint/UpdatePet.php'), static fn (Node $node): bool => $node instanceof Node\Stmt\ClassMethod
            && '__construct' === $node->name->toString());

        self::assertInstanceOf(Node\Stmt\ClassMethod::class, $constructor);
        self::assertNotSame([], $constructor->params);

        $variable = $constructor->params[0]->var;
        self::assertInstanceOf(Node\Expr\Variable::class, $variable);
        self::assertIsString($variable->name);

        return $variable->name;
    }

    /**
     * @return Node[]
     */
    private function parse(string $file): array
    {
        return (array) (new ParserFactory())->createForHostVersion()->parse((string) file_get_contents($file));
    }
}
