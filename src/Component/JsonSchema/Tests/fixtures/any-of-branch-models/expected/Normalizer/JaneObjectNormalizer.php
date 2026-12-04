<?php

namespace Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer;

use Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestCredentialsAnyOf0::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf0Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestCredentialsAnyOf1::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf1Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestPaymentOneOf0::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf0Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestPaymentOneOf1::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf1Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestShape::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestShapeOneOf0::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf0Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestShapeOneOf1::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf1Normalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Certificate::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\CertificateNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf0Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf0Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf1Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestCredentialsAnyOf1Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf0Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf0Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf1Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestPaymentOneOf1Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf0Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf0Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf1Normalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\TestShapeOneOf1Normalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\CertificateNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer\CertificateNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\ReferenceNormalizer(),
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