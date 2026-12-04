<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer;

use Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\ValidatorTrait;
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
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\BuyMuseumTickets::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\BuyMuseumTicketsNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\Ticket::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\TicketNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\MuseumTicketsConfirmation::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumTicketsConfirmationNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\MuseumDailyHours::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumDailyHoursNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventFieldsNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventNormalizer::class,
        
        \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\Error::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\ErrorNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\ReferenceNormalizer::class,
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
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\BuyMuseumTicketsNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\BuyMuseumTicketsNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\TicketNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\TicketNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumTicketsConfirmationNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumTicketsConfirmationNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumDailyHoursNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\MuseumDailyHoursNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventFieldsNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventFieldsNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\SpecialEventNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\ErrorNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\ErrorNormalizer(),
            \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\ReferenceNormalizer::class => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\ReferenceNormalizer(),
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