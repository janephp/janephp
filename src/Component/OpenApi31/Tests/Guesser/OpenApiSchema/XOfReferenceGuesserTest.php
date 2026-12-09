<?php

namespace Jane\Component\OpenApi31\Tests\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\ChainGuesser;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Guesser\OpenApiSchema\AnyOfReferenceGuesser;
use Jane\Component\OpenApi31\Guesser\OpenApiSchema\OneOfReferenceGuesser;
use Jane\Component\OpenApi31\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Guesser\OpenApiSchema\AbstractXOfReferenceGuesser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

/**
 * The 3.1 anyOf / oneOf reference guessers inspect each resolved union branch
 * to decide whether it carries denormalizable content. A branch that declares
 * no `allOf` keyword is denormalized into a `Schema` whose typed `$allOf`
 * property is never assigned, and reading it unguarded fatals with
 * "Typed property … ::$allOf must not be accessed before initialization"
 * instead of generating the client.
 */
class XOfReferenceGuesserTest extends TestCase
{
    private string $document;

    protected function setUp(): void
    {
        $this->document = sys_get_temp_dir() . '/jane-openapi31-xof-allof-' . bin2hex(random_bytes(8)) . '.json';

        file_put_contents($this->document, json_encode([
            'components' => [
                'schemas' => [
                    // No `type`, no `allOf`: both keywords are absent from the
                    // denormalized model.
                    'WithoutAllOf' => [
                        'description' => 'A branch carrying neither a type nor a composition keyword',
                    ],
                    'WithAllOf' => [
                        'allOf' => [
                            ['$ref' => '#/components/schemas/WithoutAllOf'],
                        ],
                    ],
                ],
            ],
        ], \JSON_UNESCAPED_SLASHES));
    }

    protected function tearDown(): void
    {
        if (file_exists($this->document)) {
            unlink($this->document);
        }
    }

    #[DataProvider('guesserProvider')]
    public function testUnionBranchWithoutAllOfKeywordIsSkippedInsteadOfFataling(string $guesserClass, string $unionKeyword): void
    {
        $guesser = $this->createGuesser($guesserClass);

        $object = new Schema();
        $object->{$unionKeyword} = [new Reference('#/components/schemas/WithoutAllOf', $this->document)];

        self::assertTrue($guesser->supportObject($object));

        $type = $guesser->guessType($object, 'Union', '#/components/schemas/Union', new Registry());

        self::assertInstanceOf(MultipleType::class, $type);
        self::assertSame([], $type->getTypes());
    }

    #[DataProvider('guesserProvider')]
    public function testUnionBranchWithAnAllOfKeywordStillCounts(string $guesserClass, string $unionKeyword): void
    {
        $guesser = $this->createGuesser($guesserClass);

        $object = new Schema();
        $object->{$unionKeyword} = [
            new Reference('#/components/schemas/WithoutAllOf', $this->document),
            new Reference('#/components/schemas/WithAllOf', $this->document),
        ];

        $type = $guesser->guessType($object, 'Union', '#/components/schemas/Union', new Registry());

        self::assertInstanceOf(MultipleType::class, $type);
        self::assertCount(1, $type->getTypes());
    }

    /**
     * @see https://github.com/janephp/janephp/issues/1187
     */
    #[DataProvider('guesserProvider')]
    public function testUnionOfInlineObjectBranchesIsSupported(string $guesserClass, string $keyword): void
    {
        $guesser = new $guesserClass($this->createStub(DenormalizerInterface::class), new Naming(), Schema::class);

        $objectBranch = static function (string $error): Schema {
            $property = new Schema();
            $property->type = 'string';
            $property->const = $error;

            $branch = new Schema();
            $branch->type = 'object';
            $branch->properties = ['error' => $property];

            return $branch;
        };
        $inlineObjects = new Schema();
        $inlineObjects->{$keyword} = [$objectBranch('invalid_code'), $objectBranch('invalid_grant')];

        $string = new Schema();
        $string->type = 'string';
        $null = new Schema();
        $null->type = 'null';
        $nullableScalar = new Schema();
        $nullableScalar->{$keyword} = [$string, $null];

        self::assertTrue($guesser->supportObject($inlineObjects));
        // A scalar anyOf is typed by the anyOf guesser; a scalar oneOf is left to OneOfGuesser.
        self::assertSame('anyOf' === $keyword, $guesser->supportObject($nullableScalar));

        // So is an anyOf whose reference follows a null branch.
        $nullFirst = new Schema();
        $nullFirst->{$keyword} = [$null, new Reference('#/components/schemas/Cat', $this->document)];
        self::assertSame('anyOf' === $keyword, $guesser->supportObject($nullFirst));

        // A branch without a type, next to no reference, leaves the union untyped.
        $untyped = new Schema();
        $untyped->{$keyword} = [$string, new Schema()];
        self::assertFalse($guesser->supportObject($untyped));
    }

    public static function guesserProvider(): iterable
    {
        yield 'anyOf' => [AnyOfReferenceGuesser::class, 'anyOf'];
        yield 'oneOf' => [OneOfReferenceGuesser::class, 'oneOf'];
    }

    private function createGuesser(string $guesserClass): AbstractXOfReferenceGuesser
    {
        $denormalizer = $this->createStub(DenormalizerInterface::class);
        $denormalizer
            ->method('denormalize')
            ->willReturnCallback(static function ($data): Schema {
                $schema = new Schema();

                // The generated normalizers only assign the keywords the
                // document declares; every other typed property of the model
                // stays uninitialized.
                foreach (['type', 'allOf', 'anyOf', 'oneOf'] as $keyword) {
                    if (\array_key_exists($keyword, $data)) {
                        $schema->{$keyword} = $data[$keyword];
                    }
                }

                return $schema;
            });

        $guesser = new $guesserClass($denormalizer, new Naming(), Schema::class);
        $guesser->setChainGuesser(new ChainGuesser());

        return $guesser;
    }
}
