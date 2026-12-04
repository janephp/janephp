<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer;

use Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container::class => \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\ContainerIconAnyOfAnyOf0::class => \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerIconAnyOfAnyOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Image::class => \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ImageNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerIconAnyOfAnyOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ContainerIconAnyOfAnyOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ImageNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer\ImageNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\ReferenceNormalizer(),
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