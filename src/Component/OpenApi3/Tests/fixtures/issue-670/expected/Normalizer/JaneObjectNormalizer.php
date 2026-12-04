<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer;

use Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint1GetResponse::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1GetResponseNormalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint1PostBody::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1PostBodyNormalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint2GetResponse200::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2GetResponse200Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint2PostBody::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2PostBodyNormalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3GetResponse200::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3GetResponse200Field3::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Field3Normalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3PostBody::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyNormalizer::class,
        
        \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3PostBodyPostField3::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyPostField3Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1GetResponseNormalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1GetResponseNormalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1PostBodyNormalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint1PostBodyNormalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2GetResponse200Normalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2GetResponse200Normalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2PostBodyNormalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint2PostBodyNormalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Normalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Normalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Field3Normalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3GetResponse200Field3Normalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyNormalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyNormalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyPostField3Normalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\Endpoint3PostBodyPostField3Normalizer(),
            \Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Normalizer\ReferenceNormalizer(),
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