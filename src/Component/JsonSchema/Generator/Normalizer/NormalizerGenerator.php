<?php

namespace Jane\Component\JsonSchema\Generator\Normalizer;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\Model\DefaultValue;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException;
use PhpParser\Modifiers;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use PhpParser\Node\UnionType;

trait NormalizerGenerator
{
    /**
     * The naming service.
     */
    abstract protected function getNaming(): Naming;

    /**
     * Presence check replacing the former isInitialized(): get_object_vars() skips
     * uninitialized typed properties but includes ones explicitly set to null, so the
     * "never set" and "explicitly null" cases stay distinguishable.
     */
    private function isPropertyInitialized(Expr\Variable $objectVariable, Property $property): Expr
    {
        return new Expr\FuncCall(new Name('array_key_exists'), [
            new Arg(new Scalar\String_($property->getPhpName())),
            new Arg(new Expr\FuncCall(new Name('get_object_vars'), [new Arg($objectVariable)])),
        ]);
    }

    private function getModelNamespace(ClassGuess $classGuess, Context $context): string
    {
        return $this->getNaming()->getModelNamespace($context->getCurrentSchema()->getNamespace(), $classGuess->getSubNamespace());
    }

    /**
     * Tell whether the model declares the property with a native type, the same way as
     * PropertyGenerator. PHP initializes a property without a native type to null, so
     * get_object_vars() always lists it, also when it was never set.
     */
    private function hasNativeType(Property $property, ClassGuess $classGuess, Context $context): bool
    {
        return null !== $property->getType()->getNativeTypeHint($this->getModelNamespace($classGuess, $context), $property->acceptsNull($context->isStrict()));
    }

    /**
     * Build the condition "the property no longer holds the default the model declares it with", or null when the
     * model declares no default. The server assumes the default of a property left out, so a non-required property
     * still holding it is not sent: a declared default always makes the property initialized, so the presence check
     * alone cannot tell it was never set.
     */
    private function createDiffersFromDefaultCondition(Expr\Variable $objectVariable, Property $property, ClassGuess $classGuess, Context $context): ?Expr
    {
        $default = DefaultValue::createExpr($property, $this->getModelNamespace($classGuess, $context), $context->isStrict());

        if (null === $default) {
            return null;
        }

        return new Expr\BinaryOp\NotIdentical(new Expr\PropertyFetch($objectVariable, $property->getPhpName()), $default);
    }

    /**
     * Tell whether the schema of the property allows null, whatever the strict option.
     */
    private function schemaAllowsNull(Property $property): bool
    {
        $type = $property->getType();

        return $property->acceptsNull(true)
            || ($type instanceof MultipleType && \count(array_intersect([Type::TYPE_NULL], $type->getTypes())) === 1)
            || $type->getName() === Type::TYPE_NULL;
    }

    protected function createNormalizerClass($name, $methods, $useCacheableSupportsMethod = false): Stmt\Class_
    {
        $traits = [
            new Stmt\TraitUse([new Name('DenormalizerAwareTrait')]),
            new Stmt\TraitUse([new Name('NormalizerAwareTrait')]),
            new Stmt\TraitUse([new Name('CheckArray')]),
            new Stmt\TraitUse([new Name('ValidatorTrait')]),
        ];

        $implements = [
            new Name('DenormalizerInterface'),
            new Name('NormalizerInterface'),
            new Name('DenormalizerAwareInterface'),
            new Name('NormalizerAwareInterface'),
        ];

        if ($useCacheableSupportsMethod) {
            $implements[] = new Name('CacheableSupportsMethodInterface');
        }

        return new Stmt\Class_(
            $this->getNaming()->getClassName($name),
            [
                'stmts' => array_merge($traits, $methods),
                'implements' => $implements,
            ]
        );
    }

    /**
     * Create a method to check if denormalization is supported.
     *
     * @param string $modelFqdn Fully Qualified name of the model class denormalized
     */
    protected function createSupportsNormalizationMethod(string $modelFqdn): Stmt\ClassMethod
    {
        return new Stmt\ClassMethod('supportsNormalization', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Identifier('bool'),
            'params' => [
                new Param(new Expr\Variable('data'), type: new Identifier('mixed')),
                new Param(new Expr\Variable('format'), new Expr\ConstFetch(new Name('null')), new Identifier('?string')),
                new Param(new Expr\Variable('context'), new Expr\Array_(), new Identifier('array')),
            ],
            'stmts' => [new Stmt\Return_(new Expr\Instanceof_(
                new Expr\Variable('data'),
                new Name('\\' . $modelFqdn)),
            )],
        ]);
    }

    /**
     * Create the normalization method.
     */
    protected function createNormalizeMethod(string $modelFqdn, Context $context, ClassGuess $classGuess, bool $skipNullValues = true, bool $skipRequiredFields = false, bool $includeNullValue = true): Stmt\ClassMethod
    {
        $context->refreshScope();
        $dataVariable = new Expr\Variable('dataArray');
        $objectVariable = new Expr\Variable('data');
        $statements = $this->normalizeMethodStatements($dataVariable, $classGuess, $context);

        $validates = false !== $this->validation && $this->validation->validatesNormalization();
        $propertyStatements = array_merge(
            $this->createPropertyNormalizationStatements($modelFqdn, $classGuess, $context, $objectVariable, $dataVariable, $skipNullValues, $skipRequiredFields, $includeNullValue, $validates),
            $this->createPatternPropertiesNormalizationStatements($classGuess, $context, $dataVariable, $objectVariable, $validates),
        );

        if ($validates && NestedValidation::usesContext($propertyStatements)) {
            $statements[] = NestedValidation::createContextStatement();
        }

        if ($validates && NestedValidation::usesContext($propertyStatements, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE)) {
            $statements[] = NestedValidation::createOwnValidationContextStatement();
        }

        $statements = array_merge($statements, $propertyStatements);

        if ($validates) {
            $statements[] = $this->createValidationStatement($context, $classGuess, $dataVariable);
        }

        $statements[] = new Stmt\Return_($dataVariable);

        return new Stmt\ClassMethod('normalize', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new UnionType([new Identifier('array'), new Identifier('string'), new Identifier('int'), new Identifier('float'), new Identifier('bool'), new Name('\ArrayObject'), new Identifier('null')]),
            'params' => [
                new Param($objectVariable, type: new Identifier('mixed')),
                new Param(new Expr\Variable('format'), new Expr\ConstFetch(new Name('null')), new Identifier('?string')),
                new Param(new Expr\Variable('context'), new Expr\Array_(), new Identifier('array')),
            ],
            'stmts' => $statements,
        ], [
            'comments' => [],
        ]);
    }

    /**
     * Normalize each declared property through its backing property, honouring
     * the skip-null / skip-required / include-null output policy.
     *
     * @return Stmt[]
     */
    private function createPropertyNormalizationStatements(string $modelFqdn, ClassGuess $classGuess, Context $context, Expr\Variable $objectVariable, Expr\Variable $dataVariable, bool $skipNullValues, bool $skipRequiredFields, bool $includeNullValue, bool $validates = false): array
    {
        $statements = [];
        $covered = $validates ? NestedValidation::getCoveredProperties($classGuess, $context->getRegistry()) : [];

        /** @var Property $property */
        foreach ($classGuess->getProperties() as $property) {
            if ($property->isReadOnly()) {
                continue;
            }

            $propertyVar = new Expr\PropertyFetch($objectVariable, $property->getPhpName());
            $guardedPropertyVar = new Expr\BinaryOp\Coalesce(
                $propertyVar,
                new Expr\ConstFetch(new Name('null'))
            );

            // Only guards ending in "null !== ($property ?? null)" statically
            // guarantee a non-null input: the "required, executed always" path
            // and the "initialized only" check cannot, so the emitters keep
            // their null-safety wrappers there.
            $inputMayBeNull = true;
            if (!$skipRequiredFields && $property->isRequired()) {
                // executed unconditionally
            } elseif (!$includeNullValue && !$property->isRequired()) {
                // guarded by the initialized check only
            } else {
                $inputMayBeNull = false;
            }

            list($normalizationStatements, $outputVar) = $property->getType()->createNormalizationStatement($context, $propertyVar, true, $inputMayBeNull);

            if (isset($covered[$property->getName()])) {
                [$normalizationStatements, $outputVar] = NestedValidation::useContext($normalizationStatements, $outputVar);
            } elseif ($validates) {
                [$normalizationStatements, $outputVar] = NestedValidation::useContext($normalizationStatements, $outputVar, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE);
            }

            $normalizationStatements[] = new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($property->getName())), $outputVar));

            if (!$skipRequiredFields && $property->isRequired()) {
                // A required property with a native type that was never set cannot be read:
                // throw a Jane exception instead of PHP's "must not be accessed before
                // initialization" Error. Without a native type, PHP initializes it to null.
                if ($this->hasNativeType($property, $classGuess, $context)) {
                    $statements[] = new Stmt\If_(new Expr\BooleanNot($this->isPropertyInitialized($objectVariable, $property)), [
                        'stmts' => [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name\FullyQualified(UninitializedPropertyException::class), [
                            new Arg(new Expr\ClassConstFetch(new Name\FullyQualified(ltrim($modelFqdn, '\\')), new Identifier('class'))),
                            new Arg(new Scalar\String_($property->getPhpName())),
                        ])))],
                    ]);
                }

                $statements = array_merge($statements, $normalizationStatements);

                continue;
            }

            // With skip-required-fields, a required property that the schema allows to be null is sent as null when
            // set to null, whatever skip-null-values says: leaving it out would drop a required key. A property never
            // set is still left out, which only a native type can tell.
            if ($property->isRequired() && $this->schemaAllowsNull($property) && $this->hasNativeType($property, $classGuess, $context)) {
                $statements[] = new Stmt\If_($this->isPropertyInitialized($objectVariable, $property), ['stmts' => [
                    new Stmt\If_(new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $propertyVar), [
                        'stmts' => $normalizationStatements,
                        'else' => new Stmt\Else_([new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($property->getName())), new Expr\ConstFetch(new Name('null'))))]),
                    ]),
                ]]);

                continue;
            }

            if (!$includeNullValue) {
                $statements[] = $this->createIncludeNullDisabledStatement($objectVariable, $property, $guardedPropertyVar, $normalizationStatements, $classGuess, $context);

                continue;
            }

            $statements = array_merge($statements, $this->createRegularPropertyStatement($objectVariable, $property, $guardedPropertyVar, $normalizationStatements, $context, $skipNullValues, $dataVariable, $classGuess));
        }

        return $statements;
    }

    private function createIncludeNullDisabledStatement(Expr\Variable $objectVariable, Property $property, Expr $guardedPropertyVar, array $normalizationStatements, ClassGuess $classGuess, Context $context): Stmt\If_
    {
        if (!$property->isRequired()) {
            $condition = $this->isPropertyInitialized($objectVariable, $property);

            // The presence check alone also sends a property without a native type that was
            // never set, as null. Skip that null when the schema does not allow it.
            if (!$this->hasNativeType($property, $classGuess, $context) && !$this->schemaAllowsNull($property)) {
                $condition = new Expr\BinaryOp\BooleanAnd(
                    $condition,
                    new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $guardedPropertyVar)
                );
            }

            $differsFromDefault = $this->createDiffersFromDefaultCondition($objectVariable, $property, $classGuess, $context);
            if (null !== $differsFromDefault) {
                $condition = new Expr\BinaryOp\BooleanAnd($condition, $differsFromDefault);
            }

            return new Stmt\If_($condition, ['stmts' => $normalizationStatements]);
        }

        return new Stmt\If_(
            new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $guardedPropertyVar),
            ['stmts' => $normalizationStatements]
        );
    }

    private function createRegularPropertyStatement(Expr\Variable $objectVariable, Property $property, Expr $guardedPropertyVar, array $normalizationStatements, Context $context, bool $skipNullValues, Expr\Variable $dataVariable, ClassGuess $classGuess): array
    {
        $sendsNull = ($property->acceptsNull($context->isStrict())
                || ($property->getType() instanceof MultipleType && \count(array_intersect([Type::TYPE_NULL], $property->getType()->getTypes())) === 1)
                || ($property->getType()->getName() === Type::TYPE_NULL)) && !$skipNullValues;

        if (!$property->isRequired()) {
            $condition = new Expr\BinaryOp\BooleanAnd(
                $this->isPropertyInitialized($objectVariable, $property),
                new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $guardedPropertyVar)
            );

            $differsFromDefault = $this->createDiffersFromDefaultCondition($objectVariable, $property, $classGuess, $context);
            if (null !== $differsFromDefault) {
                // With an "else" sending null, the default check is nested so a property holding its default is
                // left out instead of being sent as null.
                if ($sendsNull) {
                    $normalizationStatements = [new Stmt\If_($differsFromDefault, ['stmts' => $normalizationStatements])];
                } else {
                    $condition = new Expr\BinaryOp\BooleanAnd($condition, $differsFromDefault);
                }
            }

            $statement = new Stmt\If_($condition, ['stmts' => $normalizationStatements]);
        } else {
            $statement = new Stmt\If_(
                new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $guardedPropertyVar),
                ['stmts' => $normalizationStatements]
            );
        }

        $statements = [$statement];

        if ($sendsNull) {
            $statements[] = new Stmt\Else_(
                [new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($property->getName())), new Expr\ConstFetch(new Name('null'))))]
            );
        }

        return $statements;
    }

    /**
     * Fold additional / pattern matched properties into the normalized array,
     * iterating the model's extension entries once when any pattern applies.
     *
     * @return Stmt[]
     */
    private function createPatternPropertiesNormalizationStatements(ClassGuess $classGuess, Context $context, Expr\Variable $dataVariable, Expr\Variable $objectVariable, bool $validates = false): array
    {
        $patternCondition = [];
        $loopKeyVar = new Expr\Variable($context->getUniqueVariableName('key'));
        $loopValueVar = new Expr\Variable($context->getUniqueVariableName('value'));

        foreach ($classGuess->getExtensionsType() as $pattern => $type) {
            list($normalizationStatements, $outputVar) = $type->createNormalizationStatement($context, $loopValueVar);

            if ($validates && NestedValidation::isExtensionCovered($classGuess, $context->getRegistry(), (string) $pattern)) {
                [$normalizationStatements, $outputVar] = NestedValidation::useContext($normalizationStatements, $outputVar);
            } elseif ($validates) {
                [$normalizationStatements, $outputVar] = NestedValidation::useContext($normalizationStatements, $outputVar, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE);
            }

            $patternCondition[] = new Stmt\If_(
                new Expr\FuncCall(new Name('preg_match'), [
                    new Arg(new Scalar\String_('/' . str_replace('/', '\/', (string) $pattern) . '/')),
                    new Arg(new Expr\Cast\String_($loopKeyVar)),
                ]),
                [
                    'stmts' => array_merge($normalizationStatements, [
                        new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($dataVariable, $loopKeyVar), $outputVar)),
                    ]),
                ]
            );
        }

        if (\count($patternCondition) > 0) {
            // Extension-container models iterate over their additional properties only: defined
            // properties are already normalized above through their public properties.
            return [new Stmt\Foreach_(new Expr\MethodCall($objectVariable, 'additionalPropertyEntries'), $loopValueVar, [
                'keyVar' => $loopKeyVar,
                'stmts' => $patternCondition,
            ])];
        }

        return [];
    }

    /**
     * Create a method to say that hasCacheableSupportsMethod is supported.
     */
    protected function createHasCacheableSupportsMethod(): Stmt\ClassMethod
    {
        return new Stmt\ClassMethod('hasCacheableSupportsMethod', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Identifier('bool'),
            'stmts' => [
                new Stmt\Return_(new Expr\ConstFetch(new Name('true'))),
            ],
        ]);
    }

    protected function normalizeMethodStatements(Expr\Variable $dataVariable, ClassGuess $classGuess, Context $context): array
    {
        return [
            new Stmt\Expression(new Expr\Assign($dataVariable, new Expr\Array_())),
        ];
    }
}
