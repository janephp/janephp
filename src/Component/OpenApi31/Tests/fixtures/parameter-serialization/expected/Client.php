<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\Client
{
    /**
     * @param array{
     *    "session": string,
     *    "ids"?: array,
     *    "prefs"?: array,
     *    "unset"?: string,
     * } $cookieParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getCookies(array $cookieParameters)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetCookies($cookieParameters));
    }
    /**
     * @param float $ratio
     * @param array{
     *    "amount"?: int|float,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getNumbers(float $ratio, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetNumbers($ratio, $queryParameters));
    }
    /**
     * @param array $filter
     * @param array{
     *    "q"?: array,
     * } $queryParameters
     * @param array{
     *    "X-Filter"?: array,
     * } $headerParameters
     * @param array{
     *    "pref"?: array,
     * } $cookieParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getContent(array $filter, array $queryParameters = [], array $headerParameters = [], array $cookieParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetContent($filter, $queryParameters, $headerParameters, $cookieParameters));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter $filter
     * @param array{
     *    "f"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     *    "fs"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter[],
     * } $queryParameters
     * @param array{
     *    "X-Filter-Model"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     *    "X-Problem"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     * } $headerParameters
     * @param array{
     *    "saved"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     * } $cookieParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getContentModels(\Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter $filter, array $queryParameters = [], array $headerParameters = [], array $cookieParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetContentModels($filter, $queryParameters, $headerParameters, $cookieParameters));
    }
    /**
     * @param array{
     *    "X-List"?: array,
     *    "X-Object"?: array,
     *    "X-Exploded"?: array,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getHeaders(array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetHeaders($headerParameters));
    }
    /**
     * @param array $color
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getMatrix(array $color)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetMatrix($color));
    }
    /**
     * @param array $color
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getMatrixList(array $color)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetMatrixList($color));
    }
    /**
     * @param array{
     *    "pipes"?: array,
     *    "spaces"?: array,
     *    "joined"?: array,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getDelimited(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetDelimited($queryParameters));
    }
    /**
     * @param array{
     *    "tags"?: array,
     *    "single"?: string,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getBrackets(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetBrackets($queryParameters));
    }
    /**
     * @param array{
     *    "reserved"?: string,
     *    "reservedList"?: array,
     *    "plain"?: string,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getReserved(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetReserved($queryParameters));
    }
    /**
     * @param array{
     *    "filter"?: array,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getMap(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetMap($queryParameters));
    }
    /**
     * @param array{
     *    "free"?: mixed,
     * } $queryParameters
     * @param array{
     *    "X-Free"?: mixed,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getSkipped(array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetSkipped($queryParameters, $headerParameters));
    }
    /**
     * @param array{
     *    "X-Kept"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getIgnoredHeaders(array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetIgnoredHeaders($headerParameters));
    }
    /**
     * @param string $id
     * @param array{
     *    "limit"?: string,
     *    "q"?: string,
     * } $queryParameters
     * @param array{
     *    "limit"?: int,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function getOverride(string $id, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint\GetOverride($id, $queryParameters, $headerParameters));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}