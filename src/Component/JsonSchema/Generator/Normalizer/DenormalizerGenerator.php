<?php

namespace Jane\Component\JsonSchema\Generator\Normalizer;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\CheckNullableTrait;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;

trait DenormalizerGenerator
{
    use CheckNullableTrait;

    /**
     * The naming service.
     */
    abstract protected function getNaming(): Naming;

    /**
     * Create a method to check if denormalization is supported.
     *
     * @param string $modelFqdn Fully Qualified name of the model class denormalized
     */
    protected function createSupportsDenormalizationMethod(string $modelFqdn): Stmt\ClassMethod
    {
        return new Stmt\ClassMethod('supportsDenormalization', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Identifier('bool'),
            'params' => [
                new Param(new Expr\Variable('data'), type: new Identifier('mixed')),
                new Param(new Expr\Variable('type'), type: new Identifier('string')),
                new Param(
                    new Expr\Variable('format'),
                    new Expr\ConstFetch(new Name('null')),
                    new Identifier('?string')
                ),
                new Param(new Expr\Variable('context'), new Expr\Array_(), new Identifier('array')),
            ],
            'stmts' => [new Stmt\Return_(new Expr\BinaryOp\Identical(
                new Expr\Variable('type'),
                new Expr\ClassConstFetch(new Name\FullyQualified($modelFqdn), new Identifier('class'))
            ))],
        ]);
    }

    protected function createDenormalizeMethod(string $modelFqdn, Context $context, ClassGuess $classGuess): Stmt\ClassMethod
    {
        $context->refreshScope();
        $objectVariable = new Expr\Variable('object');
        $dataVariable = new Expr\Variable('data');
        $statements = [];

        $statements[] = new Stmt\Expression(new Expr\Assign(
            $objectVariable,
            new Expr\New_(new Name\FullyQualified($modelFqdn)),
        ));

        $validates = false !== $this->validation && $this->validation->validatesDenormalization();

        // A payload that is not an object is validated too: null or a scalar where a model is expected
        // is reported, instead of silently becoming an empty model.
        $statements[] = new Stmt\If_(new Expr\BinaryOp\BooleanOr(new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('null')), $dataVariable), new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('false')), new Expr\FuncCall(new Name('\is_array'), [new Arg($dataVariable)]))), [
            'stmts' => [
                ...($validates ? [$this->createValidationStatement($context, $classGuess, $dataVariable)] : []),
                ...$this->createNonObjectPayloadStatements($modelFqdn, $classGuess, $dataVariable, $objectVariable),
            ],
        ]);

        if ($this->useReference) {
            array_push($statements, ...$this->createReferenceReturnStatements($dataVariable));
        }

        $denormalizeMethodStatements = $this->denormalizeMethodStatements($classGuess, $context);
        if (\count($denormalizeMethodStatements) > 0) {
            array_push($statements, ...$denormalizeMethodStatements);
        }

        // Before the casts: an integer sent for a boolean must be refused, not cast to true.
        if ($validates) {
            $statements[] = $this->createValidationStatement($context, $classGuess, $dataVariable);
        }

        foreach ([
            Type::TYPE_FLOAT => static fn (Expr $element): Stmt\Expression => new Stmt\Expression(new Expr\Assign($element, new Expr\Cast\Double($element, ['kind' => Expr\Cast\Double::KIND_FLOAT]))),
            Type::TYPE_BOOLEAN => static fn (Expr $element): Stmt\Expression => new Stmt\Expression(new Expr\Assign($element, new Expr\Cast\Bool_($element))),
        ] as $typeName => $cast) {
            $statements = array_merge($statements, $this->createScalarCastStatements($classGuess, $dataVariable, $typeName, $cast));
        }

        $propertyStatements = array_merge(
            $this->createPropertyDenormalizationStatements($classGuess, $context, $objectVariable, $dataVariable, $validates),
            $this->createPatternPropertiesDenormalizationStatements($classGuess, $context, $objectVariable, $dataVariable, $validates),
        );

        if ($validates && NestedValidation::usesContext($propertyStatements)) {
            $statements[] = NestedValidation::createContextStatement();
        }

        if ($validates && NestedValidation::usesContext($propertyStatements, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE)) {
            $statements[] = NestedValidation::createOwnValidationContextStatement();
        }

        $statements = array_merge($statements, $propertyStatements);
        $statements[] = new Stmt\Return_($objectVariable);

        return new Stmt\ClassMethod('denormalize', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Identifier('mixed'),
            'params' => [
                new Param($dataVariable, type: new Identifier('mixed')),
                new Param(new Expr\Variable('type'), type: new Identifier('string')),
                new Param(new Expr\Variable('format'), new Expr\ConstFetch(new Name('null')), new Identifier('?string')),
                new Param(new Expr\Variable('context'), new Expr\Array_(), new Identifier('array')),
            ],
            'stmts' => $statements,
        ], [
            'comments' => [],
        ]);
    }

    /**
     * What a payload that is not an object gives: null for a nullable model (`null` in its type, `nullable: true` or
     * `x-nullable: true`: a nullable body, array item or property holding null), a NotNormalizableValueException for a
     * scalar where the schema only accepts an object, and an empty model otherwise.
     *
     * @return Stmt[]
     */
    private function createNonObjectPayloadStatements(string $modelFqdn, ClassGuess $classGuess, Expr\Variable $dataVariable, Expr\Variable $objectVariable): array
    {
        $schema = $classGuess->getObject();
        // A model that does not accept null still gives an empty model for null: an API sending null for such a
        // model is lenient, and the validation reports it.
        // if (null === $data) { return null; } or { return $object; }
        $nullStatement = new Stmt\If_(new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('null')), $dataVariable), [
            'stmts' => [new Stmt\Return_($this->isNullable($schema) ? new Expr\ConstFetch(new Name('null')) : $objectVariable)],
        ]);

        if (!self::schemaOnlyAcceptsObjects($schema)) {
            return $this->isNullable($schema) ? [$nullStatement, new Stmt\Return_($objectVariable)] : [new Stmt\Return_($objectVariable)];
        }

        // Past null, only a scalar is left
        return [$nullStatement, new Stmt\Expression(new Expr\Throw_(new Expr\StaticCall(new Name\FullyQualified(NotNormalizableValueException::class), 'createForUnexpectedDataType', [
            new Arg(new Expr\FuncCall(new Name('\sprintf'), [
                new Arg(new Scalar\String_('The data should be an object to be denormalized into "%s", "%s" given.')),
                new Arg(new Expr\ClassConstFetch(new Name\FullyQualified(ltrim($modelFqdn, '\\')), new Identifier('class'))),
                new Arg(new Expr\FuncCall(new Name('\get_debug_type'), [new Arg($dataVariable)])),
            ])),
            new Arg($dataVariable),
            new Arg(new Expr\Array_([new Node\ArrayItem(new Scalar\String_('array'))], ['kind' => Expr\Array_::KIND_SHORT])),
            new Arg(new Expr\BinaryOp\Coalesce(new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('deserialization_path')), new Expr\ConstFetch(new Name('null')))),
        ])))];
    }

    /**
     * Whether the schema of a model refuses any scalar: its type is only "object", or "object" and "null".
     */
    private static function schemaOnlyAcceptsObjects(?object $schema): bool
    {
        if (null === $schema || !property_exists($schema, 'type')) {
            return false;
        }

        $type = $schema->type ?? null;

        if (\is_array($type)) {
            return \in_array('object', $type, true) && [] === array_diff($type, ['object', 'null']);
        }

        return 'object' === $type;
    }

    /**
     * Return early with a lazily-resolved Reference only when $ref is not
     * accompanied by structural schema keywords (allowed since JSON Schema
     * 2020-12); same for $recursiveRef.
     *
     * @return Stmt[]
     */
    private function createReferenceReturnStatements(Expr\Variable $dataVariable): array
    {
        // Only a document carries references, denormalized with its origin: a "$ref" key in
        // runtime data (a MongoDB DBRef, …) is data
        $documentOriginCondition = new Expr\Isset_([new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('document-origin'))]);
        $referenceCondition = static fn (string $keyword): Expr => new Expr\BinaryOp\BooleanAnd(
            new Expr\BinaryOp\BooleanAnd(
                new Expr\Isset_([new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($keyword))]),
                new Expr\FuncCall(new Name\FullyQualified('is_string'), [new Arg(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($keyword)))])
            ),
            $documentOriginCondition
        );
        $refIssetCondition = $referenceCondition('$ref');
        $recursiveRefIssetCondition = $referenceCondition('$recursiveRef');
        $noTypeCondition = new Expr\BooleanNot(new Expr\Isset_([new Expr\ArrayDimFetch($dataVariable, new Scalar\String_('type'))]));
        $noPropertiesCondition = new Expr\BooleanNot(new Expr\Isset_([new Expr\ArrayDimFetch($dataVariable, new Scalar\String_('properties'))]));
        $noAllOfCondition = new Expr\BooleanNot(new Expr\Isset_([new Expr\ArrayDimFetch($dataVariable, new Scalar\String_('allOf'))]));

        return [
            new Stmt\If_(
                new Expr\BinaryOp\BooleanAnd(
                    new Expr\BinaryOp\BooleanAnd(
                        new Expr\BinaryOp\BooleanAnd($refIssetCondition, $noTypeCondition),
                        $noPropertiesCondition
                    ),
                    $noAllOfCondition
                ),
                [
                    'stmts' => [
                        new Stmt\Return_(new Expr\New_(new Name('Reference'), [
                            new Arg(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_('$ref'))),
                            new Arg(new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('document-origin'))),
                        ])),
                    ],
                ]
            ),
            new Stmt\If_(
                $recursiveRefIssetCondition,
                [
                    'stmts' => [
                        new Stmt\Return_(new Expr\New_(new Name('Reference'), [
                            new Arg(new Expr\ArrayDimFetch($dataVariable, new Scalar\String_('$recursiveRef'))),
                            new Arg(new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('document-origin'))),
                        ])),
                    ],
                ]
            ),
        ];
    }

    /**
     * Coerce integer payloads of float / boolean typed properties before
     * denormalization, mirroring the lenient behavior of JSON decoding.
     *
     * @param callable(Expr): Expr $cast
     *
     * @return Stmt[]
     */
    /**
     * @param callable(Expr): Stmt\Expression $cast
     *
     * @return Stmt[]
     */
    private function createScalarCastStatements(ClassGuess $classGuess, Expr\Variable $dataVariable, string $typeName, callable $cast): array
    {
        $statements = [];

        foreach ($classGuess->getProperties() as $property) {
            if ($typeName !== $property->getType()->getName()) {
                continue;
            }
            $baseCondition = new Expr\FuncCall(new Name('\array_key_exists'), [
                new Arg(new Scalar\String_($property->getName())),
                new Arg($dataVariable),
            ]);
            $arrayElement = new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($property->getName()));
            $intCondition = new Expr\FuncCall(new Name('\is_int'), [$arrayElement]);
            $condition = new Expr\BinaryOp\BooleanAnd($baseCondition, $intCondition);
            $statements[] = new Stmt\If_($condition, ['stmts' => [$cast($arrayElement)]]);
        }

        return $statements;
    }

    private function createValidationStatement(Context $context, ClassGuess $classGuess, Expr\Variable $dataVariable): Stmt\If_
    {
        $schema = $context->getCurrentSchema();
        $contextVariable = new Expr\Variable('context');
        $constraintFqdn = $this->naming->getValidatorNamespace($schema->getNamespace(), $classGuess->getSubNamespace()) . '\\' . $this->naming->getConstraintName($classGuess->getName());

        return new Stmt\If_(new Expr\BooleanNot(new Expr\BinaryOp\Coalesce(new Expr\ArrayDimFetch($contextVariable, new Scalar\String_('skip_validation')), new Expr\ConstFetch(new Name('false')))), ['stmts' => [
            new Stmt\Expression(new Expr\MethodCall(new Expr\Variable('this'), 'validate', [
                new Arg($dataVariable), new Arg(new Expr\MethodCall(new Expr\Variable('this'), 'getValidationConstraint', [
                    new Arg(new Expr\ClassConstFetch(new Name\FullyQualified($constraintFqdn), 'class')),
                    new Arg(new Expr\ArrowFunction([
                        'static' => true,
                        'expr' => new Expr\New_(new Name\FullyQualified($constraintFqdn)),
                    ])),
                ])),
            ])),
        ]]);
    }

    /**
     * Denormalize each declared property and set it on the object.
     *
     * @return Stmt[]
     */
    private function createPropertyDenormalizationStatements(ClassGuess $classGuess, Context $context, Expr\Variable $objectVariable, Expr\Variable $dataVariable, bool $validates = false): array
    {
        $statements = [];
        $unset = \count($classGuess->getExtensionsType()) > 0;
        $covered = $validates ? NestedValidation::getCoveredProperties($classGuess, $context->getRegistry()) : [];

        foreach ($classGuess->getProperties() as $property) {
            $propertyVar = new Expr\ArrayDimFetch($dataVariable, new Scalar\String_($property->getName()));
            list($denormalizationStatements, $outputVar) = $property->getType()->createDenormalizationStatement($context, $propertyVar);

            if (isset($covered[$property->getName()])) {
                [$denormalizationStatements, $outputVar] = NestedValidation::useContext($denormalizationStatements, $outputVar);
            } elseif ($validates) {
                [$denormalizationStatements, $outputVar] = NestedValidation::useContext($denormalizationStatements, $outputVar, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE);
            }

            $baseCondition = new Expr\FuncCall(new Name('\array_key_exists'), [
                new Arg(new Scalar\String_($property->getName())),
                new Arg($dataVariable),
            ]);
            $fullCondition = $baseCondition;

            $mutatorStmt = array_merge($denormalizationStatements, [
                new Stmt\Expression(new Expr\Assign(
                    new Expr\PropertyFetch($objectVariable, $property->getPhpName()),
                    $outputVar,
                )),
            ], $unset ? [new Stmt\Unset_([$propertyVar])] : []);

            if ($property->acceptsNull($context->isStrict())) {
                $fullCondition = new Expr\BinaryOp\BooleanAnd(
                    $baseCondition,
                    new Expr\BinaryOp\NotIdentical(
                        $propertyVar,
                        new Expr\ConstFetch(new Name('null'))
                    )
                );
            }

            $statements[] = new Stmt\If_($fullCondition, [
                'stmts' => $mutatorStmt,
            ]);

            if ($property->acceptsNull($context->isStrict())) {
                // Reached only when the "if" above did not match, i.e. the key
                // is absent or the value is null: "null === $data[$property]"
                // is implied by the guard combination and re-checking the key
                // with the value condition is statically redundant. Testing
                // the key alone keeps null assignment limited to present keys.
                $statements[] = new Stmt\ElseIf_($baseCondition, [
                    new Stmt\Expression(new Expr\Assign(
                        new Expr\PropertyFetch($objectVariable, $property->getPhpName()),
                        new Expr\ConstFetch(new Name('null')),
                    )),
                    ...($unset ? [new Stmt\Unset_([$propertyVar])] : []),
                ]);
            }
        }

        return $statements;
    }

    /**
     * Fold additional / pattern matched properties into the object, iterating
     * the raw payload once when any pattern applies.
     *
     * @return Stmt[]
     */
    private function createPatternPropertiesDenormalizationStatements(ClassGuess $classGuess, Context $context, Expr\Variable $objectVariable, Expr\Variable $dataVariable, bool $validates = false): array
    {
        $patternCondition = [];
        $loopKeyVar = new Expr\Variable($context->getUniqueVariableName('key'));
        $loopValueVar = new Expr\Variable($context->getUniqueVariableName('value'));

        foreach ($classGuess->getExtensionsType() as $pattern => $type) {
            list($denormalizationStatements, $outputVar) = $type->createDenormalizationStatement($context, $loopValueVar);

            if ($validates && NestedValidation::isExtensionCovered($classGuess, $context->getRegistry(), (string) $pattern)) {
                [$denormalizationStatements, $outputVar] = NestedValidation::useContext($denormalizationStatements, $outputVar);
            } elseif ($validates) {
                [$denormalizationStatements, $outputVar] = NestedValidation::useContext($denormalizationStatements, $outputVar, NestedValidation::OWN_VALIDATION_CONTEXT_VARIABLE);
            }

            $patternCondition[] = new Stmt\If_(
                new Expr\FuncCall(new Name('preg_match'), [
                    new Arg(new Scalar\String_('/' . str_replace('/', '\/', (string) $pattern) . '/')),
                    new Arg(new Expr\Cast\String_($loopKeyVar)),
                ]),
                [
                    'stmts' => array_merge($denormalizationStatements, [
                        new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($objectVariable, $loopKeyVar), $outputVar)),
                    ]),
                ]
            );
        }

        if (\count($patternCondition) > 0) {
            return [new Stmt\Foreach_($dataVariable, $loopValueVar, [
                'keyVar' => $loopKeyVar,
                'stmts' => $patternCondition,
            ])];
        }

        return [];
    }

    protected function denormalizeMethodStatements(ClassGuess $classGuess, Context $context): array
    {
        return [];
    }
}
