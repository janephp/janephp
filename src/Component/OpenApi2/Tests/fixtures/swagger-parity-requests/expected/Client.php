<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\Client
{
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postVendor(\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostVendor($pet));
    }
    /**
     * @param string $text
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postText(string $text)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostText($text));
    }
    /**
     * @param string|resource $data
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postOctet($data)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostOctet($data));
    }
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postFormBody(\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostFormBody($pet));
    }
    /**
     * @param int $count
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postInteger(int $count)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostInteger($count));
    }
    /**
     * @param \stdClass $counts
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postMap(\stdClass $counts)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostMap($counts));
    }
    /**
     * @param mixed $anything
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postAny(mixed $anything)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostAny($anything));
    }
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet|null $pet
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postOptional(?\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostOptional($pet));
    }
    /**
     * @param array{
     *    "name": string,
     *    "age"?: int,
     *    "active"?: bool,
     *    "tags"?: array,
     *    "colors"?: array,
     *    "sizes"?: array,
     * } $formParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postMultipart(array $formParameters)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostMultipart($formParameters));
    }
    /**
     * @param array{
     *    "csv"?: array,
     *    "multi"?: array,
     *    "legacy"?: array,
     * } $formParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function postForm(array $formParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\PostForm($formParameters));
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function getAcceptGlobal()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\GetAcceptGlobal());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function getAcceptOverride()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\GetAcceptOverride());
    }
    /**
     * @param array $ids
     * @param array{
     *    "csv"?: array,
     *    "ssv"?: array,
     *    "tsv"?: array,
     *    "pipes"?: array,
     *    "multi"?: array,
     *    "tags[]"?: array,
     *    "legacy"?: array,
     * } $queryParameters
     * @param array{
     *    "X-Ids"?: array,
     *    "X-Names"?: array,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
     *
     * @return null
     */
    public function getCollections(array $ids, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint\GetCollections($ids, $queryParameters, $headerParameters));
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.example.com');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}