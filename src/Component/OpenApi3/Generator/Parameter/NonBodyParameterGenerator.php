<?php

namespace Jane\Component\OpenApi3\Generator\Parameter;

use Jane\Component\JsonSchema\Exception\InvalidSchemaException;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Guesser\GuessClass;
use Jane\Component\OpenApi3\JsonSchema\Model\Parameter;
use Jane\Component\OpenApi3\JsonSchema\Model\Schema;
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
        $this->guessClass = new GuessClass(Schema::class, $denormalizer);
    }

    /**
     * @param Parameter $parameter
     */
    public function generateMethodParameter($parameter, Context $context, string $reference, ?string $variableName = null): ?Node\Param
    {
        $name = $variableName ?? $this->normalizePathVariableName(($parameter->name ?? null) ?? null);
        $methodParameter = new Node\Param(new Expr\Variable($name));

        $schema = ($parameter->schema ?? null);
        if (!$schema instanceof Schema) {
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
                [, $schema] = $this->guessClass->resolve($schema, Schema::class);
            }

            if ($parameter->required && (null !== $schema && null === ($schema->default ?? null))) {
                $required[] = new Expr\ArrayItem(new Scalar\String_($parameterName));
            }

            $matchGenericResolver = null;
            if (null !== $schema && ($schema->type ?? null)) {
                $types = [];

                foreach ($this->convertParameterType($schema) as $typeString) {
                    if (\in_array($typeString, $genericResolverKeys)) {
                        $matchGenericResolver = $typeString;
                    }

                    $types[] = new Expr\ArrayItem(new Scalar\String_($typeString));
                }

                if ($schema->nullable ?? null) {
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
     * {@inheritdoc}
     *
     * @param Parameter $parameter
     */
    public function generateMethodDocParameter($parameter, Context $context, string $reference, ?string $variableName = null): string
    {
        $type = 'mixed';
        $schema = ($parameter->schema ?? null);

        if ($schema instanceof Schema && (null === ($schema->anyOf ?? null) || \count($schema->anyOf ?? null) === 0)) {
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

        // anyOf parameters are short-circuited by the generators (see
        // generateMethodDocParameter): their scalar branches stay 'mixed'.
        if ($schema instanceof Schema && (null === ($schema->anyOf ?? null) || \count($schema->anyOf ?? null) === 0)) {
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

        return $parameter->required && $schema instanceof Schema && null === ($schema->default ?? null);
    }

    /**
     * Tell whether the method argument of an optional parameter defaults to null: it has no default of its own.
     */
    private function defaultsToNull(Parameter $parameter): bool
    {
        $schema = $parameter->schema ?? null;

        return !$parameter->required && $schema instanceof Schema && null === ($schema->default ?? null);
    }

    /**
     * Generate a default value as an Expr.
     */
    private function getDefaultAsExpr(Schema $schema): Expr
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
            [, $schema] = $this->guessClass->resolve($schema, Schema::class);
        }

        if (!$schema instanceof Schema || !($schema->type ?? null)) {
            return [];
        }

        return $this->convertParameterType($schema);
    }

    private function convertParameterType(Schema $schema): array
    {
        $type = ($schema->type ?? null);

        if (null === $type && null !== ($schema->enum ?? null) && \count($schema->enum ?? null) > 0) {
            $type = 'string';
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
            $message = \sprintf(
                'Unsupported `type` %s for non-body parameter: expected one of "string", "number", "boolean", "integer", "array", "object" or "file".',
                null === $type ? 'missing' : \sprintf('"%s"', $type)
            );

            throw new InvalidSchemaException([$message]);
        }

        return $convertArray[$type];
    }
}
