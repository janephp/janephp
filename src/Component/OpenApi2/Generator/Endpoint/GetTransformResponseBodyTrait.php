<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\CheckNullableTrait;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\FileSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\Response;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\DefaultResponseTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\ResponseDocTypesTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\UnmatchedResponseStatementTrait;
use Jane\Component\OpenApiCommon\Generator\ExceptionGenerator;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Guesser\Guess\ParentClass;
use Jane\Component\OpenApiCommon\Naming\XNamespaceResolver;
use Jane\Component\OpenApiCommon\Registry\Registry;
use PhpParser\Comment\Doc;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use Symfony\Component\Serializer\SerializerInterface;

trait GetTransformResponseBodyTrait
{
    use CheckNullableTrait;
    use DefaultResponseTrait;
    use MediaTypesTrait;
    use ResponseDocTypesTrait;
    use UnmatchedResponseStatementTrait;

    /**
     * False once a success response of the operation being generated parses
     * to something a lazy ghost proxy of its model class cannot hold: an enum
     * case or a subclass picked by a discriminator.
     */
    private bool $ghostableResponseBody = true;

    /**
     * @return array{Stmt\ClassMethod, string[], string[], bool} The method, its return types, its throw types, and whether its
     *                                                           success responses can be held by a lazy ghost proxy of their model
     */
    public function getTransformResponseBody(OperationGuess $operation, string $endpointName, GuessClass $guessClass, ExceptionGenerator $exceptionGenerator, Context $context): array
    {
        $this->ghostableResponseBody = true;

        $outputStatements = [
            new Stmt\Expression(new Expr\Assign(new Expr\Variable('status'), new Expr\MethodCall(new Expr\Variable('response'), 'getStatusCode'))),
            new Stmt\Expression(new Expr\Assign(new Expr\Variable('body'), new Expr\MethodCall(new Expr\Variable('response'), 'getContent', [new Arg(new Expr\ConstFetch(new Name('false')))]))),
        ];

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $outputTypes = $registry->getThrowUnexpectedStatusCode() ? [] : ['null'];
        $throwTypes = [];

        $openApi = $context->getCurrentSchema()->getParsed();
        $produces = $this->effectiveProduces($openApi instanceof OpenApi ? $openApi : null, $operation);

        if ($operation->getOperation()->responses ?? null) {
            // Only status codes and `default` are responses (an `x-` key is an extension). The
            // `default` response matches any other status: it comes last, wherever it is declared.
            $responses = [];
            $defaultResponse = null;
            foreach ($operation->getOperation()->responses ?? null as $status => $response) {
                $status = (string) $status;
                if ('default' === $status) {
                    $defaultResponse = $response;
                } elseif (1 === preg_match('/^\d{3}$/', $status)) {
                    $responses[$status] = $response;
                }
            }
            if (null !== $defaultResponse) {
                $responses['default'] = $defaultResponse;
            }

            foreach ($responses as $status => $response) {
                $status = (string) $status;
                $reference = $operation->getReference() . '/responses/' . $status;

                if ($response instanceof Reference) {
                    [$reference, $response] = $guessClass->resolve($response, Response::class);
                }

                if (!$response instanceof Response) {
                    continue;
                }

                $createStatements = fn (): array => $this->createResponseDenormalizationStatement(
                    $endpointName,
                    $status,
                    $response->schema ?? null,
                    $context,
                    $reference,
                    ($response->description ?? null) ?? '',
                    $produces
                );
                [$outputType, $throwType, $ifStatus] = $createStatements();

                if ('default' === $status) {
                    // The `default` response covers the statuses no other response declares: a
                    // 2xx one returns its value, any other one throws the `default` exception.
                    $errorStatements = [];

                    if ($registry->getGenerateErrorExceptions()) {
                        [, $throwType, $errorStatements] = $this->generateDefaultErrorStatements($createStatements);
                    }

                    $ifStatus = [$this->createDefaultResponseStatement($ifStatus, $errorStatements)];
                }

                if (null !== $outputType || null !== $throwType) {
                    if (null !== $outputType) {
                        $outputTypes = self::uniqueDocTypes([...$outputTypes, $outputType]);
                    }

                    if (null !== $throwType && !\in_array($throwType, $throwTypes, true)) {
                        $throwTypes[] = $throwType;
                    }

                    $outputStatements = array_merge($outputStatements, $ifStatus);
                }
            }
        }

        if ($registry->getThrowUnexpectedStatusCode()) {
            $exceptionGenerator->createBaseExceptions($context);

            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\BadResponseException';
            $closedStatements = $this->appendUnmatchedResponseStatement($outputStatements, new Stmt\Expression(new Expr\Throw_(
                new Expr\New_(
                    new Name($throwType),
                    [
                        new Arg(new Expr\Variable('status')),
                        new Arg(new Expr\Variable('body')),
                        new Arg(new Expr\Variable('response')),
                    ]
                )
            )));
            if (\count($closedStatements) > \count($outputStatements)) {
                $throwTypes[] = $throwType;
            }
            $outputStatements = $closedStatements;
        } else {
            $outputStatements = $this->appendUnmatchedResponseStatement($outputStatements, new Stmt\Return_(new Expr\ConstFetch(new Name('null'))));
        }

        $returnDoc = implode('', array_map(function ($value) {
            return ' * @throws ' . $value . "\n";
        }, $throwTypes))
            . " *\n"
            // No declared response yields a value (every one throws): fall
            // back to the `mixed` of the abstract method, like the client
            // method does.
            . ' * @return ' . ([] === $outputTypes ? 'mixed' : implode('|', $outputTypes));

        return [new Stmt\ClassMethod('transformResponseBody', [
            'flags' => Modifiers::PROTECTED,
            'params' => [
                new Node\Param(new Expr\Variable('response'), null, new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface')),
                new Node\Param(new Expr\Variable('serializer'), null, new Name\FullyQualified(SerializerInterface::class)),
                new Node\Param(new Expr\Variable('contentType'), new Expr\ConstFetch(new Name('null')), new Node\NullableType(new Name('string'))),
            ],
            'stmts' => $outputStatements,
        ], [
            'comments' => [new Doc(<<<EOD
/**
 * {@inheritdoc}
 *

EOD
                . $returnDoc . "\n"
                . ' */'
            ),
            ], ]), $outputTypes, $throwTypes, $this->ghostableResponseBody];
    }

    /**
     * @param string[] $produces the media types the operation produces
     */
    private function createResponseDenormalizationStatement(string $name, string $status, $schema, Context $context, string $reference, string $description, array $produces = [])
    {
        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $throwsError = $this->statusLowerBound($status) >= 400 && $registry->getGenerateErrorExceptions();
        $isDefaultError = $this->isDefaultErrorPass($status);

        $originalSchema = $schema;
        $array = false;
        $classGuess = $this->guessClass->guessClass($schema, $reference, $registry, $array);
        $listDepth = $array ? 1 : 0;
        $map = false;

        // A list of lists of models, or a map of models.
        if (null === $classGuess) {
            $collection = $this->guessClass->guessCollectionClass($originalSchema, $reference, $registry);

            if (null !== $collection) {
                [$classGuess, $listDepth, $map] = $collection;
                $array = true;
            }
        }

        // guessClass() resolved a reference in $schema.
        $jsonTypes = array_values(array_filter($produces, $this->isJsonMediaType(...)));
        $hasNonJsonType = \count($jsonTypes) < \count($produces);
        $isFile = $schema instanceof FileSchema || ($schema instanceof Schema && 'file' === ($schema->type ?? null));
        $isString = null === $classGuess && $schema instanceof Schema && 'string' === ($schema->type ?? null);

        // A `type: file` response, or a string response of an operation that produces no JSON, is the raw body.
        if ($isFile || ([] !== $produces && [] === $jsonTypes && $isString)) {
            return $this->createRawResponseStatement($name, $status, $context, $description);
        }

        $returnType = 'null';
        $throwType = null;
        $serializeStmt = new Expr\ConstFetch(new Name('null'));
        $class = null;
        $isBareJsonDecode = false;
        $decodeAssociative = false;

        // The denormalizer of an enum gives a case, and the one of a discriminator parent
        // may give a subclass: no lazy ghost proxy of that class can hold the result.
        if ($this->statusLowerBound($status) < 400 && ($classGuess instanceof EnumGuess || ($classGuess instanceof ParentClass && [] !== $classGuess->getChildEntryKeys()))) {
            $this->ghostableResponseBody = false;
        }

        if (null !== $classGuess) {
            $modelClass = $registry->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();
            $class = $modelClass;

            // A list of lists of models gives one `[]` per list, and a map of models one: the
            // array denormalizer keeps the keys of the map.
            if ($array) {
                $class .= str_repeat('[]', max(1, $listDepth));
            }

            $returnType = $map ? 'array<string, \\' . $modelClass . '>' : '\\' . $class;
            $serializeStmt = $this->createDeserializeCall($class);

            // An enum (enums-as-objects) is read from the decoded JSON value, like an enum
            // property of a model: the serializer may have no enum denormalizer.
            if ($classGuess instanceof EnumGuess && !$array) {
                $isBareJsonDecode = true;
                $serializeStmt = new Expr\StaticCall(new Name\FullyQualified($class), 'from', [new Arg(new Expr\Variable('decodedBody'))]);
            }
        } elseif ($schema instanceof Schema) {
            $isBareJsonDecode = true;
            $serializeStmt = new Expr\Variable('decodedBody');
            $returnType = $this->convertResponseType($schema) ?? 'mixed';
            // A map of scalars is an array: a JSON object would decode to a \stdClass.
            $decodeAssociative = str_starts_with($returnType, 'array<string, ');
        }

        // A list response is deserialized through a class-string with an
        // array suffix (e.g. 'Acme\Item[]') that no static analyser maps
        // back to the documented array<array-key, Item> shape: route the
        // call through the runtime helper which validates the value so the
        // return statement stays statically verifiable.
        $returnStmt = null !== $classGuess
            ? ($array
                ? [new Stmt\Return_($this->createDeserializeListCall($class))]
                : [new Stmt\Return_($serializeStmt)])
            : [new Stmt\Return_($serializeStmt)];

        // A non-2xx status reaching `default` may carry any media type, or no body.
        $modelIsOptional = null !== $classGuess && ($hasNonJsonType || $isDefaultError);

        if ($throwsError) {
            $carriesBody = null === $classGuess && ($schema instanceof Schema || $isDefaultError);
            $exceptionName = $this->exceptionGenerator->generate(
                $name,
                $status,
                $context,
                $classGuess,
                $array,
                $class,
                $description,
                $modelIsOptional,
                carriesBody: $carriesBody
            );

            $returnType = null;
            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            // With a model, the exception gets it; without one, the decoded JSON when there is a
            // schema, the raw body for a non-2xx status reaching `default` without one.
            $value = match (true) {
                null !== $classGuess => $serializeStmt,
                $schema instanceof Schema => new Expr\Variable('decodedBody'),
                $carriesBody => new Expr\Variable('body'),
                default => null,
            };
            $returnStmt = [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), null === $value
                ? [new Arg(new Expr\Variable('response'))]
                : [new Arg($value), new Arg(new Expr\Variable('response'))])))];

            // An operation that also produces a media type other than JSON can answer an error with
            // a body that is not JSON, or with none: the exception then gets no model, or the raw
            // body when it has no model at all.
            if ($modelIsOptional || ($carriesBody && $schema instanceof Schema && ($hasNonJsonType || $isDefaultError))) {
                $returnStmt = [
                    new Stmt\If_(
                        new Expr\BinaryOp\BooleanAnd(
                            new Expr\BinaryOp\NotIdentical(new Scalar\String_(''), new Expr\Variable('body')),
                            $this->createJsonContentTypeCondition($jsonTypes)
                        ),
                        ['stmts' => $isBareJsonDecode ? [$this->wrapInMalformedJsonHandling($returnStmt, $decodeAssociative)] : $returnStmt]
                    ),
                    new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [
                        new Arg($modelIsOptional ? new Expr\ConstFetch(new Name('null')) : new Expr\Variable('body')), new Arg(new Expr\Variable('response')),
                    ]))),
                ];
                $isBareJsonDecode = false;
            }
        } elseif ($hasNonJsonType && [] !== $jsonTypes && $isString) {
            // A string response of an operation that produces JSON and another media type: a JSON
            // body is decoded, any other body is returned as is.
            $returnStmt = [
                new Stmt\If_(
                    $this->createJsonContentTypeCondition($jsonTypes),
                    ['stmts' => [$this->wrapInMalformedJsonHandling($returnStmt)]]
                ),
                new Stmt\Return_(new Expr\Variable('body')),
            ];
            $isBareJsonDecode = false;
        }

        if ($isBareJsonDecode) {
            $returnStmt = [$this->wrapInMalformedJsonHandling($returnStmt, $decodeAssociative)];
        }

        if ('default' === $status) {
            return [$returnType, $throwType, $returnStmt];
        }

        return [$returnType, $throwType, [new Stmt\If_(
            new Expr\BinaryOp\Identical(
                new Scalar\LNumber((int) $status),
                new Expr\Variable('status')
            ),
            [
                'stmts' => $returnStmt,
            ]
        )]];
    }

    /**
     * A raw body response: a success returns the body as a string, an error throws its exception
     * with the raw body.
     *
     * @return array{string|null, string|null, Stmt[]}
     */
    private function createRawResponseStatement(string $name, string $status, Context $context, string $description): array
    {
        $returnType = 'string';
        $throwType = null;
        $returnStmt = [new Stmt\Return_(new Expr\Variable('body'))];

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        if ($this->statusLowerBound($status) >= 400 && $registry->getGenerateErrorExceptions()) {
            $exceptionName = $this->exceptionGenerator->generate($name, $status, $context, null, false, null, $description, carriesBody: true);
            $returnType = null;
            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            $returnStmt = [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [
                new Arg(new Expr\Variable('body')),
                new Arg(new Expr\Variable('response')),
            ])))];
        }

        if ('default' === $status) {
            return [$returnType, $throwType, $returnStmt];
        }

        return [$returnType, $throwType, [new Stmt\If_(
            new Expr\BinaryOp\Identical(new Scalar\LNumber((int) $status), new Expr\Variable('status')),
            ['stmts' => $returnStmt]
        )]];
    }

    /**
     * `stripos(strtolower((string) $contentType), 'application/json') !== false || …` for each JSON media type.
     *
     * @param string[] $jsonTypes
     */
    private function createJsonContentTypeCondition(array $jsonTypes): Expr
    {
        $condition = null;
        foreach ($jsonTypes ?: ['json'] as $jsonType) {
            $match = new Expr\BinaryOp\NotIdentical(
                new Expr\FuncCall(new Name('stripos'), [
                    new Arg(new Expr\FuncCall(new Name('strtolower'), [new Arg(new Expr\Cast\String_(new Expr\Variable('contentType')))])),
                    new Arg(new Scalar\String_($jsonType)),
                ]),
                new Expr\ConstFetch(new Name('false'))
            );
            $condition = null === $condition ? $match : new Expr\BinaryOp\BooleanOr($condition, $match);
        }

        return $condition;
    }

    /**
     * Emit `$this->deserializeListResponse($serializer, $body, $type)`:
     * deserializing a list response goes through a class-string with an array
     * suffix (e.g. 'Acme\Item[]') that no static analyser maps back to the
     * documented array<array-key, Item> shape, so the conversion is delegated
     * to the runtime helper which validates the decoded value.
     */
    private function createDeserializeListCall(string $class): Expr\MethodCall
    {
        return $this->createRuntimeDeserializeCall('deserializeListResponse', $class);
    }

    /**
     * Emit `$this->deserializeResponse($serializer, $body, $type)`: the runtime helper turns a
     * malformed JSON body into a MalformedJsonException, like a body decoded with
     * json_decode(), instead of the exception of the serializer.
     */
    private function createDeserializeCall(string $class): Expr\MethodCall
    {
        return $this->createRuntimeDeserializeCall('deserializeResponse', $class);
    }

    private function createRuntimeDeserializeCall(string $method, string $class): Expr\MethodCall
    {
        return new Expr\MethodCall(
            new Expr\Variable('this'),
            $method,
            [
                new Arg(new Expr\Variable('serializer')),
                new Arg(new Expr\Variable('body')),
                new Arg(new Scalar\String_($class)),
                new Arg(new Scalar\String_('json')),
            ]
        );
    }

    /**
     * Raw json_decode() responses must fail loudly on malformed JSON instead
     * of silently returning null: decode with JSON_THROW_ON_ERROR and convert
     * a JsonException into a RuntimeException (after rethrowing the endpoint
     * error exception when one is being built).
     *
     * @param Stmt[] $stmts
     * @param bool   $associative Decode JSON objects into arrays (a map) instead of \stdClass
     */
    private function wrapInMalformedJsonHandling(array $stmts, bool $associative = false): Stmt\TryCatch
    {
        return new Stmt\TryCatch(
            array_merge(
                [
                    new Stmt\Expression(new Expr\Assign(
                        new Expr\Variable('decodedBody'),
                        new Expr\FuncCall(new Name('json_decode'), [
                            new Arg(new Expr\Variable('body')),
                            new Arg(new Expr\ConstFetch(new Name($associative ? 'true' : 'false'))),
                            new Arg(new Scalar\LNumber(512)),
                            new Arg(new Expr\ConstFetch(new Name('JSON_THROW_ON_ERROR'))),
                        ])
                    )),
                ],
                $stmts
            ),
            [
                new Stmt\Catch_(
                    [new Name('\\JsonException')],
                    new Expr\Variable('jsonException'),
                    [
                        new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name\FullyQualified(MalformedJsonException::class), [
                            new Arg(new Scalar\String_('Malformed JSON response body.')),
                            new Arg(new Expr\ConstFetch(new Name('0'))),
                            new Arg(new Expr\Variable('jsonException')),
                        ]))),
                    ]
                ),
            ]
        );
    }

    /**
     * The docblock type of the decoded JSON of a schema without a model, or null when the
     * schema does not tell (the value can be anything).
     *
     * A `number` decodes to an int or a float (`2` and `2.5`), an object to a \stdClass, and a
     * map of scalars (decoded as an associative array) to `array<string, T>`. `x-nullable: true`
     * adds `|null`.
     *
     * The schema model only assigns the keywords the document declares, so
     * every keyword it leaves out stays uninitialized: each one is read
     * through the same `?? null` guard as the OpenAPI 3.x counterpart.
     */
    private function convertResponseType(Schema $schema): ?string
    {
        $type = $schema->type ?? null;
        $enum = $schema->enum ?? null;

        if (null === $type && null !== $enum && \count($enum) > 0) {
            $type = 'string';
        }

        $docType = match ($type) {
            'object' => $this->convertMapType($schema) ?? '\stdClass',
            default => self::scalarDocType($type),
        };

        return null === $docType ? null : $docType . ($this->isNullable($schema) ? '|null' : '');
    }

    /**
     * `array<string, T>` for an object schema whose only keyword is an `additionalProperties`
     * schema of a scalar type, or null.
     */
    private function convertMapType(Schema $schema): ?string
    {
        $values = $schema->additionalProperties ?? null;

        if (!$values instanceof Schema || [] !== (array) (($schema->properties ?? null) ?? [])) {
            return null;
        }

        $valueType = 'array' === ($values->type ?? null) ? null : self::scalarDocType($values->type ?? null);

        return null === $valueType ? null : 'array<string, ' . $valueType . ($this->isNullable($values) ? '|null' : '') . '>';
    }
}
