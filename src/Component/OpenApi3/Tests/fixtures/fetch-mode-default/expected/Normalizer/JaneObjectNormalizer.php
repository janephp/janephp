<?php

namespace Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer;

use Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsGetResponse200::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsGetResponse200Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPostBody::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPostBodyNormalizer::class,
        
        \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse200::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse200Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse404::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse404Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\OwnersGetResponse200Item::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\OwnersGetResponse200ItemNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsGetResponse200Normalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsGetResponse200Normalizer(),
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPostBodyNormalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPostBodyNormalizer(),
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse200Normalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse200Normalizer(),
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse404Normalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\PetsPetIdGetResponse404Normalizer(),
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\OwnersGetResponse200ItemNormalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Normalizer\OwnersGetResponse200ItemNormalizer(),
            \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Normalizer\ReferenceNormalizer(),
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