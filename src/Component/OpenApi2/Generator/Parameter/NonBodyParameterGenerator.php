<?php

namespace Jane\Component\OpenApi2\Generator\Parameter;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\HeaderParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\PathParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\QueryParameterSubSchema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Generator\Parameter\ParameterGenerator;
use Jane\Component\OpenApiCommon\Generator\Traits\OptionResolverNormalizationTrait;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

class NonBodyParameterGenerator extends ParameterGenerator
{
    use OptionResolverNormalizationTrait;
    use PathParameterNameTrait;

    /**
     * @param PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter
     */
    public function generateMethodParameter($parameter, Context $context, string $reference, ?string $variableName = null): Node\Param
    {
        $name = $variableName ?? $this->normalizePathVariableName($parameter->name ?? null);
        $methodParameter = new Node\Param(new Expr\Variable($name));

        if ($this->defaultsToNull($parameter)) {
            $methodParameter->default = new Expr\ConstFetch(new Node\Name('null'));
        } elseif (null !== ($parameter->default ?? null)) {
            $methodParameter->default = $this->getDefaultAsExpr($parameter);
        }

        $types = $this->convertParameterType($parameter);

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
     * @param PathParameterSubSchema[]|HeaderParameterSubSchema[]|FormDataParameterSubSchema[]|QueryParameterSubSchema[] $parameters
     */
    public function generateOptionsResolverStatements(Expr\Variable $optionsResolverVariable, array $parameters, array $genericResolver = []): array
    {
        $required = $allowedTypes = $defined = $defaults = [];
        $genericResolverKeys = array_keys($genericResolver);

        foreach ($parameters as $parameter) {
            $parameterName = ($parameter->name ?? null);
            if (str_contains($parameterName, '[]')) {
                $parameterName = substr($parameterName, 0, -2);
            }

            if (!\array_key_exists($parameterName, $defined)) {
                $defined[$parameterName] = new Expr\ArrayItem(new Scalar\String_($parameterName));
            }

            // Validation skipped: the option is accepted whatever its value, without default nor normalizer.
            if ($this->isValidationSkipped($parameter)) {
                continue;
            }

            if ($parameter->required && null === ($parameter->default ?? null)) {
                $required[] = new Expr\ArrayItem(new Scalar\String_($parameterName));
            }

            $matchGenericResolver = null;
            if (($parameter->type ?? null) ?? null) {
                $types = [];

                foreach ($this->convertParameterType($parameter, true) as $typeString) {
                    if (\in_array($typeString, $genericResolverKeys)) {
                        $matchGenericResolver = $typeString;
                    }

                    $types[] = new Expr\ArrayItem(new Scalar\String_($typeString));
                }

                $allowedTypes[] = new Stmt\Expression(new Expr\MethodCall($optionsResolverVariable, 'addAllowedTypes', [
                    new Node\Arg(new Scalar\String_($parameterName)),
                    new Node\Arg(new Expr\Array_($types)),
                ]));
            }

            // A required parameter with a default is not required from the caller (see setRequired above): the default fills it in.
            if (null !== ($parameter->default ?? null)) {
                $defaults[] = new Expr\ArrayItem($this->getDefaultAsExpr($parameter), new Scalar\String_($parameterName));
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
     * @param PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter
     */
    public function generateMethodDocParameter($parameter, Context $context, string $reference, ?string $variableName = null): string
    {
        $type = implode('|', $this->convertParameterType($parameter));
        if ($this->defaultsToNull($parameter)) {
            $type .= '|null';
        }
        $description = array_map(rtrim(...), explode("\n", ($parameter->description ?? null) ?: ''));

        $description = array_map(fn (string $line): string => str_replace('*/', '*\\/', $line), $description);
        $param = [rtrim(\sprintf(' * @param %s $%s %s', $type, str_replace('*/', '*\\/', $variableName ?? $this->normalizePathVariableName($parameter->name ?? null)), array_shift($description)))];
        foreach ($description as $line) {
            $param[] = \sprintf(' * %s', $line);
        }

        return implode("\n", $param);
    }

    public function generateOptionDocParameter(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): string
    {
        return $this->formatOptionDocEntry(
            $parameter->name ?? '',
            $this->isOptionRequired($parameter),
            // A parameter skipping validation accepts any value.
            $this->isValidationSkipped($parameter) ? 'mixed' : implode('|', $this->convertParameterType($parameter, true)),
            $parameter->description ?? null
        );
    }

    /**
     * Same notion of "required" as the options resolver above: a required
     * parameter carrying a default is filled in, so its key is optional.
     */
    public function isOptionRequired(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): bool
    {
        return !$this->isValidationSkipped($parameter) && $parameter->required && null === ($parameter->default ?? null);
    }

    /**
     * Tell whether the method argument of an optional parameter defaults to null: it has no default of its own.
     */
    private function defaultsToNull(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): bool
    {
        return !$parameter->required && null === ($parameter->default ?? null);
    }

    /**
     * Generate a default value as an Expr.
     */
    private function getDefaultAsExpr(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): Expr
    {
        /** @var Expr|Stmt\Expression $expr */
        $expr = $this->parser->parse('<?php ' . var_export($parameter->default ?? null, true) . ';')[0];

        if ($expr instanceof Stmt\Expression) {
            return $expr->expr;
        }

        return $expr;
    }

    /**
     * The types allowed by the OptionsResolver for an option parameter.
     *
     * @return list<string>
     */
    public function getOptionAllowedTypes(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): array
    {
        if ($this->isValidationSkipped($parameter) || !($parameter->type ?? null)) {
            return [];
        }

        return $this->convertParameterType($parameter, true);
    }

    /**
     * Tell whether the parameter opts out of the options resolver checks (`x-jane-skip-validation`):
     * the option stays defined, so any value is accepted.
     */
    public function isValidationSkipped(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter): bool
    {
        return $parameter->offsetExists('x-jane-skip-validation') && (bool) $parameter->offsetGet('x-jane-skip-validation');
    }

    /**
     * @param bool $forOptions the types of an options resolver option: a `number` accepts an int and a float,
     *                         while a method argument typed float accepts an int already
     */
    private function convertParameterType(PathParameterSubSchema|HeaderParameterSubSchema|FormDataParameterSubSchema|QueryParameterSubSchema $parameter, bool $forOptions = false): array
    {
        $type = (($parameter->type ?? null) ?? null);
        $convertArray = [
            'string' => ['string'],
            'number' => $forOptions ? ['int', 'float'] : ['float'],
            'boolean' => ['bool'],
            'integer' => ['int'],
            'array' => ['array'],
            'file' => ['string', 'resource'],
        ];

        return $convertArray[$type];
    }
}
