<?php

namespace Jane\Component\OpenApi2\Generator\Parameter;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess as BaseClassGuess;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\BodyParameter;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Generator\Parameter\ParameterGenerator;
use PhpParser\Node;
use PhpParser\Parser;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class BodyParameterGenerator extends ParameterGenerator
{
    use PathParameterNameTrait;

    private GuessClass $guessClass;

    public function __construct(Parser $parser, DenormalizerInterface $denormalizer)
    {
        parent::__construct($parser);

        $this->guessClass = new GuessClass(Schema::class, $denormalizer);
    }

    /**
     * @param BodyParameter $parameter
     */
    public function generateMethodParameter($parameter, Context $context, string $reference, ?string $variableName = null): ?Node\Param
    {
        $name = $variableName ?? $this->normalizePathVariableName($parameter->name ?? '');

        $guessedType = $this->getClass($parameter, $context, $reference);
        if (false === $guessedType) {
            $paramType = 'mixed';
        } else {
            [$class, $array] = $guessedType;
            $paramType = \count($class) === 1 ? $class[0] : null;

            if ($array) {
                $paramType = 'array';
            }
        }

        // A body parameter is optional unless the document says `required: true`: it can be left out, and null sends no body.
        if (!$this->isRequired($parameter)) {
            return new Node\Param(
                new Node\Expr\Variable($name),
                new Node\Expr\ConstFetch(new Node\Name('null')),
                match ($paramType) {
                    null => null,
                    'mixed' => new Node\Name('mixed'),
                    default => new Node\NullableType(new Node\Name($paramType)),
                }
            );
        }

        return new Node\Param(new Node\Expr\Variable($name), null, null === $paramType ? $paramType : new Node\Name($paramType));
    }

    private function isRequired(BodyParameter $parameter): bool
    {
        return true === ($parameter->required ?? false);
    }

    /**
     * @param BodyParameter $parameter
     */
    public function generateMethodDocParameter($parameter, Context $context, string $reference, ?string $variableName = null): string
    {
        $guessedType = $this->getClass($parameter, $context, $reference);
        if (false === $guessedType) {
            $class = ['mixed'];
        } else {
            [$class] = $guessedType;
        }

        if (!$this->isRequired($parameter) && !\in_array('mixed', $class, true)) {
            $class[] = 'null';
        }

        return rtrim(\sprintf(' * @param %s $%s %s', implode('|', $class), str_replace('*/', '*\\/', $variableName ?? $this->normalizePathVariableName($parameter->name ?? '')), str_replace('*/', '*\\/', ($parameter->description ?? null) ?: '')));
    }

    /**
     * @return array{0: string[], 1: bool}
     */
    protected function getClass(BodyParameter $parameter, Context $context, string $reference): false|array
    {
        $resolvedSchema = $jsonReference = null;
        $array = false;
        $schema = ($parameter->schema ?? null);

        if ($schema instanceof Reference) {
            list($jsonReference, $resolvedSchema) = $this->guessClass->resolve($schema, Schema::class);
        }

        if ($schema instanceof Schema && 'array' === ($schema->type ?? null) && ($schema->items ?? null) instanceof Reference) {
            list($jsonReference, $resolvedSchema) = $this->guessClass->resolve($schema->items, Schema::class);
            $array = true;
        }

        if (null === $resolvedSchema) {
            if ($context->getRegistry()->hasClass($reference)) {
                $classGuess = $context->getRegistry()->getClass($reference);

                return [['\\' . $this->getModelNamespace($context, $reference, $classGuess) . $classGuess->getName()], false];
            }

            return [$this->convertParameterType($schema->type ?? null, $schema->format ?? null), false];
        }

        $class = $context->getRegistry()->getClass($jsonReference);

        // Happens when reference resolve to a none object
        if (null === $class) {
            if ([] !== ($resolvedSchema->allOf ?? null ?? [])) {
                return false;
            }

            return [$this->convertParameterType($resolvedSchema->type ?? null, $resolvedSchema->format ?? null), false];
        }

        $class = '\\' . $this->getModelNamespace($context, $jsonReference, $class) . $class->getName();

        if ($array) {
            $class .= '[]';
        }

        return [[$class], $array];
    }

    /**
     * Computes the model namespace (schema namespace + "Model" + sub-namespace of the guessed class).
     */
    private function getModelNamespace(Context $context, string $reference, ?BaseClassGuess $classGuess): string
    {
        $subNamespace = null !== $classGuess ? $classGuess->getSubNamespace() : [];
        $suffix = [] === $subNamespace ? '\\Model\\' : '\\Model\\' . implode('\\', $subNamespace) . '\\';

        return $context->getRegistry()->getSchema($reference)->getNamespace() . $suffix;
    }

    private function convertParameterType(?string $type, ?string $format = null): array
    {
        // A schema without a type (`schema: {}`) accepts any value.
        if (null === $type) {
            return ['mixed'];
        }

        if (null === $format) {
            $format = 'default';
        }

        $convertArray = [
            'string' => [
                'default' => ['string'],
                'binary' => ['string', 'resource'],
            ],
            'number' => [
                'default' => ['float'],
            ],
            'boolean' => [
                'default' => ['bool'],
            ],
            'integer' => [
                'default' => ['int'],
            ],
            'array' => [
                'default' => ['array'],
            ],
            'object' => [
                'default' => ['\\stdClass'],
            ],
            'file' => [
                'default' => ['string', 'resource'],
            ],
        ];

        if (!isset($convertArray[$type]) || !isset($convertArray[$type][$format])) {
            return ['mixed'];
        }

        return $convertArray[$type][$format];
    }
}
