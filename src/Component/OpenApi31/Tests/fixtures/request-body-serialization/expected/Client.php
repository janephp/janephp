<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\Client
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postCharset(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostCharset($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postUppercase(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostUppercase($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postXml(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostXml($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postForm(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostForm($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postMultipart(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostMultipart($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet[] $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postModelList(array $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostModelList($requestBody));
    }
    /**
     * @param array[] $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postScalarList(array $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostScalarList($requestBody));
    }
    /**
     * @param mixed $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postText($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostText($requestBody));
    }
    /**
     * @param mixed $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postAny($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostAny($requestBody));
    }
    /**
     * @param mixed $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postApplicationAny($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostApplicationAny($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postJsonRange(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostJsonRange($requestBody));
    }
    /**
     * @param null|string $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postNullable(?string $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostNullable($requestBody));
    }
    /**
     * @param \DateTimeInterface $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postDate(\DateTimeInterface $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostDate($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Cat|\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Dog|array $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postOneOf($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostOneOf($requestBody));
    }
    /**
     * @param string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postBinary($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostBinary($requestBody));
    }
    /**
     * @param string|resource|\Psr\Http\Message\StreamInterface $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postContentMediaType($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostContentMediaType($requestBody));
    }
    /**
     * @param string|int $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postUnion($requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostUnion($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody
     * @param string|null $contentType Content-Type of the request body application/json|application/x-www-form-urlencoded, null for the first one the body matches
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    public function postChoice(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\Pet $requestBody, ?string $contentType = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint\PostChoice($requestBody, $contentType));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}