<?php

namespace Jane\Component\OpenApiCommon\Tests\Guesser;

use Jane\Component\OpenApiCommon\Guesser\OpenApiSchema\DiscriminatorMappingResolver;
use PHPUnit\Framework\TestCase;

class DiscriminatorMappingResolverTest extends TestCase
{
    private const BRANCHES = ['#/components/schemas/Cat', '#/components/schemas/Dog', '#/components/schemas/Bird'];

    public function testEachMappingFormNamesItsBranch(): void
    {
        $discriminator = new \stdClass();
        $discriminator->mapping = [
            'cat' => 'Cat',
            'dog' => 'components/schemas/Dog',
            'bird' => '#/components/schemas/Bird',
        ];

        self::assertSame(
            ['#/components/schemas/Cat' => ['cat'], '#/components/schemas/Dog' => ['dog'], '#/components/schemas/Bird' => ['bird']],
            DiscriminatorMappingResolver::branchDiscriminants($discriminator, '/openapi.json#/components/schemas/Owner/properties/pet', self::BRANCHES)
        );
    }

    public function testABranchLeftOutOfTheMappingIsToldByItsSchemaName(): void
    {
        $discriminator = new \stdClass();
        $discriminator->mapping = ['cat' => 'Cat'];

        self::assertSame(
            ['#/components/schemas/Cat' => ['cat'], '#/components/schemas/Dog' => ['Dog'], '#/components/schemas/Bird' => ['Bird']],
            DiscriminatorMappingResolver::branchDiscriminants($discriminator, '/openapi.json#', self::BRANCHES)
        );
    }

    public function testAnUninitializedMappingIsNoMapping(): void
    {
        $discriminator = new class() {
            public string $propertyName = 'petType';
            public ?iterable $mapping;
        };

        self::assertSame(
            ['#/components/schemas/Cat' => ['Cat']],
            DiscriminatorMappingResolver::branchDiscriminants($discriminator, '/openapi.json#', ['#/components/schemas/Cat'])
        );
    }

    public function testEveryValueNamingABranchTellsIt(): void
    {
        $discriminator = new \stdClass();
        $discriminator->mapping = ['cat' => 'Cat', 'kitten' => 'Cat', '1' => 'Dog'];

        self::assertSame(
            ['#/components/schemas/Cat' => ['cat', 'kitten'], '#/components/schemas/Dog' => ['1']],
            DiscriminatorMappingResolver::branchDiscriminants($discriminator, '/openapi.json#', ['#/components/schemas/Cat', '#/components/schemas/Dog'])
        );
    }
}
