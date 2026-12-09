<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Serializer;

/**
 * A discriminated oneOf picks its branch whatever the form of the mapping: a bare schema name, a pointer without its
 * "#", no mapping at all (the schema name is the value), or an inline branch told by its own enum. A single reference
 * wrapped in allOf, nullable or not, is typed with the referenced model.
 */
class DiscriminatorUnionRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\DiscriminatorUnionRuntime';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/discriminator-union', self::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testEachMappingFormPicksItsBranch(): void
    {
        $owner = $this->getOwner([
            'bareNameMapping' => ['petType' => 'dog', 'bark' => 'woof'],
            'noMapping' => ['petType' => 'Cat', 'meow' => 'meow'],
            'inlineBranch' => ['petType' => 'bird', 'wings' => 2],
        ]);

        self::assertInstanceOf(self::fqcn('Model\Dog'), $owner->bareNameMapping);
        self::assertSame('woof', $owner->bareNameMapping->bark);
        self::assertInstanceOf(self::fqcn('Model\Cat'), $owner->noMapping);
        self::assertSame('meow', $owner->noMapping->meow);
        self::assertInstanceOf(self::fqcn('Model\OwnerInlineBranchOneOf1'), $owner->inlineBranch);
        self::assertSame(2, $owner->inlineBranch->wings);
    }

    public function testASingleReferenceInAllOfIsTheReferencedModel(): void
    {
        $owner = $this->getOwner([
            'nullablePet' => ['petType' => 'cat', 'meow' => 'meow'],
            'singleReference' => ['petType' => 'dog', 'bark' => 'woof'],
        ]);

        self::assertInstanceOf(self::fqcn('Model\Cat'), $owner->nullablePet);
        self::assertInstanceOf(self::fqcn('Model\Dog'), $owner->singleReference);
        self::assertNull($this->getOwner(['nullablePet' => null])->nullablePet);
    }

    public function testAParentWhoseDiscriminatorNamesAChildIsNormalizedAsTheParent(): void
    {
        $pet = new (self::fqcn('Model\Pet'))();
        $pet->name = 'Tom';
        $pet->petType = 'cat';

        $normalizer = new (self::fqcn('Normalizer\JaneObjectNormalizer'))();
        $serializer = new Serializer([$normalizer]);

        self::assertSame(['name' => 'Tom', 'petType' => 'cat'], $serializer->normalize($pet));
    }

    private function getOwner(array $data): object
    {
        $httpClient = new MockHttpClient(new MockResponse(json_encode($data, \JSON_THROW_ON_ERROR), ['http_code' => 200, 'response_headers' => ['Content-Type' => 'application/json']]), 'https://api.example.com');

        return (self::NAMESPACE . '\Client')::create($httpClient)->getOwner();
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }
}
