<?php

namespace Jane\Component\OpenApiCommon\Generator\Normalizer;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\Normalizer\NormalizerGenerator as JsonSchemaNormalizerGenerator;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\OpenApiCommon\Guesser\Guess\ParentClass;
use PhpParser\Modifiers;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait NormalizerGenerator
{
    use ChildClassTrait;
    use JsonSchemaNormalizerGenerator {
        normalizeMethodStatements as jsonSchemaNormalizeMethodStatements;
    }

    protected function normalizeMethodStatements(Expr\Variable $dataVariable, ClassGuess $classGuess, Context $context): array
    {
        $statements = $this->jsonSchemaNormalizeMethodStatements($dataVariable, $classGuess, $context);

        if ($classGuess instanceof ParentClass) {
            foreach ($classGuess->getChildEntryKeys() as $discriminatorValue) {
                $objectVar = new Expr\Variable('data');
                $propertyVar = new Expr\PropertyFetch($objectVar, $this->getDiscriminatorProperty($classGuess)->getPhpName());
                $guardedPropertyVar = new Expr\BinaryOp\Coalesce(
                    $propertyVar,
                    new Expr\ConstFetch(new Name('null'))
                );

                // Only a child instance goes to the normalizer of its class: a parent instance whose discriminator
                // names a child would come back here forever.
                $statements[] = new Stmt\If_(
                    new Expr\BinaryOp\LogicalAnd(
                        new Expr\BinaryOp\LogicalAnd(
                            new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $guardedPropertyVar),
                            new Expr\BinaryOp\Identical(new Scalar\String_((string) $discriminatorValue), $propertyVar)
                        ),
                        new Expr\Instanceof_($objectVar, new Name\FullyQualified($this->getChildClassFqcn($classGuess, (string) $discriminatorValue, $context)))
                    ),
                    [
                        'stmts' => [
                            new Stmt\Return_(new Expr\MethodCall(
                                new Expr\PropertyFetch(
                                    new Expr\Variable('this'),
                                    'normalizer'
                                ),
                                'normalize',
                                [
                                    new Arg($objectVar),
                                    new Arg(new Expr\Variable('format')),
                                    new Arg(new Expr\Variable('context')),
                                ]
                            )),
                        ],
                    ]
                );
            }
        }

        return $statements;
    }

    /**
     * The property carrying the discriminator on the parent model, resolved by wire name.
     */
    private function getDiscriminatorProperty(ParentClass $classGuess): Property
    {
        foreach ($classGuess->getProperties() as $property) {
            if ($property->getName() === $classGuess->getDiscriminator()) {
                return $property;
            }
        }

        throw new \RuntimeException(\sprintf('Discriminator property "%s" not found on "%s"', $classGuess->getDiscriminator(), $classGuess->getName()));
    }

    /**
     * We want strictly the same class for OpenApi Normalizers since we can have inheritance and this could avoid
     * normalization to use child classes. This is why we use `get_class` and not `instanceof`.
     */
    protected function createSupportsNormalizationMethod(string $modelFqdn): Stmt\ClassMethod
    {
        return new Stmt\ClassMethod('supportsNormalization', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Identifier('bool'),
            'params' => [
                new Param(new Expr\Variable('data'), type: new Identifier('mixed')),
                new Param(
                    new Expr\Variable('format'),
                    new Expr\ConstFetch(new Name('null')),
                    new Identifier('?string')
                ),
                new Param(new Expr\Variable('context'), new Expr\Array_(), new Identifier('array')),
            ],
            'stmts' => [
                new Stmt\Return_(
                    new Expr\BinaryOp\BooleanAnd(
                        new Expr\FuncCall(new Name('is_object'), [new Arg(new Expr\Variable('data'))]),
                        new Expr\BinaryOp\Identical(
                            new Expr\FuncCall(new Name('get_class'), [new Arg(new Expr\Variable('data'))]),
                            new Expr\ClassConstFetch(new Name\FullyQualified($modelFqdn), new Identifier('class'))
                        )
                    )
                ),
            ],
        ]);
    }
}
