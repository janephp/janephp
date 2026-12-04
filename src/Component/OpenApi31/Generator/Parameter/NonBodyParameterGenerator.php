<?php

namespace Jane\Component\OpenApi31\Generator\Parameter;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Guesser\GuessClass;
use Jane\Component\OpenApi31\JsonSchema\Model\Parameter;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Generator\Parameter\ParameterGenerator;
use Jane\Component\OpenApiCommon\Generator\Traits\OpenApiNumberTypeResolverTrait;
use Jane\Component\OpenApiCommon\Generator\Traits\OptionResolverNormalizationTrait;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use PhpParser\Parser;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class NonBodyParameterGenerator extends ParameterGenerator
{
    use OpenApiNumberTypeResolverTrait;
    use OptionResolverNormalizationTrait;
    use PathParameterNameTrait;

    private GuessClass $guessClass;

    public function __construct(DenormalizerInterface $denormalizer, Parser $parser)
    {
        parent::__construct($parser);
        $this->guessClass = new GuessClass(JsonSchema::class, $denormalizer);
    }

    /**
     * @param Parameter $parameter
     */
    public function generateMethodParameter($parameter, Context $context, string $reference, ?string $variableName = null): ?Node\Param
    {
        $name = $variableName ?? $this->normalizePathVariableName(($parameter->name ?? null) ?? null);
        $methodParameter = new Node\Param(new Expr\Variable($name));

        $schema = ($parameter->schema ?? null);
        if (!$schema instanceof JsonSchema) {
            return $methodParameter;
        }

        if ($this->defaultsToNull($parameter)) {
            $methodParameter->default = new Expr\ConstFetch(new Node\Name('null'));
        } elseif (null !== ($schema->default ?? null)) {
            $methodParameter->default = $this->getDefaultAsExpr($schema);
        }

        if (null !== ($schema->anyOf ?? null) && \count($schema->anyOf ?? null) > 0) {
            return $methodParameter;
        }

        $types = $this->convertParameterType($schema);

        if (\count($types) === 1) {
            $methodParameter->type = new Node\Name($types[0]);

            // An optional parameter without a default defaults to null: its type must say so, PHP 8.4 deprecates an implicitly nullable one.
            if ($this->defaultsToNull($parameter)) {
                $methodParameter->type = new Node\NullableType($methodParameter->type);
            }
        }

        return $methodParameter;
    }

    /**
     * @param Parameter[] $parameters
     */
    public function generateOptionsResolverStatements(Expr\Variable $optionsResolverVariable, array $parameters, array $genericResolver = []): array
    {
        $required = $allowedTypes = $defined = $defaults = [];
        $genericResolverKeys = array_keys($genericResolver);

        foreach ($parameters as $parameter) {
            $parameterName = (($parameter->name ?? null) ?? null);
            if (str_contains($parameterName, '[]')) {
                $parameterName = substr($parameterName, 0, -2);
            }

            if (!\array_key_exists($parameterName, $defined)) {
                $defined[$parameterName] = new Expr\ArrayItem(new Scalar\String_($parameterName));
            }

            $schema = ($parameter->schema ?? null);

            if ($schema instanceof Reference) {
                [, $schema] = $this->guessClass->resolve($schema, JsonSchema::class);
            }

            if ($parameter->required && (null !== $schema && null === ($schema->default ?? null))) {
                $required[] = new Expr\ArrayItem(new Scalar\String_($parameterName));
            }

            $matchGenericResolver = null;
            if ($schema instanceof JsonSchema && ($schema->type ?? null)) {
                $types = [];

                foreach ($this->convertParameterType($schema) as $typeString) {
                    if (\in_array($typeString, $genericResolverKeys)) {
                        $matchGenericResolver = $typeString;
                    }

                    $types[] = new Expr\ArrayItem(new Scalar\String_($typeString));
                }

                if (\is_array($schema->type ?? null) && \in_array('null', $schema->type ?? null)) {
                    $types[] = new Expr\ArrayItem(new Scalar\String_('null'));
                }

                $allowedTypes[] = new Stmt\Expression(new Expr\MethodCall($optionsResolverVariable, 'addAllowedTypes', [
                    new Node\Arg(new Scalar\String_($parameterName)),
                    new Node\Arg(new Expr\Array_($types)),
                ]));
            }

            // A required parameter with a default is not required from the caller (see setRequired above): the default fills it in.
            if (null !== $schema && null !== ($schema->default ?? null)) {
                $defaults[] = new Expr\ArrayItem($this->getDefaultAsExpr($schema), new Scalar\String_($parameterName));
            }

            if (null !== $matchGenericResolver) {
                $allowedTypes[] = $this->generateOptionResolverNormalizationStatement($parameterName, $genericResolver[$matchGenericResolver]);
            }
        }

        return array_merge([
            new Stmt\Expression(new Expr\MethodCall($optionsResolverVariable, 'setDefined', [
                new Node\Arg(new Expr\Array_(array_values($defined))),
            ])),
            new Stmt\Expression(new Expr\MethodCall($optionsResolverVariable, 'setRequired', [
                new Node\Arg(new Expr\Array_($required)),
            ])),
            new Stmt\Expression(new Expr\MethodCall($optionsResolverVariable, 'setDefaults', [
                new Node\Arg(new Expr\Array_($defaults)),
            ])),
        ], $allowedTypes);
    }

    /**
     * @param Parameter $parameter
     */
    public function generateMethodDocParameter($parameter, Context $context, string $reference, ?string $variableName = null): string
    {
        $type = 'mixed';
        $schema = ($parameter->schema ?? null);

        if ($schema instanceof JsonSchema && (null === ($schema->anyOf ?? null) || \count($schema->anyOf ?? null) === 0)) {
            $type = implode('|', $this->convertParameterType($schema));

            if ($this->defaultsToNull($parameter)) {
                $type .= '|null';
            }
        }

        return rtrim(\sprintf(' * @param %s $%s %s', $type, str_replace('*/', '*\\/', $variableName ?? $this->normalizePathVariableName(($parameter->name ?? null) ?? null)), str_replace('*/', '*\\/', (($parameter->description ?? null) ?? null) ?: '')));
    }

    public function generateOptionDocParameter(Parameter $parameter): string
    {
        $type = 'mixed';
        $schema = ($parameter->schema ?? null);

        if ($schema instanceof JsonSchema) {
            $type = implode('|', $this->convertParameterType($schema));
        }

        return $this->formatOptionDocEntry($parameter->name ?? '', $this->isOptionRequired($parameter), $type, $parameter->description ?? null);
    }

    /**
     * Same notion of "required" as the options resolver above: a required
     * parameter carrying a default is filled in, so its key is optional.
     */
    public function isOptionRequired(Parameter $parameter): bool
    {
        $schema = ($parameter->schema ?? null);

        return $parameter->required && $schema instanceof JsonSchema && null === ($schema->default ?? null);
    }

    /**
     * Tell whether the method argument of an optional parameter defaults to null: it has no default of its own.
     */
    private function defaultsToNull(Parameter $parameter): bool
    {
        $schema = $parameter->schema ?? null;

        return !$parameter->required && $schema instanceof JsonSchema && null === ($schema->default ?? null);
    }

    private function getDefaultAsExpr(JsonSchema $schema): Expr
    {
        /** @var Expr|Stmt\Expression $expr */
        $expr = $this->parser->parse('<?php ' . var_export($schema->default ?? null, true) . ';')[0];

        if ($expr instanceof Stmt\Expression) {
            return $expr->expr;
        }

        return $expr;
    }

    /**
     * The types allowed by the OptionsResolver for an option parameter ("null" excluded).
     *
     * @return list<string>
     */
    public function getOptionAllowedTypes(Parameter $parameter): array
    {
        $schema = ($parameter->schema ?? null);

        if ($schema instanceof Reference) {
            [, $schema] = $this->guessClass->resolve($schema, JsonSchema::class);
        }

        if (!$schema instanceof JsonSchema || !($schema->type ?? null)) {
            return [];
        }

        return $this->convertParameterType($schema);
    }

    /**
     * Maps the OpenAPI type(s) of a schema to PHP types.
     *
     * JSON Schema 2020-12 (which OpenAPI 3.1 is a superset of) allows "type"
     * to be a list: every non-null entry must be kept, so that a union-typed
     * parameter is documented and validated with all of its types (issue #1166).
     *
     * @return list<string>
     */
    private function convertParameterType(JsonSchema $schema): array
    {
        $type = ($schema->type ?? null);

        if (\is_array($type)) {
            $types = array_values(array_filter($type, fn ($t) => $t !== 'null'));

            // A list reduced to "null" only is not a real type: keep the
            // legacy scalar handling (enum fallback, "mixed") for it.
            if ([] !== $types) {
                $convertedTypes = array_merge(...array_map(
                    fn ($t) => $this->convertSingleParameterType($schema, \is_string($t) ? $t : null),
                    $types
                ));

                return array_values(array_unique($convertedTypes));
            }

            $type = null;
        }

        return $this->convertSingleParameterType($schema, \is_string($type) ? $type : null);
    }

    /**
     * "number" resolves through the schema level "format"/"default"/"enum"
     * constraints: ambiguous when the schema declares several types, but
     * consistent with the single-type behavior.
     *
     * @return list<string>
     */
    private function convertSingleParameterType(JsonSchema $schema, ?string $type): array
    {
        $additionalProperties = $schema->additionalProperties;

        if (null === $type && null !== ($schema->enum ?? null) && \count($schema->enum ?? null) > 0) {
            $type = 'string';
        }

        if ($additionalProperties instanceof JsonSchema
            && 'object' === $type
            && 'string' === (\is_array($additionalProperties->type ?? null) ? (($additionalProperties->type ?? null)[0] ?? null) : ($additionalProperties->type ?? null))) {
            return ['string'];
        }

        $convertArray = [
            'string' => ['string'],
            'number' => [$this->isNumberFloat(
                $schema->format ?? null,
                $schema->default ?? null,
                $schema->minimum ?? null,
                $schema->maximum ?? null,
                $schema->multipleOf ?? null,
                $schema->enum ?? null
            ) ? 'float' : 'int'],
            'boolean' => ['bool'],
            'integer' => ['int'],
            'array' => ['array'],
            'object' => ['array'],
            'file' => ['string', 'resource'],
        ];

        if (null === $type || !isset($convertArray[$type])) {
            return ['mixed'];
        }

        return $convertArray[$type];
    }
}
