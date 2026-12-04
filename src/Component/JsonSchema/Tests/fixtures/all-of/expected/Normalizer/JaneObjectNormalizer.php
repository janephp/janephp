<?php

namespace Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer;

use Jane\Component\JsonSchema\Tests\Expected\AllOf\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\AllOf\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Test::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\TestNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Otherchildtype::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\OtherchildtypeNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Childtype::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ChildtypeNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Parenttype::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ParenttypeNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Foo::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\FooNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Bar::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BarNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\Baz::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\BazBaz::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazBazNormalizer::class,
        
        \Jane\Component\JsonSchema\Tests\Expected\AllOf\Model\BazInlineProperty::class => \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazInlinePropertyNormalizer::class,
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
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\TestNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\TestNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\OtherchildtypeNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\OtherchildtypeNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ChildtypeNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ChildtypeNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ParenttypeNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\ParenttypeNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\FooNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\FooNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BarNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BarNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazBazNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazBazNormalizer(),
            \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazInlinePropertyNormalizer::class => new \Jane\Component\JsonSchema\Tests\Expected\AllOf\Normalizer\BazInlinePropertyNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}