<?php

namespace Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer;

use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\TestPrefixTupleItem1::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestPrefixTupleItem1Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Base::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\BaseNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\TypelessMember::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TypelessMemberNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\InheritedRequired::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\InheritedRequiredNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Cat::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\CatNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Dog::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\DogNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Conditional::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\ConditionalNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Unevaluated::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\UnevaluatedNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestPrefixTupleItem1Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TestPrefixTupleItem1Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\BaseNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\BaseNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TypelessMemberNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\TypelessMemberNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\InheritedRequiredNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\InheritedRequiredNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\CatNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\CatNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\DogNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\DogNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\ConditionalNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\ConditionalNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\UnevaluatedNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer\UnevaluatedNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}