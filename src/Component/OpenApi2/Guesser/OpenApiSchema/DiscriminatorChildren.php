<?php

namespace Jane\Component\OpenApi2\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Tools\JsonPointer;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;

/**
 * The children of each discriminated definition of an OpenAPI 2.0 document.
 *
 * In OpenAPI 2.0, a definition with a `discriminator` is the parent of every definition that composes it with
 * `allOf: [{$ref: parent}, ...]`, and the value of the discriminator property telling a child is the name of the
 * child definition. The `x-discriminator-value` extension of a child, used by many generators, replaces that name.
 *
 * OpenApiGuesser collects the children before it guesses the classes of the definitions, so that SchemaGuesser
 * gives the parent its children.
 */
final class DiscriminatorChildren
{
    /** @var array<string, array<string, array{string, string}>> The children by parent pointer: discriminator value => [definition name, child reference] */
    private array $children = [];

    /**
     * @param string $reference The reference of the document, e.g. "/path/to/swagger.json#"
     */
    public function collect(OpenApi $openApi, string $reference): void
    {
        $definitions = $openApi->definitions ?? null;

        if (!is_iterable($definitions)) {
            return;
        }

        $definitions = \is_array($definitions) ? $definitions : iterator_to_array($definitions);

        foreach ($definitions as $name => $definition) {
            if (!$definition instanceof Schema) {
                continue;
            }

            foreach ($definition->allOf ?? [] as $allOf) {
                if (!$allOf instanceof Reference) {
                    continue;
                }

                $pointer = (string) $allOf->getMergedUri()->getFragment();
                if (1 !== preg_match('#^/definitions/([^/]+)$#', $pointer, $matches)) {
                    continue;
                }

                $parent = $definitions[str_replace(['~1', '~0'], ['/', '~'], rawurldecode($matches[1]))] ?? null;
                if (!$parent instanceof Schema || !\is_string($parent->discriminator ?? null)) {
                    continue;
                }

                $value = $definition->offsetExists('x-discriminator-value') && \is_string($definition->offsetGet('x-discriminator-value'))
                    ? $definition->offsetGet('x-discriminator-value')
                    : (string) $name;

                $this->children[$pointer][$value] ??= [(string) $name, $reference . '/definitions/' . JsonPointer::escapeToken((string) $name)];
            }
        }
    }

    /**
     * @param string $reference The reference of the definition, e.g. "/path/to/swagger.json#/definitions/Pet"
     *
     * @return array<string, array{string, string}> discriminator value => [definition name, child reference]
     */
    public function getChildren(string $reference): array
    {
        $pointer = strstr($reference, '#');

        return false === $pointer ? [] : ($this->children[substr($pointer, 1)] ?? []);
    }
}
