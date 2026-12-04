<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer;

use Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\EmptySpace::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\EmptySpaceNormalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Schema::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaNormalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\SchemaObjectProperty::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaObjectPropertyNormalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Error::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\ErrorNormalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestIdGetResponse200::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestIdGetResponse200Normalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item0::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item0Normalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item1::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item1Normalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item2Normalizer::class,
        
        \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponsedefault::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponsedefaultNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\EmptySpaceNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\EmptySpaceNormalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaNormalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaObjectPropertyNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\SchemaObjectPropertyNormalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\ErrorNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\ErrorNormalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestIdGetResponse200Normalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestIdGetResponse200Normalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item0Normalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item0Normalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item1Normalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item1Normalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item2Normalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponse200Item2Normalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponsedefaultNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\TestComplexListGetResponsedefaultNormalizer(),
            \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\ReferenceNormalizer(),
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