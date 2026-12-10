<?php

namespace Jane\Component\OpenApi3\Tests\Expected\FromUrl;

class Client extends \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Runtime\Client\Client
{
    /**
     * List all pets
     * @param array{
     *    "limit"?: int, //How many items to return at one time (max 100)
     * } $queryParameters
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\ListPetsDefaultException
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Pet[]|\Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Error
     */
    public function listPets(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Endpoint\ListPets($queryParameters));
    }
    /**
     * Create a pet
     * @param \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\CreatePetsDefaultException
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\BadResponseException
     *
     * @return null|\Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Error
     */
    public function createPets(\Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Pet $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Endpoint\CreatePets($requestBody));
    }
    /**
     * Info for a specific pet
     * @param string $petId The id of the pet to retrieve
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\ShowPetByIdDefaultException
     * @throws \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Pet|\Jane\Component\OpenApi3\Tests\Expected\FromUrl\Model\Error
     */
    public function showPetById(string $petId)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Endpoint\ShowPetById($petId));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('http://petstore.swagger.io/v1');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi3\Tests\Expected\FromUrl\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}