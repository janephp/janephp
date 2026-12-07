<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue770\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SystemIPsecUpdateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('ipSecEnabled', $data) && \is_int($data['ipSecEnabled'])) {
            $data['ipSecEnabled'] = (bool) $data['ipSecEnabled'];
        }
        if (\array_key_exists('ikeRekeyDisabled', $data) && \is_int($data['ikeRekeyDisabled'])) {
            $data['ikeRekeyDisabled'] = (bool) $data['ikeRekeyDisabled'];
        }
        if (\array_key_exists('espRekeyDisabled', $data) && \is_int($data['espRekeyDisabled'])) {
            $data['espRekeyDisabled'] = (bool) $data['espRekeyDisabled'];
        }
        if (\array_key_exists('ocspEnabled', $data) && \is_int($data['ocspEnabled'])) {
            $data['ocspEnabled'] = (bool) $data['ocspEnabled'];
        }
        if (\array_key_exists('ipSecEnabled', $data)) {
            $object->ipSecEnabled = $data['ipSecEnabled'];
        }
        if (\array_key_exists('securityGateway', $data)) {
            $object->securityGateway = $data['securityGateway'];
        }
        if (\array_key_exists('subnetMask', $data)) {
            $object->subnetMask = $data['subnetMask'];
        }
        if (\array_key_exists('authType', $data)) {
            $object->authType = $data['authType'];
        }
        if (\array_key_exists('preSharedKey', $data)) {
            $object->preSharedKey = $data['preSharedKey'];
        }
        if (\array_key_exists('remoteId', $data)) {
            $object->remoteId = $data['remoteId'];
        }
        if (\array_key_exists('scgCertId', $data)) {
            $object->scgCertId = $data['scgCertId'];
        }
        if (\array_key_exists('ikeProposals', $data)) {
            $values = [];
            foreach ($data['ikeProposals'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecProposal::class, 'json', $context);
            }
            $object->ikeProposals = $values;
        }
        if (\array_key_exists('ikeRekeyDisabled', $data)) {
            $object->ikeRekeyDisabled = $data['ikeRekeyDisabled'];
        }
        if (\array_key_exists('ikeRekeyTime', $data)) {
            $object->ikeRekeyTime = $data['ikeRekeyTime'];
        }
        if (\array_key_exists('ikeRekeyTimeUnit', $data)) {
            $object->ikeRekeyTimeUnit = $data['ikeRekeyTimeUnit'];
        }
        if (\array_key_exists('espProposals', $data)) {
            $values_1 = [];
            foreach ($data['espProposals'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecProposal::class, 'json', $context);
            }
            $object->espProposals = $values_1;
        }
        if (\array_key_exists('espRekeyDisabled', $data)) {
            $object->espRekeyDisabled = $data['espRekeyDisabled'];
        }
        if (\array_key_exists('espRekeyTime', $data)) {
            $object->espRekeyTime = $data['espRekeyTime'];
        }
        if (\array_key_exists('espRekeyTimeUnit', $data)) {
            $object->espRekeyTimeUnit = $data['espRekeyTimeUnit'];
        }
        if (\array_key_exists('ocspEnabled', $data)) {
            $object->ocspEnabled = $data['ocspEnabled'];
        }
        if (\array_key_exists('ocspAction', $data)) {
            $object->ocspAction = $data['ocspAction'];
        }
        if (\array_key_exists('trustChainProfileId', $data)) {
            $object->trustChainProfileId = $data['trustChainProfileId'];
        }
        if (\array_key_exists('certSubject', $data)) {
            $object->certSubject = $data['certSubject'];
        }
        if (\array_key_exists('ocspServerUri', $data)) {
            $object->ocspServerUri = $data['ocspServerUri'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('ipSecEnabled', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate::class, 'ipSecEnabled');
        }
        $dataArray['ipSecEnabled'] = $data->ipSecEnabled;
        if (array_key_exists('securityGateway', get_object_vars($data)) && null !== ($data->securityGateway ?? null)) {
            $dataArray['securityGateway'] = $data->securityGateway;
        }
        if (array_key_exists('subnetMask', get_object_vars($data)) && null !== ($data->subnetMask ?? null)) {
            $dataArray['subnetMask'] = $data->subnetMask;
        }
        if (array_key_exists('authType', get_object_vars($data)) && null !== ($data->authType ?? null)) {
            $dataArray['authType'] = $data->authType;
        }
        if (array_key_exists('preSharedKey', get_object_vars($data)) && null !== ($data->preSharedKey ?? null)) {
            $dataArray['preSharedKey'] = $data->preSharedKey;
        }
        if (array_key_exists('remoteId', get_object_vars($data)) && null !== ($data->remoteId ?? null)) {
            $dataArray['remoteId'] = $data->remoteId;
        }
        if (array_key_exists('scgCertId', get_object_vars($data)) && null !== ($data->scgCertId ?? null)) {
            $dataArray['scgCertId'] = $data->scgCertId;
        }
        if (array_key_exists('ikeProposals', get_object_vars($data)) && null !== ($data->ikeProposals ?? null)) {
            $values = [];
            foreach ($data->ikeProposals as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['ikeProposals'] = $values;
        }
        if (array_key_exists('ikeRekeyDisabled', get_object_vars($data)) && null !== ($data->ikeRekeyDisabled ?? null)) {
            $dataArray['ikeRekeyDisabled'] = $data->ikeRekeyDisabled;
        }
        if (array_key_exists('ikeRekeyTime', get_object_vars($data)) && null !== ($data->ikeRekeyTime ?? null)) {
            $dataArray['ikeRekeyTime'] = $data->ikeRekeyTime;
        }
        if (array_key_exists('ikeRekeyTimeUnit', get_object_vars($data)) && null !== ($data->ikeRekeyTimeUnit ?? null)) {
            $dataArray['ikeRekeyTimeUnit'] = $data->ikeRekeyTimeUnit;
        }
        if (array_key_exists('espProposals', get_object_vars($data)) && null !== ($data->espProposals ?? null)) {
            $values_1 = [];
            foreach ($data->espProposals as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['espProposals'] = $values_1;
        }
        if (array_key_exists('espRekeyDisabled', get_object_vars($data)) && null !== ($data->espRekeyDisabled ?? null)) {
            $dataArray['espRekeyDisabled'] = $data->espRekeyDisabled;
        }
        if (array_key_exists('espRekeyTime', get_object_vars($data)) && null !== ($data->espRekeyTime ?? null)) {
            $dataArray['espRekeyTime'] = $data->espRekeyTime;
        }
        if (array_key_exists('espRekeyTimeUnit', get_object_vars($data)) && null !== ($data->espRekeyTimeUnit ?? null)) {
            $dataArray['espRekeyTimeUnit'] = $data->espRekeyTimeUnit;
        }
        if (array_key_exists('ocspEnabled', get_object_vars($data)) && null !== ($data->ocspEnabled ?? null)) {
            $dataArray['ocspEnabled'] = $data->ocspEnabled;
        }
        if (array_key_exists('ocspAction', get_object_vars($data)) && null !== ($data->ocspAction ?? null) && $data->ocspAction !== 'CERT_FIRST') {
            $dataArray['ocspAction'] = $data->ocspAction;
        }
        if (array_key_exists('trustChainProfileId', get_object_vars($data)) && null !== ($data->trustChainProfileId ?? null)) {
            $dataArray['trustChainProfileId'] = $data->trustChainProfileId;
        }
        if (array_key_exists('certSubject', get_object_vars($data)) && null !== ($data->certSubject ?? null)) {
            $dataArray['certSubject'] = $data->certSubject;
        }
        if (array_key_exists('ocspServerUri', get_object_vars($data)) && null !== ($data->ocspServerUri ?? null)) {
            $dataArray['ocspServerUri'] = $data->ocspServerUri;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIPsecUpdate::class => false];
    }
}