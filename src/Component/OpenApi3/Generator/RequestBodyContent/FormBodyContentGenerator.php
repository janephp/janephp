<?php

namespace Jane\Component\OpenApi3\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\JsonSchema\Model\Encoding;
use Jane\Component\OpenApi3\JsonSchema\Model\Header;
use Jane\Component\OpenApi3\JsonSchema\Model\MediaType;
use Jane\Component\OpenApi3\JsonSchema\Model\Schema;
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
     * `encoding.headers` with a `default` value.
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

                if ($propertySchema instanceof Schema && 'array' === ($propertySchema->type ?? null)) {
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

                // the Content-Type of a part is the one of its encoding
                if (!$header instanceof Header || 'content-type' === strtolower((string) $name)) {
                    continue;
                }

                $value = $this->headerSchemaValue($this->resolveSchema($header->schema ?? null));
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
     * `contentType`. A property without `style`, `explode` or `allowReserved` keeps the PHP bracket notation.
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

            if (null === $style && null === $explode && !$allowReserved) {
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

    private function isBinaryStringSchema(mixed $propertySchema): bool
    {
        return $propertySchema instanceof Schema && 'string' === ($propertySchema->type ?? null) && 'binary' === ($propertySchema->format ?? null);
    }

    /**
     * A part header can only be sent with the value its schema fixes: its `default`.
     */
    private function headerSchemaValue(mixed $schema): ?string
    {
        if (!$schema instanceof Schema) {
            return null;
        }

        return $this->encodingHeaderValue($schema->default ?? null);
    }
}
