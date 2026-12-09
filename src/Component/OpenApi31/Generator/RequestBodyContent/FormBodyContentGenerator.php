<?php

namespace Jane\Component\OpenApi31\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\JsonSchema\Model\Encoding;
use Jane\Component\OpenApi31\JsonSchema\Model\Header;
use Jane\Component\OpenApi31\JsonSchema\Model\MediaType;
use Jane\Component\OpenApi31\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Generator\ContentType;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\AbstractBodyContentGenerator;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\FormBodyStatementsTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class FormBodyContentGenerator extends AbstractBodyContentGenerator
{
    use FormBodyStatementsTrait;

    public function __construct(DenormalizerInterface $denormalizer, string $dateFormat = \DateTimeInterface::RFC3339, string $fullDateFormat = 'Y-m-d')
    {
        parent::__construct($denormalizer, Schema::class, $dateFormat, $fullDateFormat);
    }

    public function getSerializeStatements($content, string $contentType, string $reference, Context $context): array
    {
        if (ContentType::isMultipart($contentType)) {
            return $this->formSerializeStatements($contentType, $this->guessPartOptions($content), []);
        }

        return $this->formSerializeStatements($contentType, [], $this->guessFormEncoding($content));
    }

    /**
     * Compute per-part options for MultipartStreamBuilder::addResource(): a
     * filename for binary (file upload) properties and lists of them, and the
     * part headers the encoding object declares: its Content-Type, and the
     * `encoding.headers` with a `const` or `default` value.
     *
     * @return array<string, array{filename?: string, headers?: array<string, string>}>
     */
    private function guessPartOptions(MediaType $content): array
    {
        $schema = ($content->schema ?? null);

        if ($schema instanceof Reference) {
            [, $schema] = $this->guessClass->resolve($schema, Schema::class);
        }

        $partOptions = [];

        if ($schema instanceof Schema && null !== ($schema->properties ?? null)) {
            foreach (($schema->properties ?? null ?? []) as $property => $propertySchema) {
                $propertySchema = $this->resolveSchema($propertySchema);

                if ($propertySchema instanceof Schema && (\is_array($propertySchema->type ?? null) ? \in_array('array', $propertySchema->type, true) : 'array' === ($propertySchema->type ?? null))) {
                    $propertySchema = $this->resolveSchema($propertySchema->items ?? null);
                }

                if ($this->isBinaryStringSchema($propertySchema)) {
                    $partOptions[$property]['filename'] = $property;
                }
            }
        }

        foreach (($content->encoding ?? null) ?? [] as $property => $encoding) {
            if (!$encoding instanceof Encoding) {
                continue;
            }

            $headers = [];
            foreach (($encoding->headers ?? null) ?? [] as $name => $header) {
                if ($header instanceof Reference) {
                    [, $header] = $this->guessClass->resolve($header, Header::class);
                }

                // the 3.1 Encoding model keeps its headers as the decoded JSON
                if (\is_array($header) || $header instanceof \stdClass) {
                    $header = (array) $header;
                    $headerSchema = $header['schema'] ?? null;
                } elseif ($header instanceof Header) {
                    $headerSchema = $this->resolveSchema($header->schema ?? null);
                } else {
                    continue;
                }

                // the Content-Type of a part is the one of its encoding
                if ('content-type' === strtolower((string) $name)) {
                    continue;
                }

                $value = $this->headerSchemaValue($headerSchema);
                if (null !== $value) {
                    $headers[(string) $name] = $value;
                }
            }

            $encodingContentType = $this->encodingContentType($encoding->contentType ?? null);
            if (null !== $encodingContentType) {
                $headers['Content-Type'] = $encodingContentType;
            }

            if ([] !== $headers) {
                $partOptions[$property]['headers'] = $headers;
            }
        }

        return $partOptions;
    }

    /**
     * The `encoding` of the properties of an application/x-www-form-urlencoded body, for
     * BaseEndpoint::getFormEncodedBody(): the declared serialization style, and a JSON
     * `contentType`. The model sets `style` to `form` when the document leaves it out: a `form` property without
     * `explode` or `allowReserved` keeps the PHP bracket notation.
     *
     * @return array<string, array{style?: string, explode?: bool, allowReserved?: bool, contentType?: string}>
     */
    private function guessFormEncoding(MediaType $content): array
    {
        $formEncoding = [];

        foreach (($content->encoding ?? null) ?? [] as $property => $encoding) {
            if (!$encoding instanceof Encoding) {
                continue;
            }

            $encodingContentType = $this->encodingContentType($encoding->contentType ?? null);
            if (null !== $encodingContentType && ContentType::isJson($encodingContentType)) {
                $formEncoding[$property] = ['contentType' => $encodingContentType];

                continue;
            }

            $style = ($encoding->style ?? null);
            $explode = ($encoding->explode ?? null);
            $allowReserved = true === ($encoding->allowReserved ?? null);

            if ((null === $style || 'form' === $style) && null === $explode && !$allowReserved) {
                continue;
            }

            $style = \is_string($style) ? $style : 'form';
            $formEncoding[$property] = [
                'style' => $style,
                // `explode` defaults to true for the `form` style only
                'explode' => $explode ?? 'form' === $style,
                'allowReserved' => $allowReserved,
            ];
        }

        return $formEncoding;
    }

    private function resolveSchema(mixed $schema): mixed
    {
        if ($schema instanceof Reference) {
            [, $schema] = $this->guessClass->resolve($schema, Schema::class);
        }

        return $schema;
    }

    /**
     * A string property carrying binary content, in either spelling:
     *
     * - OpenAPI 3.0 / JSON Schema draft-04: `format: binary`;
     * - OpenAPI 3.1 / JSON Schema 2020-12: `contentMediaType: <media type>`,
     *   which replaced `format: binary` when the binary format was dropped
     *   from the vocabulary.
     *
     * `contentMediaType` alone is enough: JSON Schema 2020-12 defines it as
     * the media type of the string's *own* content, so without a
     * `contentEncoding` the string already is the raw payload of that media
     * type. `format: binary` stays supported because 3.1 documents written by
     * hand (or converted from 3.0) keep using it.
     */
    private function isBinaryStringSchema(mixed $propertySchema): bool
    {
        if (!$propertySchema instanceof Schema || 'string' !== ($propertySchema->type ?? null)) {
            return false;
        }

        return 'binary' === ($propertySchema->format ?? null)
            || null !== ($propertySchema->contentMediaType ?? null);
    }

    /**
     * A part header can only be sent with the value its schema fixes: its `const`, or its `default`.
     */
    private function headerSchemaValue(mixed $schema): ?string
    {
        // the 3.1 Header model keeps its schema as the decoded JSON
        if (\is_array($schema) || $schema instanceof \stdClass) {
            $schema = (array) $schema;

            return $this->encodingHeaderValue($schema['const'] ?? null) ?? $this->encodingHeaderValue($schema['default'] ?? null);
        }

        if (!$schema instanceof \Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema) {
            return null;
        }

        return $this->encodingHeaderValue($schema->const ?? null) ?? $this->encodingHeaderValue($schema->default ?? null);
    }
}
