<?php

namespace Jane\Component\JsonSchema\Tests\Validation;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoader;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoader;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\ArrayItemsObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\ArrayObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\Catalog;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\ConstEnumObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\FormatObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\MapObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\MixedFormatObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\Node;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\NumberObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\NumericObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\ObjectObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\PatternObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\PatternPropertiesObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\ReadWriteObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\RootLevel;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\Shop;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\SimpleObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\SimpleObjectSubProperty;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\StringObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\TypeObject;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\UnionHolder;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\UnionPerson;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\UnionRoot;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Model\VerifyNullableStringPropertyWithMinLengthValidatesCorrectly;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\ArrayItemsObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\ArrayObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\FormatObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\JaneObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\NumericObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\ObjectObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\RootLevelNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\RootSubLevel1Normalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\RootSubLevel2Normalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\ShopNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\SimpleObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\SimpleObjectSubPropertyNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\StringObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\TypeObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Normalizer\VerifyNullableStringPropertyWithMinLengthValidatesCorrectlyNormalizer;
use Jane\Component\JsonSchema\Tests\Validation\Generated\Runtime\Normalizer\ValidationException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\Hostname;

class ValidationTest extends TestCase
{
    public function testValidation(): void
    {
        // 1. Generate
        $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader());
        $inputArray = new ArrayInput([
            '--config-file' => __DIR__ . \DIRECTORY_SEPARATOR . '.jane',
        ], $command->getDefinition());

        $command->execute($inputArray, new NullOutput());

        // 2. Numeric
        $this->numericValidation();

        // 3. String
        $this->stringValidation();

        // 4. Array
        $this->arrayValidation();

        // 5. Format
        $this->formatValidation();

        // 6. Object
        $this->objectValidation();

        // 7. Type
        $this->typeValidation();

        // 8. Normalize
        $this->normalizeValidation();

        // 9. Nullable
        $this->nullableValidation();

        // 10. SubModel
        $this->subModelValidation();

        // 11. Nested SubModel
        $this->nestedSubModelValidation();

        // 12.
        $this->verifyNullableStringPropertyWithMinLengthValidatesCorrectly();

        // 13. Array items validation
        $this->arrayItemsValidation();

        // 14. A model that references itself, violation paths
        $this->selfReferenceValidation();
        $this->referencedItemsValidation();

        // 15. Numbers, booleans and the root payload
        $this->numberValidation();
        $this->booleanIsNotCastBeforeValidation();
        $this->rootPayloadValidation();

        // 16. readOnly / writeOnly
        $this->readOnlyWriteOnlyValidation();

        // 17. Patterns and formats
        $this->patternValidation();
        $this->formatEdgeCasesValidation();

        // 18. Enums and consts
        $this->constEnumValidation();

        // 19. Pattern and additional properties
        $this->patternPropertiesValidation();
        $this->additionalPropertiesValidation();

        // 20. A union branch below the first level
        $this->nestedUnionBranchValidation();
    }

    private function numericValidation(): void
    {
        $normalizer = new NumericObjectNormalizer();

        $data = $normalizer->denormalize([
            'numericMultipleOf' => 10,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericMultipleOf' => 11,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericMultipleOf]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'numericMaximum' => 5,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $data = $normalizer->denormalize([
            'numericMaximum' => 10,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericMaximum' => 11,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericMaximum]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'numericExclusiveMaximum' => 5,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericExclusiveMaximum' => 10,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericExclusiveMaximum]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericExclusiveMaximum' => 11,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericExclusiveMaximum]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'numericMinimum' => 11,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $data = $normalizer->denormalize([
            'numericMinimum' => 10,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericMinimum' => 5,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericMinimum]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'numericExclusiveMinimum' => 11,
        ], NumericObject::class);
        $this->assertInstanceOf(NumericObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericExclusiveMinimum' => 10,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericExclusiveMinimum]', $caughtException->getViolationList()->get(0)->getPropertyPath());
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numericExclusiveMinimum' => 5,
            ], NumericObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numericExclusiveMinimum]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function stringValidation(): void
    {
        $normalizer = new StringObjectNormalizer();

        $caughtException = null;
        try {
            $normalizer->denormalize([], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(2, $caughtException->getViolationList()->count());
        $this->assertEquals('[enumString]', $caughtException->getViolationList()->get(0)->getPropertyPath());
        $this->assertEquals('[enumNoType]', $caughtException->getViolationList()->get(1)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'random',
                'enumNoType' => 'bar',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[enumString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
            'constString' => 'Michel',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'constString' => 'Gérard',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[constString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
            'minLengthString' => 'azertyuiop',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'minLengthString' => 'azerty',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[minLengthString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
            'maxLengthString' => 'azerty',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'maxLengthString' => 'azertyazertyazertyazertyazertyazertyazertyazerty',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[maxLengthString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
            'minMaxLengthString' => 'azertyuiop',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'minMaxLengthString' => 'azertyazertyazertyazertyazertyazertyazertyazerty',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[minMaxLengthString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'minMaxLengthString' => 'azerty',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[minMaxLengthString]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'enumString' => 'foo',
            'enumNoType' => 'bar',
            'patternString' => '655f705b-03b5-4c26-9181-abcae45f8f26',
        ], StringObject::class);
        $this->assertInstanceOf(StringObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumString' => 'foo',
                'enumNoType' => 'bar',
                'patternString' => 'éééééééééééé',
            ], StringObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[patternString]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function arrayValidation(): void
    {
        $normalizer = new ArrayObjectNormalizer();

        $data = $normalizer->denormalize([
            'arrayMinItems' => ['foo', 'bar', 'baz'],
        ], ArrayObject::class);
        $this->assertInstanceOf(ArrayObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayMinItems' => [],
            ], ArrayObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[arrayMinItems]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'arrayMaxItems' => ['foo', 'bar', 'baz'],
        ], ArrayObject::class);
        $this->assertInstanceOf(ArrayObject::class, $data);

        $data = $normalizer->denormalize([
            'arrayMaxItems' => [],
        ], ArrayObject::class);
        $this->assertInstanceOf(ArrayObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayMaxItems' => ['foo', 'bar', 'baz', 'foo', 'bar', 'baz'],
            ], ArrayObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[arrayMaxItems]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'arrayMinMaxItems' => ['foo', 'bar', 'baz'],
        ], ArrayObject::class);
        $this->assertInstanceOf(ArrayObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayMinMaxItems' => [],
            ], ArrayObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[arrayMinMaxItems]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayMinMaxItems' => ['foo', 'bar', 'baz', 'foo', 'bar', 'baz'],
            ], ArrayObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[arrayMinMaxItems]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'arrayUnique' => ['foo', 'bar', 'baz'],
        ], ArrayObject::class);
        $this->assertInstanceOf(ArrayObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayUnique' => ['foo', 'foo', 'bar', 'baz'],
            ], ArrayObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());

        $propertyPath = $caughtException->getViolationList()->get(0)->getPropertyPath();
        $this->assertMatchesRegularExpression('/\[arrayUnique\](\[1\])?/', $propertyPath);
    }

    private function formatValidation(): void
    {
        $normalizer = new FormatObjectNormalizer();

        $data = $normalizer->denormalize([
            'emailFormat' => 'foo@google.com',
        ], FormatObject::class);
        $this->assertInstanceOf(FormatObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'emailFormat' => 'google.com',
            ], FormatObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[emailFormat]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        if (class_exists(Hostname::class)) {
            $data = $normalizer->denormalize([
                'hostnameFormat' => 'google.com',
            ], FormatObject::class);
            $this->assertInstanceOf(FormatObject::class, $data);

            $caughtException = null;
            try {
                $normalizer->denormalize([
                    'hostnameFormat' => 'foo@google.com',
                ], FormatObject::class);
            } catch (ValidationException $exception) {
                $caughtException = $exception;
            }

            $this->assertInstanceOf(ValidationException::class, $caughtException);
            $this->assertEquals(400, $caughtException->getCode());
            $this->assertEquals(1, $caughtException->getViolationList()->count());
            $this->assertEquals('[hostnameFormat]', $caughtException->getViolationList()->get(0)->getPropertyPath());
        }

        $data = $normalizer->denormalize([
            'ipv4Format' => '1.2.3.4',
        ], FormatObject::class);
        $this->assertInstanceOf(FormatObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'ipv4Format' => '270.2.3.4',
            ], FormatObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[ipv4Format]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'ipv6Format' => '2001:db8:0:85a3:0:0:ac1f:8001',
        ], FormatObject::class);
        $this->assertInstanceOf(FormatObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'ipv6Format' => 'db8:0:85a3:0:0:ac1f:8001',
            ], FormatObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[ipv6Format]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'uuidFormat' => '8309e3b3-0c6c-4ab8-b450-e7564f6d07fd',
        ], FormatObject::class);
        $this->assertInstanceOf(FormatObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'uuidFormat' => '8309e3b3-0c6c-4ab8-b450-e7564f6',
            ], FormatObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[uuidFormat]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function objectValidation(): void
    {
        $normalizer = new ObjectObjectNormalizer();

        $data = $normalizer->denormalize([
            'stringProperty' => 'foo',
        ], ObjectObject::class);
        $this->assertInstanceOf(ObjectObject::class, $data);

        $data = $normalizer->denormalize([
            'stringProperty' => 'foo',
            'stringProperty2' => 'bar',
            'stringProperty3' => 'baz',
            'stringProperty4' => 'toto',
        ], ObjectObject::class);
        $this->assertInstanceOf(ObjectObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([], ObjectObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('', $caughtException->getViolationList()->get(0)->getPropertyPath());
        $this->assertInstanceOf(Count::class, $caughtException->getViolationList()->get(0)->getConstraint());

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'stringProperty' => 'foo',
                'stringProperty2' => 'bar',
                'stringProperty3' => 'baz',
                'stringProperty4' => 'toto',
                'stringProperty5' => 'tototo',
                'stringProperty6' => 'totototo',
            ], ObjectObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('', $caughtException->getViolationList()->get(0)->getPropertyPath());
        $this->assertInstanceOf(Count::class, $caughtException->getViolationList()->get(0)->getConstraint());
    }

    private function typeValidation(): void
    {
        $normalizer = new TypeObjectNormalizer();

        $data = $normalizer->denormalize([
            'stringProperty' => 'foo',
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'stringProperty' => 1,
            ], TypeObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[stringProperty]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'integerProperty' => 1,
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'integerProperty' => 'foo',
            ], TypeObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[integerProperty]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'booleanProperty' => true,
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'booleanProperty' => 1.0,
            ], TypeObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[booleanProperty]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'arrayProperty' => ['foo'],
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'arrayProperty' => 1,
            ], TypeObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[arrayProperty]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $data = $normalizer->denormalize([
            'numberProperty' => 1.5,
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $data = $normalizer->denormalize([
            'numberProperty' => 1,
        ], TypeObject::class);
        $this->assertInstanceOf(TypeObject::class, $data);

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'numberProperty' => 'foo',
            ], TypeObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[numberProperty]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function normalizeValidation(): void
    {
        $normalizer = new FormatObjectNormalizer();

        $object = new FormatObject();
        $object->emailFormat = 'foo@google.com';
        $object->hostnameFormat = 'google.com';
        $object->ipv4Format = '1.2.3.4';
        $object->ipv6Format = '2001:db8:0:85a3:0:0:ac1f:8001';
        $object->uuidFormat = '8309e3b3-0c6c-4ab8-b450-e7564f6d07fd';

        $data = $normalizer->normalize($object, 'json');
        $this->assertIsArray($data);
        $this->assertArrayHasKey('emailFormat', $data);
        $this->assertArrayHasKey('hostnameFormat', $data);
        $this->assertArrayHasKey('ipv4Format', $data);
        $this->assertArrayHasKey('ipv6Format', $data);
        $this->assertArrayHasKey('uuidFormat', $data);

        $caughtException = null;
        try {
            $object->emailFormat = 'google.com';
            $normalizer->normalize($object, 'json');
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());
        $this->assertEquals('[emailFormat]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function nullableValidation(): void
    {
        $normalizer = new ShopNormalizer();

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'name' => '',
            ], Shop::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(2, $caughtException->getViolationList()->count());
        $this->assertEquals('[name]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'name' => null,
            ], Shop::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(2, $caughtException->getViolationList()->count());
        $this->assertEquals('[name]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function subModelValidation(): void
    {
        $serializer = new Serializer([new SimpleObjectNormalizer(), new ShopNormalizer(), new SimpleObjectSubPropertyNormalizer()]);

        /** @var SimpleObject|null $simpleObject */
        $simpleObject = $serializer->denormalize([
            'label' => 'Coucou',
            'subModel' => [
                'name' => 'Appartement',
            ],
            'subProperty' => [
                'stringProperty' => 'string',
                'integerProperty' => 10,
            ],
        ], SimpleObject::class);

        $this->assertInstanceOf(SimpleObject::class, $simpleObject);
        $this->assertEquals('Coucou', $simpleObject->label);
        $this->assertInstanceOf(Shop::class, $simpleObject->subModel);
        $this->assertEquals('Appartement', $simpleObject->subModel->name);
        $this->assertInstanceOf(SimpleObjectSubProperty::class, $simpleObject->subProperty);
        $this->assertEquals('string', $simpleObject->subProperty->stringProperty);
        $this->assertEquals(10, $simpleObject->subProperty->integerProperty);

        $caughtException = null;
        try {
            $serializer->denormalize([
                'label' => 'Coucou',
                'subModel' => [
                    'name' => null,
                ],
                'subProperty' => [
                    'stringProperty' => 'string',
                    'integerProperty' => 10,
                ],
            ], SimpleObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(2, $caughtException->getViolationList()->count());
        $this->assertEquals('[subModel][name]', $caughtException->getViolationList()->get(0)->getPropertyPath());
    }

    private function nestedSubModelValidation(): void
    {
        $serializer = new Serializer([new RootLevelNormalizer(), new RootSubLevel1Normalizer(), new RootSubLevel2Normalizer()]);

        /** @var RootLevel|null $rootLevelObject */
        $rootLevelObject = $serializer->denormalize([
            'subLevel-1' => [
                'subLevel-2' => [
                    'end' => 'finish',
                ],
            ],
        ], RootLevel::class);

        $this->assertInstanceOf(RootLevel::class, $rootLevelObject);
        $this->assertEquals('finish', $rootLevelObject->subLevel1->subLevel2->end);

        $caughtException = null;
        try {
            $serializer->denormalize([
                'subLevel-1' => [
                    'subLevel-2' => null,
                ],
            ], RootLevel::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        // Reported once: the constraint of the referenced model no longer repeats the null check of the property.
        $this->assertEquals(1, $caughtException->getViolationList()->count());

        $violation = $caughtException->getViolationList()[0];
        $this->assertEquals('[subLevel-1][subLevel-2]', $violation->getPropertyPath());
        $this->assertEquals('This value should not be null.', $violation->getMessage());

        $caughtException = null;
        try {
            $serializer->denormalize([
                'subLevel-1' => [
                    'subLevel-2' => [
                        'end' => 'Finish!',
                    ],
                ],
            ], RootLevel::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertEquals(1, $caughtException->getViolationList()->count());

        $violation = $caughtException->getViolationList()[0];
        $this->assertEquals('[subLevel-1][subLevel-2][end]', $violation->getPropertyPath());
        $this->assertEquals('This value is not valid.', $violation->getMessage());
    }

    private function verifyNullableStringPropertyWithMinLengthValidatesCorrectly(): void
    {
        $normalizer = new VerifyNullableStringPropertyWithMinLengthValidatesCorrectlyNormalizer();

        $caughtException = null;
        try {
            $normalizer->denormalize([
                'name' => '',
            ], VerifyNullableStringPropertyWithMinLengthValidatesCorrectly::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        self::assertInstanceOf(ValidationException::class, $caughtException);
        self::assertEquals(400, $caughtException->getCode());
        self::assertEquals(2, $caughtException->getViolationList()->count());
        self::assertEquals('[name]', $caughtException->getViolationList()->get(0)->getPropertyPath());

        $caughtException = null;
        $data = $normalizer->denormalize([
            'name' => null,
        ], VerifyNullableStringPropertyWithMinLengthValidatesCorrectly::class);

        self::assertInstanceOf(VerifyNullableStringPropertyWithMinLengthValidatesCorrectly::class, $data);
        self::assertNull($data->name);
    }

    private function arrayItemsValidation(): void
    {
        $normalizer = new ArrayItemsObjectNormalizer();

        // Valid uuid array
        $data = $normalizer->denormalize([
            'uuidArray' => ['8309e3b3-0c6c-4ab8-b450-e7564f6d07fd', 'a1b2c3d4-e5f6-7890-abcd-ef1234567890'],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // Invalid uuid in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'uuidArray' => ['8309e3b3-0c6c-4ab8-b450-e7564f6d07fd', 'not-a-uuid'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Valid enum string array
        $data = $normalizer->denormalize([
            'enumStringArray' => ['alpha', 'beta'],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // Invalid enum value in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'enumStringArray' => ['alpha', 'invalid'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Valid constrained string array
        $data = $normalizer->denormalize([
            'constrainedStringArray' => ['ab', 'abcde'],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // String too short in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'constrainedStringArray' => ['a'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // String too long in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'constrainedStringArray' => ['this-is-way-too-long-string'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Valid constrained integer array
        $data = $normalizer->denormalize([
            'constrainedIntegerArray' => [1, 50, 100],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // Integer below minimum in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'constrainedIntegerArray' => [0],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Integer above maximum in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'constrainedIntegerArray' => [101],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Valid email array
        $data = $normalizer->denormalize([
            'emailArray' => ['foo@bar.com', 'test@example.org'],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // Invalid email in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'emailArray' => ['not-an-email'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Valid pattern array
        $data = $normalizer->denormalize([
            'patternArray' => ['ABC', 'XYZ'],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);

        // Invalid pattern in array
        $caughtException = null;
        try {
            $normalizer->denormalize([
                'patternArray' => ['abc'],
            ], ArrayItemsObject::class);
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);
        $this->assertEquals(400, $caughtException->getCode());
        $this->assertGreaterThanOrEqual(1, $caughtException->getViolationList()->count());

        // Empty array is always valid
        $data = $normalizer->denormalize([
            'uuidArray' => [],
            'enumStringArray' => [],
            'constrainedStringArray' => [],
            'constrainedIntegerArray' => [],
            'emailArray' => [],
            'patternArray' => [],
        ], ArrayItemsObject::class);
        $this->assertInstanceOf(ArrayItemsObject::class, $data);
    }

    /**
     * A model that references itself used to build its constraint forever
     * (out of memory on the first denormalize).
     */
    private function selfReferenceValidation(): void
    {
        $serializer = $this->createSerializer();
        $memoryLimit = \ini_get('memory_limit');
        ini_set('memory_limit', (string) (memory_get_usage() + 64 * 1024 * 1024));

        try {
            $node = $serializer->denormalize(['name' => 'a', 'next' => ['name' => 'b', 'next' => ['name' => 'c']]], Node::class);
        } finally {
            ini_set('memory_limit', (string) $memoryLimit);
        }

        $this->assertInstanceOf(Node::class, $node);
        $this->assertSame('c', $node->next->next->name);

        // The violation keeps the path of every parent.
        $this->assertViolationPaths(['[next][next][name]'], static fn () => $serializer->denormalize(['name' => 'a', 'next' => ['name' => 'b', 'next' => ['name' => '']]], Node::class));

        // On output too: the nested normalizer no longer validates the child first, under its own root.
        $invalid = new Node();
        $invalid->name = 'a';
        $invalid->next = new Node();
        $invalid->next->name = '';
        $this->assertViolationPaths(['[next][name]'], static fn () => $serializer->normalize($invalid, 'json'));
    }

    private function referencedItemsValidation(): void
    {
        $serializer = $this->createSerializer();

        $catalog = $serializer->denormalize(['shops' => [['name' => 'Books']]], Catalog::class);
        $this->assertInstanceOf(Catalog::class, $catalog);

        $this->assertViolationPaths(['[shops][1][name]'], static fn () => $serializer->denormalize(['shops' => [['name' => 'Books'], ['name' => '']]], Catalog::class));
        $this->assertViolationPaths(['[shops][0]'], static fn () => $serializer->denormalize(['shops' => ['not an object']], Catalog::class));
    }

    private function numberValidation(): void
    {
        $serializer = $this->createSerializer();

        // An integer is a number, in arrays and multi-types too.
        $object = $serializer->denormalize(['numberArray' => [1, 2.5], 'numberOrString' => 3, 'halfStep' => 1.5], NumberObject::class);
        $this->assertInstanceOf(NumberObject::class, $object);

        $this->assertViolationPaths(['[numberArray][1]'], static fn () => $serializer->denormalize(['numberArray' => [1, 'two']], NumberObject::class));

        // multipleOf below 1.
        $this->assertViolationPaths(['[halfStep]'], static fn () => $serializer->denormalize(['halfStep' => 1.25], NumberObject::class));
    }

    private function booleanIsNotCastBeforeValidation(): void
    {
        $normalizer = new TypeObjectNormalizer();

        $this->assertViolationPaths(['[booleanProperty]'], static fn () => $normalizer->denormalize(['booleanProperty' => 5], TypeObject::class));
    }

    private function rootPayloadValidation(): void
    {
        $normalizer = new ShopNormalizer();

        $this->assertViolationPaths([''], static fn () => $normalizer->denormalize(null, Shop::class));
        $this->assertViolationPaths([''], static fn () => $normalizer->denormalize('shop', Shop::class));
        $this->assertViolationPaths([''], static fn () => $normalizer->denormalize(42, Shop::class));

        // validation can still be skipped
        $this->assertInstanceOf(Shop::class, $normalizer->denormalize(null, Shop::class, null, ['skip_validation' => true]));
    }

    private function readOnlyWriteOnlyValidation(): void
    {
        $serializer = $this->createSerializer();

        // A required writeOnly property is never received.
        $object = $serializer->denormalize(['id' => '1', 'name' => 'Jane'], ReadWriteObject::class);
        $this->assertInstanceOf(ReadWriteObject::class, $object);

        // A required readOnly property is never sent.
        $object = new ReadWriteObject();
        $object->name = 'Jane';
        $object->password = 'secret';
        $this->assertSame(['password' => 'secret', 'name' => 'Jane'], $serializer->normalize($object, 'json'));

        // The other required properties stay required.
        $this->assertViolationPaths(['[name]'], static fn () => $serializer->denormalize(['id' => '1'], ReadWriteObject::class));
    }

    private function patternValidation(): void
    {
        $serializer = $this->createSerializer();

        // "#" in the pattern, multibyte characters, and "" when the pattern accepts it.
        $object = $serializer->denormalize(['hashPattern' => '#a0b1c2', 'unicodePattern' => 'éé', 'emptyAllowedPattern' => ''], PatternObject::class);
        $this->assertInstanceOf(PatternObject::class, $object);

        $this->assertViolationPaths(['[hashPattern]'], static fn () => $serializer->denormalize(['hashPattern' => 'a0b1c2'], PatternObject::class));
        $this->assertViolationPaths(['[unicodePattern]'], static fn () => $serializer->denormalize(['unicodePattern' => 'ééé'], PatternObject::class));
        $this->assertViolationPaths(['[emptyAllowedPattern]'], static fn () => $serializer->denormalize(['emptyAllowedPattern' => 'b'], PatternObject::class));
    }

    private function formatEdgeCasesValidation(): void
    {
        $serializer = $this->createSerializer();

        $object = $serializer->denormalize([
            'hostnameFormat' => 'localhost',
            'uuidFormat' => '00000000-0000-0000-0000-000000000000',
        ], FormatObject::class);
        $this->assertInstanceOf(FormatObject::class, $object);

        $this->assertViolationPaths(['[uuidFormat]'], static fn () => $serializer->denormalize(['uuidFormat' => ''], FormatObject::class));

        // A string format or pattern says nothing about a value of another type.
        $object = $serializer->denormalize(['emailOrInteger' => 5, 'patternOrInteger' => 7], MixedFormatObject::class);
        $this->assertInstanceOf(MixedFormatObject::class, $object);

        $this->assertViolationPaths(['[emailOrInteger]', '[patternOrInteger]'], static fn () => $serializer->denormalize(['emailOrInteger' => 'nope', 'patternOrInteger' => '123'], MixedFormatObject::class));
    }

    private function constEnumValidation(): void
    {
        $serializer = $this->createSerializer();

        $object = $serializer->denormalize([
            'enumInteger' => 2,
            'constInteger' => 5,
            'constNumber' => 1.0,
            'constBoolean' => true,
            'constObject' => ['b' => 'c', 'a' => 1],
        ], ConstEnumObject::class);
        $this->assertInstanceOf(ConstEnumObject::class, $object);

        $this->assertViolationPaths(['[enumInteger]'], static fn () => $serializer->denormalize(['enumInteger' => 3], ConstEnumObject::class));
        $this->assertViolationPaths(['[constInteger]'], static fn () => $serializer->denormalize(['constInteger' => 6], ConstEnumObject::class));
        $this->assertViolationPaths(['[constNumber]'], static fn () => $serializer->denormalize(['constNumber' => 2], ConstEnumObject::class));
        $this->assertViolationPaths(['[constBoolean]'], static fn () => $serializer->denormalize(['constBoolean' => false], ConstEnumObject::class));
        $this->assertViolationPaths(['[constObject]'], static fn () => $serializer->denormalize(['constObject' => ['a' => 1]], ConstEnumObject::class));
    }

    private function patternPropertiesValidation(): void
    {
        $serializer = $this->createSerializer();

        // additionalProperties: false does not refuse the keys matching a pattern.
        $object = $serializer->denormalize(['name' => 'Jane', 'x-tag' => 'blue'], PatternPropertiesObject::class);
        $this->assertInstanceOf(PatternPropertiesObject::class, $object);

        $this->assertViolationPaths(['[x-tag]'], static fn () => $serializer->denormalize(['x-tag' => 5], PatternPropertiesObject::class));
        $this->assertViolationPaths(['[other]'], static fn () => $serializer->denormalize(['other' => 'value'], PatternPropertiesObject::class));
    }

    private function additionalPropertiesValidation(): void
    {
        $serializer = $this->createSerializer();

        $object = $serializer->denormalize(['a' => 1, 'b' => 2], MapObject::class);
        $this->assertInstanceOf(MapObject::class, $object);

        $this->assertViolationPaths(['[b]'], static fn () => $serializer->denormalize(['a' => 1, 'b' => 'two'], MapObject::class));
        $this->assertViolationPaths(['[c]'], static fn () => $serializer->denormalize(['c' => -1], MapObject::class));
    }

    private function nestedUnionBranchValidation(): void
    {
        $serializer = $this->createSerializer();

        $person = new UnionPerson();
        $person->name = 'x';
        $holder = new UnionHolder();
        $holder->contact = $person;
        $root = new UnionRoot();
        $root->holder = $holder;

        // The constraint of the holder does not cover a union, so the branch validates itself, under its own root.
        $this->assertViolationPaths(['[name]'], static fn () => $serializer->normalize($holder));
        $this->assertViolationPaths(['[name]'], static fn () => $serializer->denormalize(['contact' => ['name' => 'x']], UnionHolder::class));

        // It also does when the holder is a property of another model, whose constraint covers the holder.
        $this->assertViolationPaths(['[name]'], static fn () => $serializer->normalize($root));
        $this->assertViolationPaths(['[name]'], static fn () => $serializer->denormalize(['holder' => ['contact' => ['name' => 'x']]], UnionRoot::class));

        // The caller can still skip all validation.
        $this->assertSame(['holder' => ['contact' => ['name' => 'x']]], json_decode(json_encode($serializer->normalize($root, null, ['skip_validation' => true])), true));
        $this->assertInstanceOf(UnionRoot::class, $serializer->denormalize(['holder' => ['contact' => ['name' => 'x']]], UnionRoot::class, null, ['skip_validation' => true]));
    }

    private function createSerializer(): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new JaneObjectNormalizer()]);
    }

    /**
     * @param list<string> $expectedPaths the distinct paths of the violations, in order
     */
    private function assertViolationPaths(array $expectedPaths, callable $callable): void
    {
        $caughtException = null;
        try {
            $callable();
        } catch (ValidationException $exception) {
            $caughtException = $exception;
        }

        $this->assertInstanceOf(ValidationException::class, $caughtException);

        $paths = [];
        foreach ($caughtException->getViolationList() as $violation) {
            $paths[] = $violation->getPropertyPath();
        }

        $this->assertSame($expectedPaths, array_values(array_unique($paths)), (string) $caughtException->getViolationList());
    }
}
