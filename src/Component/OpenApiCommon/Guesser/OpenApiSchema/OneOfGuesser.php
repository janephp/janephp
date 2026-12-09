<?php

namespace Jane\Component\OpenApiCommon\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserResolverTrait;
use Jane\Component\JsonSchema\Guesser\JsonSchema\OneOfGuesser as BaseOneOfGuesser;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class OneOfGuesser extends BaseOneOfGuesser
{
    use GuesserResolverTrait;
    use SchemaClassTrait;

    public function __construct(DenormalizerInterface $denormalizer, string $schemaClass)
    {
        $this->denormalizer = $denormalizer;
        $this->schemaClass = $schemaClass;
    }

    /**
     * The OneOfReferenceGuesser of each OpenAPI version gives the inline object branches their model.
     */
    protected function guessesBranchClasses(): bool
    {
        return false;
    }

    public function supportObject($object): bool
    {
        $class = $this->getSchemaClass();

        return ($object instanceof $class)
            && ('object' !== ($object->type ?? null) || self::isObjectTypedUnion($object))
            && \is_array($object->oneOf ?? null)
            && \count($object->oneOf ?? null) > 0;
    }

    /**
     * Whether a `type: object` schema only carries a `oneOf` (no own properties) whose branches are all
     * references or inline non-object schemas: such a schema is a union of its branches, not a map.
     *
     * Unions with inline object branches are left to the OneOfReferenceGuesser of each version, which gives
     * these branches their models.
     */
    public static function isObjectTypedUnion($object): bool
    {
        return 'object' === ($object->type ?? null)
            && [] === (array) ($object->properties ?? [])
            && self::hasOnlyNonObjectBranches($object);
    }

    /**
     * Whether every `oneOf` branch is a reference or an inline schema not describing an object.
     */
    public static function hasOnlyNonObjectBranches($object): bool
    {
        if (!\is_array($object->oneOf ?? null) || 0 === \count($object->oneOf ?? null)) {
            return false;
        }

        foreach (($object->oneOf ?? []) as $oneOf) {
            if ($oneOf instanceof Reference) {
                continue;
            }

            if (!\is_object($oneOf)) {
                return false;
            }

            $type = $oneOf->type ?? null;
            if ((\is_array($type) ? \in_array('object', $type, true) : 'object' === $type)
                || [] !== (array) ($oneOf->properties ?? [])
                || [] !== ($oneOf->allOf ?? [])
                || [] !== ($oneOf->anyOf ?? [])
                || [] !== ($oneOf->oneOf ?? [])) {
                return false;
            }
        }

        return true;
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $type = new MultipleType($object);
        $discriminants = null;
        $discriminator = $object->discriminator ?? null;

        if (\is_object($discriminator) && \is_string($discriminator->propertyName ?? null) && '' !== $discriminator->propertyName) {
            $type->setDiscriminatorProperty($discriminator->propertyName);
            $discriminants = DiscriminatorMappingResolver::branchDiscriminants($discriminator, $reference, self::branchPointers($object->oneOf ?? []));
        }

        foreach (($object->oneOf ?? null ?? []) as $oneOfKey => $oneOf) {
            if (null === $oneOf) {
                continue;
            }

            $oneOfSchema = $oneOf;
            $oneOfReference = $reference . '/oneOf/' . $oneOfKey;

            if ($oneOf instanceof Reference) {
                $oneOfReference = (string) $oneOf->getMergedUri();

                if ((string) $oneOf->getMergedUri() === (string) $oneOf->getMergedUri()->withFragment('')) {
                    $oneOfReference .= '#';
                }

                $oneOfSchema = $this->resolve($oneOf, $this->getSchemaClass());
            }

            $oneOfType = $this->chainGuesser->guessType($oneOfSchema, $name, $oneOfReference, $registry);

            if (null !== $discriminants && $oneOf instanceof Reference) {
                $type->addType($oneOfType, $discriminants['#' . $oneOf->getMergedUri()->getFragment()]);
            } else {
                $type->addType($oneOfType);
            }
        }

        return $type;
    }

    /**
     * The pointers of the union branches given as references, e.g. "#/components/schemas/Cat".
     *
     * @param mixed[] $union
     *
     * @return string[]
     */
    public static function branchPointers(array $union): array
    {
        $pointers = [];
        foreach ($union as $element) {
            if ($element instanceof Reference) {
                $pointers[] = '#' . $element->getMergedUri()->getFragment();
            }
        }

        return $pointers;
    }
}
