<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse200::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse200Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf0::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf1::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf1Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf0::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf1::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf1Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf1::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf1Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse200OneOf0::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse200OneOf1::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf1Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf0::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf0Normalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf1::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf1Normalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse200Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse200Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf1Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\TokenPostResponse400AnyOf1Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf1Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantPostResponse200AnyOf1Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf1Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\GrantsGetResponse200ItemAnyOf1Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf1Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse200OneOf1Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf0Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf0Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf1Normalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\SessionPostResponse400OneOf1Normalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\ReferenceNormalizer(),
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