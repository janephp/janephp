<?php

use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use Jane\Component\OpenApiRuntime\Client\MultipartStreamBuilder;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;
use Symfony\Component\Serializer\SerializerAwareInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

abstract class BaseEndpoint implements Endpoint, SerializerAwareInterface
{
    protected array $formParameters = [];
    protected array $queryParameters = [];
    protected array $headerParameters = [];
    protected array $cookieParameters = [];
    protected mixed $body;
    /**
     * The request body media type the caller chose, without parameters and lowercased: null lets
     * the body decide (the first declared media type its value matches).
     */
    protected ?string $requestContentType = null;
    /**
     * Private, so that it cannot clash with the property of a path parameter of the endpoint.
     */
    private ?SerializerInterface $parameterSerializer = null;

    /**
     * The serializer the `content` parameters holding models (query, header, path or cookie)
     * are encoded with. The Client calls it before building the request: an endpoint used on
     * its own must get it before getQueryString(), getHeaders() or getUri() encode a model.
     * The endpoint keeps the last serializer it was given.
     */
    public function setSerializer(SerializerInterface $serializer): void
    {
        $this->parameterSerializer = $serializer;
    }

    abstract public function getMethod(): string;

    /**
     * File or binary content must be given as a resource (fopen(...)) or as the content string, never as a file path.
     */
    abstract public function getBody(SerializerInterface $serializer): array;

    abstract public function getUri(): string;

    abstract public function getAuthenticationScopes(): array;

    /**
     * Transform the response body into a value.
     *
     * @return mixed
     */
    abstract protected function transformResponseBody(ResponseInterface $response, SerializerInterface $serializer, ?string $contentType = null);

    protected function getExtraHeaders(): array
    {
        return [];
    }

    public function getQueryString(): string
    {
        $optionsResolved = $this->getQueryOptionsResolver()->resolve($this->queryParameters);

        $styles = $this->getQueryStyles();
        $allowReserved = $this->getQueryAllowReserved();
        $queryParameters = [];
        foreach ($optionsResolved as $key => $value) {
            if (\array_key_exists($key, $styles)) {
                if (null === $value) {
                    continue;
                }

                if (isset($styles[$key]['contentType'])) {
                    $queryParameters[] = sprintf('%s=%s', rawurlencode($styles[$key]['name'] ?? $key), rawurlencode($this->encodeContentValue($key, $value, $styles[$key]['contentType'])));

                    continue;
                }

                foreach ($this->encodeStyledValue($styles[$key]['name'] ?? $key, $value, $styles[$key], \in_array($key, $allowReserved, true)) as $encodedValue) {
                    $queryParameters[] = $encodedValue;
                }

                continue;
            }

            // Unset optional parameters resolve to null, which is sent as an
            // empty value ("?foo=") rather than being dropped: this keeps the
            // emitted query string stable regardless of whether an optional
            // parameter was provided. Parameters declaring an OpenAPI query
            // style skip this mapping (see the $styles branch above).
            $value = $value ?? '';
            $allowReservedKey = \in_array($key, $allowReserved, true);
            $queryParameters[] = $this->encodeValue($key, $value, $allowReservedKey);
        }

        return implode('&', $queryParameters);
    }

    public function getHeaders(array $baseHeaders = []): array
    {
        $headersResolver = $this->getHeadersOptionsResolver();
        $definedOptions = $headersResolver->getDefinedOptions();
        $headerParameters = [];
        foreach ($this->headerParameters as $name => $value) {
            foreach ($definedOptions as $definedOption) {
                if (strcasecmp((string) $name, $definedOption) === 0) {
                    $name = $definedOption;
                    break;
                }
            }
            $headerParameters[$name] = $value;
        }

        $resolvedHeaders = $headersResolver->resolve($headerParameters);
        $headerStyles = $this->getHeaderStyles();
        foreach ($resolvedHeaders as $name => $value) {
            if (null === $value || !\array_key_exists($name, $headerStyles)) {
                continue;
            }

            if (isset($headerStyles[$name]['contentType'])) {
                $resolvedHeaders[$name] = $this->encodeContentValue($name, $value, $headerStyles[$name]['contentType']);
            } elseif (\is_array($value)) {
                $resolvedHeaders[$name] = $this->encodeHeaderValue($value, $headerStyles[$name]['style'] ?? 'simple', $headerStyles[$name]['explode'] ?? false);
            }
        }

        $cookie = $this->getCookieHeader();
        if ('' !== $cookie) {
            $resolvedHeaders['Cookie'] = $cookie;
        }

        return array_merge($this->getExtraHeaders(), $baseHeaders, $resolvedHeaders);
    }

    /**
     * Builds the `Cookie` header from the cookie parameters: `name=value; name2=value2`.
     *
     * Values are percent-encoded. Arrays and objects are joined with `,` (`a,b` for a list,
     * `k1,v1,k2,v2` for an object): the exploded `form` style OpenAPI 3.0 and 3.1 default to
     * would repeat the cookie name, which a `Cookie` header cannot carry. Null values are not sent.
     */
    protected function getCookieHeader(): string
    {
        $cookies = $this->getCookiesOptionsResolver()->resolve($this->cookieParameters);
        $styles = $this->getCookieStyles();
        $pairs = [];
        foreach ($cookies as $name => $value) {
            if (null === $value) {
                continue;
            }

            if (isset($styles[$name]['contentType'])) {
                $value = rawurlencode($this->encodeContentValue($name, $value, $styles[$name]['contentType']));
            } elseif (\is_array($value)) {
                $value = implode(',', $this->encodeStyledPathParts($value, false));
            } else {
                $value = rawurlencode($this->stringifyScalar($value));
            }

            $pairs[] = sprintf('%s=%s', $name, $value);
        }

        return implode('; ', $pairs);
    }

    protected function getCookiesOptionsResolver(): OptionsResolver
    {
        return new OptionsResolver();
    }

    /**
     * Declares how cookie parameters are serialized, with the shape of getQueryStyles():
     * only `contentType` is read, the other cookies are joined as described in getCookieHeader().
     *
     * @return array<string, array{style?: string, explode?: bool, contentType?: string}>
     */
    protected function getCookieStyles(): array
    {
        return [];
    }

    protected function getQueryOptionsResolver(): OptionsResolver
    {
        return new OptionsResolver();
    }

    protected function getQueryAllowReserved(): array
    {
        return [];
    }

    /**
     * Declares the OpenAPI serialization style of query parameters.
     *
     * Keys are query parameter names, values follow the shape
     * ['style' => string, 'explode' => bool, 'name' => string] or, for a
     * parameter declaring a `content` instead of a schema,
     * ['contentType' => string, 'name' => string]: the value is encoded with
     * that media type (JSON for `application/json` and `+json` types) and sent
     * percent-encoded as `name=value`. `name` is the name sent on the wire when
     * it differs from the option key (`tags[]` for the option `tags`).
     *
     * @return array<string, array{style?: string, explode?: bool, name?: string, contentType?: string}>
     */
    protected function getQueryStyles(): array
    {
        return [];
    }

    /**
     * Declares the serialization style of array form parameters (OpenAPI 2 `collectionFormat`),
     * with the shape of getQueryStyles(). Parameters without a declaration keep the PHP bracket notation.
     *
     * @return array<string, array{style?: string, explode?: bool, name?: string}>
     */
    protected function getFormStyles(): array
    {
        return [];
    }

    /**
     * Declares the serialization of array and object header parameters: OpenAPI 3 `simple` style
     * or OpenAPI 2 `collectionFormat`. A list joins its values with the delimiter of the style
     * (`a,b`), an object its keys and values (`k1,v1,k2,v2`, or `k1=v1,k2=v2` when exploded).
     * A parameter declaring a `content` is declared as ['contentType' => string]: its value is
     * encoded with that media type (JSON for `application/json` and `+json` types).
     *
     * @return array<string, array{style?: string, explode?: bool, contentType?: string}>
     */
    protected function getHeaderStyles(): array
    {
        return [];
    }

    protected function getHeadersOptionsResolver(): OptionsResolver
    {
        return new OptionsResolver();
    }

    /**
     * Declares the OpenAPI serialization style of path parameters.
     *
     * Keys are path parameter names, values follow the shape
     * ['style' => string, 'explode' => bool], or ['contentType' => string]
     * for a parameter declaring a `content` (the value is encoded with that
     * media type, then percent-encoded). Parameters without a declaration are
     * serialized with the OpenAPI defaults (`simple`, not exploded).
     *
     * @return array<string, array{style?: string, explode?: bool, contentType?: string}>
     */
    protected function getPathStyles(): array
    {
        return [];
    }

    /**
     * Serializes a path parameter value following the OpenAPI style examples
     * (https://spec.openapis.org/oas/v3.1.0.html#style-examples).
     *
     * The returned string replaces the `{name}` placeholder in the generated
     * URI. Delimiters (`,`, `.`, `;`, `=`) stay literal, values are percent
     * encoded. Unlike the inline casts this never fails on array or object
     * values, whatever the schema of the parameter.
     *
     * Percent encoding leaves `.` as is: a value producing a `.` or `..` path
     * segment is rejected by Client before the request is sent.
     */
    protected function encodePathStyledValue(string $name, mixed $value): string
    {
        $styleConfig = $this->getPathStyles()[$name] ?? [];
        if (isset($styleConfig['contentType'])) {
            return rawurlencode($this->encodeContentValue($name, $value, $styleConfig['contentType']));
        }

        $style = $styleConfig['style'] ?? 'simple';
        $explode = $styleConfig['explode'] ?? false;

        return match ($style) {
            'simple' => $this->encodeSimplePathStyle($value, $explode),
            'label' => $this->encodeLabelPathStyle($value, $explode),
            'matrix' => $this->encodeMatrixPathStyle($name, $value, $explode),
            // OpenAPI 2 `collectionFormat` of a path parameter: ssv, tsv and pipes.
            'spaceDelimited', 'tabDelimited', 'pipeDelimited' => implode($this->styleSeparator($style, true), $this->encodeStyledPathParts($value, false)),
            default => throw new \InvalidArgumentException(sprintf('Unsupported path parameter style "%s" for parameter "%s".', $style, $name)),
        };
    }

    private function encodeSimplePathStyle(mixed $value, bool $explode): string
    {
        return implode(',', $this->encodeStyledPathParts($value, $explode));
    }

    private function encodeLabelPathStyle(mixed $value, bool $explode): string
    {
        $parts = $this->encodeStyledPathParts($value, $explode);

        if ([] === $parts) {
            return '';
        }

        return '.' . implode($explode ? '.' : ',', $parts);
    }

    private function encodeMatrixPathStyle(string $name, mixed $value, bool $explode): string
    {
        $parts = $this->encodeStyledPathParts($value, $explode);

        if ([] === $parts) {
            return '';
        }

        $encodedName = rawurlencode($name);

        if (!$explode) {
            return sprintf(';%s=%s', $encodedName, implode(',', $parts));
        }

        // An exploded object drops the parameter name: each property is a `;key=value` pair.
        if (\is_array($value) && !\array_is_list($value)) {
            return ';' . implode(';', $parts);
        }

        return implode('', array_map(fn (string $part): string => sprintf(';%s=%s', $encodedName, $part), $parts));
    }

    /**
     * Builds the percent-encoded parts of a styled path value.
     *
     * Objects are serialized as key/value pairs: exploded pairs use `=`,
     * non exploded ones interleave keys and values, separated by `,` (the
     * style specific join). Arrays and objects must be flat.
     *
     * @return string[]
     */
    private function encodeStyledPathParts(mixed $value, bool $explode): array
    {
        if (!\is_array($value)) {
            return [rawurlencode($this->stringifyScalar($value))];
        }

        $isList = \array_is_list($value);
        $parts = [];
        foreach ($value as $subKey => $subValue) {
            if (\is_array($subValue)) {
                throw new \InvalidArgumentException('Path values only support flat values with the simple, label and matrix styles, nested arrays or objects are not supported.');
            }

            if (null === $subValue) {
                continue;
            }

            if (!$isList) {
                // Objects are serialized as key/value pairs.
                $encodedKey = rawurlencode((string) $subKey);
                $encodedValue = rawurlencode($this->stringifyScalar($subValue));
                $parts[] = $explode ? sprintf('%s=%s', $encodedKey, $encodedValue) : sprintf('%s,%s', $encodedKey, $encodedValue);

                continue;
            }

            $parts[] = rawurlencode($this->stringifyScalar($subValue));
        }

        return $parts;
    }

    // ----------------------------------------------------------------------------------------------------
    // Used for OpenApi2 compatibility

    protected function getFormBody(): array
    {
        $formParameters = $this->getFormOptionsResolver()->resolve($this->formParameters);
        $styles = $this->getFormStyles();

        if ([] === $styles) {
            return [
                ['Content-Type' => ['application/x-www-form-urlencoded']],
                http_build_query($formParameters),
            ];
        }

        $pairs = [];
        foreach ($formParameters as $key => $value) {
            if (null === $value) {
                continue;
            }

            if (\array_key_exists($key, $styles)) {
                foreach ($this->encodeStyledValue($styles[$key]['name'] ?? $key, $value, $styles[$key], false) as $encodedValue) {
                    $pairs[] = $encodedValue;
                }

                continue;
            }

            $pair = http_build_query([$key => $value]);
            if ('' !== $pair) {
                $pairs[] = $pair;
            }
        }

        return [
            ['Content-Type' => ['application/x-www-form-urlencoded']],
            implode('&', $pairs),
        ];
    }

    /**
     * A multipart part is a string or a resource: an int or a float becomes its string, a bool
     * 'true' or 'false', and an array or an object its JSON. An array parameter with a declared
     * style (OpenAPI 2 `collectionFormat`) gives one part per item (`multi`) or its joined items.
     */
    protected function getMultipartBody(): array
    {
        $bodyBuilder = new MultipartStreamBuilder();
        $formParameters = $this->getFormOptionsResolver()->resolve($this->formParameters);
        $styles = $this->getFormStyles();

        foreach ($formParameters as $key => $value) {
            if (null === $value) {
                continue;
            }

            $name = $styles[$key]['name'] ?? (string) $key;

            if (\is_array($value) && \array_key_exists($key, $styles)) {
                $style = $styles[$key]['style'] ?? 'form';

                if ('form' === $style && ($styles[$key]['explode'] ?? false)) {
                    foreach ($value as $item) {
                        if (null !== $item) {
                            $bodyBuilder->addResource($name, $this->multipartValue($item));
                        }
                    }

                    continue;
                }

                $value = implode($this->styleSeparator($style, false), array_map($this->stringifyScalar(...), array_filter($value, static fn (mixed $item): bool => null !== $item)));
            }

            $bodyBuilder->addResource($name, $this->multipartValue($value));
        }

        return [
            ['Content-Type' => ['multipart/form-data; boundary="' . $bodyBuilder->getBoundary() . '"']],
            $bodyBuilder->build(),
        ];
    }

    protected function getFormOptionsResolver(): OptionsResolver
    {
        return new OptionsResolver();
    }

    /**
     * Deserialize a list-typed response body.
     *
     * Generated endpoints deserialize list responses through a class-string
     * with an array suffix (e.g. 'Acme\Item[]'): no static analyser maps
     * that string back to the documented array<array-key, Item> shape, and
     * the serializer interfaces promise returned values beyond `mixed` at
     * best. The deserialization is delegated here so the generated return
     * statement carries a statically verifiable array type; the helper
     * requires the serializer to yield an iterable or array for list types
     * (iterator_to_array throws a TypeError otherwise, failing loudly on a
     * misconfigured serializer instead of leaking an unexpected shape).
     */
    protected function deserializeListResponse(SerializerInterface $serializer, string $body, string $type, string $format = 'json'): array
    {
        return \iterator_to_array($this->deserializeResponse($serializer, $body, $type, $format));
    }

    /**
     * Deserialize a response body into a model.
     *
     * A JSON body that does not parse throws the same MalformedJsonException as a body the
     * generated code decodes itself, instead of the NotEncodableValueException of the serializer.
     */
    protected function deserializeResponse(SerializerInterface $serializer, string $body, string $type, string $format = 'json'): mixed
    {
        try {
            return $serializer->deserialize($body, $type, $format);
        } catch (NotEncodableValueException $exception) {
            if ('json' !== $format) {
                throw $exception;
            }

            throw new MalformedJsonException('Malformed JSON response body.', 0, $exception);
        }
    }

    /**
     * Normalize a form or multipart body.
     *
     * Generated form/multipart bodies normalize their payload through the
     * serializer, whose normalize() method lives on NormalizerInterface
     * (SerializerInterface does not promise it): delegating here lets the
     * runtime check the capability once and statically narrow the call.
     */
    protected function normalizeBody(SerializerInterface $serializer, mixed $body)
    {
        if (!$serializer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerInterface) {
            throw new \RuntimeException('The serializer used by this endpoint must support normalization.');
        }

        return $serializer->normalize($body, 'json');
    }

    /**
     * A null body (an optional body left out) is not sent.
     */
    protected function getSerializedBody(SerializerInterface $serializer, string $contentType = 'application/json'): array
    {
        if (null === $this->body) {
            return [[], null];
        }

        return [
            ['Content-Type' => [$contentType]],
            $serializer->serialize($this->body, 'json'),
        ];
    }

    protected function getSerializedObjectBody(SerializerInterface $serializer, string $contentType = 'application/json'): array
    {
        if (null === $this->body) {
            return [[], null];
        }

        return [
            ['Content-Type' => [$contentType]],
            JsonPayload::encode($serializer, $this->body),
        ];
    }

    /**
     * A body sent as is (text/plain, application/octet-stream...): a string or a resource.
     * A scalar is sent as its string, an array or an object as its JSON.
     *
     * A media type range (`*\/*`, `text/*`, `application/*`) is not a type a request can be
     * sent with: a concrete one is picked from the body, `text/plain` for a `text/*` range,
     * `application/json` for an array or an object, `application/octet-stream` otherwise.
     */
    protected function getRawBody(string $contentType, ?SerializerInterface $serializer = null): array
    {
        if (null === $this->body) {
            return [[], null];
        }

        $body = $this->body;
        if ($body instanceof \Psr\Http\Message\StreamInterface) {
            $body = $this->streamToResource($body);
        }

        $structured = \is_array($body) || \is_object($body);
        $scalar = \is_bool($body) || \is_int($body) || \is_float($body);
        if ($structured) {
            if (null !== $serializer) {
                $body = \is_object($body) ? JsonPayload::encode($serializer, $body) : $serializer->serialize($body, 'json');
            } else {
                $body = json_encode($body, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES);
            }
        } elseif ($scalar) {
            $body = $this->stringifyScalar($body);
        }

        $mediaType = strtolower(trim(explode(';', $contentType, 2)[0]));
        if (str_contains($mediaType, '*')) {
            $contentType = match (true) {
                str_starts_with($mediaType, 'text/'), $scalar && '*/*' === $mediaType => 'text/plain',
                $structured => 'application/json',
                default => 'application/octet-stream',
            };
        }

        return [
            ['Content-Type' => [$contentType]],
            $body,
        ];
    }

    /**
     * A body encoded with a serializer format other than JSON (`xml` for `application/xml`).
     * The serializer of the client must have an encoder for the format: the body is never sent
     * unencoded. A string or a resource is the encoded document, and is sent as is.
     */
    protected function getEncodedBody(SerializerInterface $serializer, string $format, string $contentType): array
    {
        if (null === $this->body) {
            return [[], null];
        }

        if (\is_string($this->body) || \is_resource($this->body)) {
            return $this->getRawBody($contentType);
        }

        if (!$serializer instanceof \Symfony\Component\Serializer\Encoder\EncoderInterface || !$serializer->supportsEncoding($format)) {
            throw new \LogicException(sprintf('The "%s" request body must be encoded as "%s", which the serializer of the client does not support: create the client with a serializer that has an encoder for it (for "xml", Symfony\'s XmlEncoder).', $contentType, $format));
        }

        return [
            ['Content-Type' => [$contentType]],
            $serializer->serialize($this->body, $format),
        ];
    }

    /**
     * A body sent as application/x-www-form-urlencoded.
     *
     * $encoding holds the OpenAPI `encoding` of its properties: a property declaring a `style`
     * (with `explode` and `allowReserved`) is sent with that style, as a query parameter is
     * (`tags=a&tags=b` for an exploded `form`), one declaring a JSON `contentType` as its JSON.
     * The other properties keep the PHP bracket notation (`tags[0]=a`).
     *
     * @param array<string, array{style?: string, explode?: bool, allowReserved?: bool, contentType?: string}> $encoding
     */
    protected function getFormEncodedBody(SerializerInterface $serializer, string $contentType = 'application/x-www-form-urlencoded', array $encoding = []): array
    {
        if (null === $this->body) {
            return [[], null];
        }

        $body = $this->normalizeBody($serializer, $this->body);
        if ($body instanceof \stdClass) {
            $body = get_object_vars($body);
        }

        if (!\is_array($body)) {
            return [['Content-Type' => [$contentType]], $this->stringifyScalar($body)];
        }

        if ([] === $encoding) {
            return [['Content-Type' => [$contentType]], http_build_query($body)];
        }

        $pairs = [];
        foreach ($body as $key => $value) {
            if (null === $value) {
                continue;
            }

            $key = (string) $key;
            $propertyEncoding = $encoding[$key] ?? [];

            if (isset($propertyEncoding['contentType'])) {
                $pairs[] = sprintf('%s=%s', rawurlencode($key), rawurlencode($this->encodeContentValue($key, $value, $propertyEncoding['contentType'])));

                continue;
            }

            if (isset($propertyEncoding['style'])) {
                foreach ($this->encodeStyledValue($key, $this->objectsToArrays($value), $propertyEncoding, $propertyEncoding['allowReserved'] ?? false) as $encodedValue) {
                    $pairs[] = $encodedValue;
                }

                continue;
            }

            $pair = http_build_query([$key => $value]);
            if ('' !== $pair) {
                $pairs[] = $pair;
            }
        }

        return [['Content-Type' => [$contentType]], implode('&', $pairs)];
    }

    /**
     * A body sent as multipart/form-data, one part per property:
     *
     * - a list of strings, numbers, booleans or files gives one part per item, under the name of the property;
     * - an object, a map or a list of objects gives one JSON part (`Content-Type: application/json`);
     * - an int or a float gives its string, a bool 'true' or 'false', a stream or a string is the part content.
     *
     * $partOptions holds the options of MultipartStreamBuilder::addResource() for each property:
     * the headers of its `encoding` and a default filename for a binary property. The default
     * filename is dropped for a resource backed by a real file, whose name is used instead.
     *
     * @param array<string, array{filename?: string, headers?: array<string, string>}> $partOptions
     */
    protected function getMultipartEncodedBody(SerializerInterface $serializer, array $partOptions = []): array
    {
        $bodyBuilder = new MultipartStreamBuilder();
        $formParameters = $this->normalizeBody($serializer, $this->body);
        if ($formParameters instanceof \stdClass) {
            $formParameters = get_object_vars($formParameters);
        }

        foreach (\is_array($formParameters) ? $formParameters : [] as $key => $value) {
            if (null === $value) {
                continue;
            }

            $key = (string) $key;
            $options = $partOptions[$key] ?? [];

            if (\is_array($value) && $this->isListOfPartValues($value)) {
                foreach ($value as $item) {
                    if (null !== $item) {
                        $this->addMultipartPart($bodyBuilder, $key, $item, $options);
                    }
                }

                continue;
            }

            if ((\is_array($value) || $value instanceof \stdClass) && !$this->hasPartHeader($options, 'content-type')) {
                $options['headers']['Content-Type'] = 'application/json';
            }

            $this->addMultipartPart($bodyBuilder, $key, $value, $options);
        }

        return [
            ['Content-Type' => ['multipart/form-data; boundary="' . $bodyBuilder->getBoundary() . '"']],
            $bodyBuilder->build(),
        ];
    }

    /**
     * Checks the request body media type a caller chose against the ones the operation declares.
     *
     * @param list<string> $declaredContentTypes the declared media types, without parameters and lowercased
     */
    protected function chooseRequestContentType(?string $contentType, array $declaredContentTypes): ?string
    {
        if (null === $contentType) {
            return null;
        }

        $mediaType = strtolower(trim(explode(';', $contentType, 2)[0]));
        if (!\in_array($mediaType, $declaredContentTypes, true)) {
            throw new \InvalidArgumentException(sprintf('The request body content type "%s" is not declared by this operation, expected one of "%s".', $contentType, implode('", "', $declaredContentTypes)));
        }

        return $mediaType;
    }

    /**
     * A normalized value with its objects (\stdClass) as arrays, for the style encoders.
     */
    private function objectsToArrays(mixed $value): mixed
    {
        if ($value instanceof \stdClass) {
            $value = get_object_vars($value);
        }

        return \is_array($value) ? array_map($this->objectsToArrays(...), $value) : $value;
    }

    /**
     * @param array{filename?: string, headers?: array<string, string>} $options
     */
    private function addMultipartPart(MultipartStreamBuilder $bodyBuilder, string $name, mixed $value, array $options): void
    {
        if ($value instanceof \Psr\Http\Message\StreamInterface) {
            $value = $this->streamToResource($value);
        }

        // A resource backed by a real file keeps its own name (and the Content-Type guessed from it).
        if (isset($options['filename']) && \is_resource($value)) {
            if (is_file(stream_get_meta_data($value)['uri'])) {
                unset($options['filename']);
            }
        }

        $bodyBuilder->addResource($name, $this->multipartValue($value), $options);
    }

    /**
     * A list whose items are each a part of their own: strings, numbers, booleans, files and streams, no array nor object.
     */
    private function isListOfPartValues(array $value): bool
    {
        if (!\array_is_list($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (\is_array($item) || \is_object($item) && !$item instanceof \Psr\Http\Message\StreamInterface) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array{filename?: string, headers?: array<string, string>} $options
     */
    private function hasPartHeader(array $options, string $header): bool
    {
        foreach (array_keys($options['headers'] ?? []) as $name) {
            if (strtolower($name) === $header) {
                return true;
            }
        }

        return false;
    }

    /**
     * A PSR-7 stream given for a binary value: its PHP resource when it wraps one, which is
     * detached from the stream, and its contents otherwise.
     *
     * @return resource|string
     */
    private function streamToResource(\Psr\Http\Message\StreamInterface $stream): mixed
    {
        if (null !== $stream->getMetadata('stream_type')) {
            if ($stream->isSeekable()) {
                $stream->rewind();
            }

            $resource = $stream->detach();
            if (\is_resource($resource)) {
                return $resource;
            }
        }

        return (string) $stream;
    }

    private function multipartValue(mixed $value): mixed
    {
        return match (true) {
            \is_bool($value) => $value ? 'true' : 'false',
            \is_int($value), \is_float($value) => (string) $value,
            \is_array($value), $value instanceof \stdClass => json_encode($value, \JSON_THROW_ON_ERROR),
            default => $value,
        };
    }

    /**
     * The delimiter of a style that joins the items of an array: percent-encoded in a URL
     * (`$encoded`), literal in a header or a multipart part.
     */
    private function styleSeparator(string $style, bool $encoded): string
    {
        return match ($style) {
            'spaceDelimited' => $encoded ? '%20' : ' ',
            'tabDelimited' => $encoded ? '%09' : "\t",
            'pipeDelimited' => '|',
            default => ',',
        };
    }

    private function encodeValue(string $key, mixed $value, bool $allowReserved): string
    {
        return match (true) {
            is_int($value) => $this->encodeIntValue($key, $value, $allowReserved),
            is_bool($value) => $this->encodeIntValue($key, (int) $value, $allowReserved),
            is_string($value) => $this->encodeStringValue($key, $value, $allowReserved),
            is_float($value) => $this->encodeStringValue($key, (string) $value, $allowReserved),
            is_array($value) => $this->encodeArrayValue($key, $value, $allowReserved),
            default => throw new \InvalidArgumentException(sprintf('Query value for key %s must be either int|string|float|array|bool, %s given', $key, gettype($value))),
        };
    }

    private function encodeIntValue(string $queryParamName, int $value, bool $allowReserved): string
    {
        $queryParamName = rawurlencode($queryParamName);

        return sprintf('%s=%s', $queryParamName, $allowReserved ? $this->encodeReserved((string) $value) : rawurlencode((string) $value));
    }

    private function encodeStringValue(string $queryParamName, string $value, bool $allowReserved): string
    {
        $queryParamName = rawurlencode($queryParamName);

        return sprintf('%s=%s', $queryParamName, $allowReserved ? $this->encodeReserved($value) : rawurlencode($value));
    }

    private function encodeArrayValue(string $queryParamName, array $value, bool $allowReserved): string
    {
        $params = [];

        foreach ($value as $subKey => $subValue) {
            $arrayKey = $queryParamName . '[' . $subKey . ']';
            $params[] = $this->encodeValue($arrayKey, $subValue, $allowReserved);
        }

        return implode('&', $params);
    }

    /**
     * @param array{style?: string, explode?: bool, name?: string, allowReserved?: bool} $styleConfig
     *
     * @return string[]
     */
    private function encodeStyledValue(string $name, mixed $value, array $styleConfig, bool $allowReserved): array
    {
        $style = $styleConfig['style'] ?? 'form';
        $explode = $styleConfig['explode'] ?? false;

        return match ($style) {
            'form' => $this->encodeFormStyle($name, $value, $explode, $allowReserved),
            'spaceDelimited', 'pipeDelimited', 'tabDelimited' => $this->encodeDelimitedStyle($name, $value, $style, $explode, $allowReserved),
            'deepObject' => $this->encodeDeepObjectStyle($name, $value, $allowReserved),
            default => throw new \InvalidArgumentException(sprintf('Unsupported query parameter style "%s" for parameter "%s".', $style, $name)),
        };
    }

    /**
     * @return string[]
     */
    private function encodeFormStyle(string $name, mixed $value, bool $explode, bool $allowReserved): array
    {
        if (!\is_array($value)) {
            return [$this->encodeValue($name, $value, $allowReserved)];
        }

        if ([] === $value) {
            return [];
        }

        if (!$explode) {
            return [$this->implodeStyledValues($name, $value, 'form', $allowReserved)];
        }

        $pairs = [];
        if (\array_is_list($value)) {
            // Exploded arrays repeat the parameter name for each item.
            foreach ($value as $index => $item) {
                if (\is_array($item)) {
                    // Nested levels use bracket notation.
                    $pairs = array_merge($pairs, $this->flattenBracketPairs($name . '[' . $index . ']', $item, $allowReserved));

                    continue;
                }

                if (null === $item) {
                    continue;
                }

                $pairs[] = $this->encodeValue($name, $item, $allowReserved);
            }

            return $pairs;
        }

        // Exploded objects drop the parent key: each property becomes a top level pair.
        foreach ($value as $subKey => $subValue) {
            if (\is_array($subValue)) {
                $pairs = array_merge($pairs, $this->flattenBracketPairs((string) $subKey, $subValue, $allowReserved));

                continue;
            }

            if (null === $subValue) {
                continue;
            }

            $pairs[] = $this->encodeValue((string) $subKey, $subValue, $allowReserved);
        }

        return $pairs;
    }

    /**
     * @return string[]
     */
    private function encodeDelimitedStyle(string $name, mixed $value, string $style, bool $explode, bool $allowReserved): array
    {
        if (!\is_array($value)) {
            return [$this->encodeValue($name, $value, $allowReserved)];
        }

        if ([] === $value) {
            return [];
        }

        // Exploded, a delimited style is serialized like an exploded form (`name=a&name=b`).
        if ($explode) {
            return $this->encodeFormStyle($name, $value, true, $allowReserved);
        }

        return [$this->implodeStyledValues($name, $value, $style, $allowReserved)];
    }

    /**
     * @return string[]
     */
    private function encodeDeepObjectStyle(string $name, mixed $value, bool $allowReserved): array
    {
        if (!\is_array($value)) {
            return [$this->encodeValue($name, $value, $allowReserved)];
        }

        if ([] === $value) {
            return [];
        }

        // deepObject uses bracket notation at every level, including the first one.
        return $this->flattenBracketPairs($name, $value, $allowReserved);
    }

    /**
     * Flattens nested values using PHP bracket notation with explicit indices
     * (e.g. `filter[from]=a` or `tags[0]=b`).
     *
     * @return string[]
     */
    private function flattenBracketPairs(string $prefix, mixed $value, bool $allowReserved): array
    {
        if (!\is_array($value)) {
            if (null === $value) {
                return [];
            }

            return [$this->encodeValue($prefix, $value, $allowReserved)];
        }

        $pairs = [];
        foreach ($value as $subKey => $subValue) {
            $pairs = array_merge($pairs, $this->flattenBracketPairs(
                $prefix . '[' . $subKey . ']',
                $subValue,
                $allowReserved
            ));
        }

        return $pairs;
    }

    private function implodeStyledValues(string $name, array $value, string $style, bool $allowReserved): string
    {
        // Delimiters stay literal (except spaces), values are percent encoded: this matches the OpenAPI examples.
        $separator = $this->styleSeparator($style, true);

        $isList = \array_is_list($value);
        $parts = [];
        foreach ($value as $subKey => $subValue) {
            if (\is_array($subValue)) {
                throw new \InvalidArgumentException(sprintf('Query parameter "%s" only supports flat values with style "%s", nested arrays or objects are not supported.', $name, $style));
            }

            if (null === $subValue) {
                continue;
            }

            if (!$isList) {
                // Non exploded objects interleave keys and values.
                $parts[] = rawurlencode((string) $subKey);
            }

            $parts[] = $allowReserved ? $this->encodeReserved($this->stringifyScalar($subValue)) : rawurlencode($this->stringifyScalar($subValue));
        }

        return sprintf('%s=%s', rawurlencode($name), implode($separator, $parts));
    }

    /**
     * Percent-encodes a value of a parameter with `allowReserved` (RFC 6570 reserved expansion): the
     * RFC 3986 reserved characters `:/?@!$'()*,;=` and the percent-encoded triples stay as they are.
     * `[`, `]` and `#`, not allowed in a query string, `&` and `+`, which have a meaning there, `%`
     * outside of a triple, spaces and non-ASCII characters are still encoded.
     */
    private function encodeReserved(string $value): string
    {
        $parts = preg_split('/(%[0-9A-Fa-f]{2})/', $value, -1, \PREG_SPLIT_DELIM_CAPTURE) ?: [$value];
        $encoded = '';
        foreach ($parts as $index => $part) {
            // odd indexes hold the percent-encoded triples
            $encoded .= 1 === $index % 2 ? $part : strtr(rawurlencode($part), [
                '%3A' => ':', '%2F' => '/', '%3F' => '?', '%40' => '@', '%21' => '!', '%24' => '$',
                '%27' => "'", '%28' => '(', '%29' => ')', '%2A' => '*', '%2C' => ',', '%3B' => ';', '%3D' => '=',
            ]);
        }

        return $encoded;
    }

    /**
     * Encodes the value of a parameter declaring a `content` with its media type: JSON for
     * `application/json` and `+json` types, the value as a string for any other type.
     *
     * A model, alone or in a list, is serialized with the serializer given to setSerializer(),
     * an empty one as `{}`; the other values are JSON-encoded as they are. A model cannot be
     * sent with another media type.
     */
    private function encodeContentValue(string $name, mixed $value, string $contentType): string
    {
        $mediaType = strtolower(trim(explode(';', $contentType, 2)[0]));

        if ('application/json' === $mediaType || str_ends_with($mediaType, '+json')) {
            return $this->encodeJsonContentValue($name, $value);
        }

        return $this->stringifyScalar($value);
    }

    private function encodeJsonContentValue(string $name, mixed $value): string
    {
        if ($this->isModel($value)) {
            if (null === $this->parameterSerializer) {
                throw new \LogicException(sprintf('The "%s" parameter holds a model: execute the endpoint through the Client, or call setSerializer() first.', $name));
            }

            // An object the serializer does not know, but which encodes itself, keeps its own JSON.
            if ($value instanceof \JsonSerializable && $this->parameterSerializer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerInterface && !$this->parameterSerializer->supportsNormalization($value, 'json')) {
                return json_encode($value, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES);
            }

            return JsonPayload::encode($this->parameterSerializer, $value);
        }

        if (!\is_array($value) || !$this->holdsModel($value)) {
            return json_encode($value, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES);
        }

        // Each item is encoded on its own, so that an empty model in a list is still `{}`.
        $isList = \array_is_list($value);
        $items = [];
        foreach ($value as $key => $item) {
            $encodedItem = $this->encodeJsonContentValue($name, $item);
            $items[] = $isList ? $encodedItem : json_encode((string) $key, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES) . ':' . $encodedItem;
        }

        return $isList ? '[' . implode(',', $items) . ']' : '{' . implode(',', $items) . '}';
    }

    /**
     * An object to encode with the serializer: a generated model, whose JSON names, dates and
     * nested models only its normalizer knows (\stdClass is not one).
     */
    private function isModel(mixed $value): bool
    {
        return \is_object($value) && !$value instanceof \stdClass;
    }

    private function holdsModel(array $value): bool
    {
        foreach ($value as $item) {
            if ($this->isModel($item) || \is_array($item) && $this->holdsModel($item)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Joins an array header value: a list with the delimiter of the style (`a,b`), an object
     * with its keys and values (`k1,v1,k2,v2`, or `k1=v1,k2=v2` when exploded). Null values are skipped.
     */
    private function encodeHeaderValue(array $value, string $style, bool $explode): string
    {
        $isList = \array_is_list($value);
        $parts = [];
        foreach ($value as $key => $item) {
            if (null === $item) {
                continue;
            }

            if ($isList) {
                $parts[] = $this->stringifyScalar($item);
            } elseif ($explode) {
                $parts[] = sprintf('%s=%s', $key, $this->stringifyScalar($item));
            } else {
                $parts[] = (string) $key;
                $parts[] = $this->stringifyScalar($item);
            }
        }

        return implode($isList ? $this->styleSeparator($style, false) : ',', $parts);
    }

    private function stringifyScalar(mixed $value): string
    {
        return match (true) {
            \is_bool($value) => (string) (int) $value,
            \is_int($value), \is_float($value), \is_string($value) => (string) $value,
            default => throw new \InvalidArgumentException(sprintf('Value must be either int|string|float|bool, %s given', gettype($value))),
        };
    }
}
