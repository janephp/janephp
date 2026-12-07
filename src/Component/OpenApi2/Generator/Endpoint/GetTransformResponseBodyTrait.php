<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\FileSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\Response;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\UnmatchedResponseStatementTrait;
use Jane\Component\OpenApiCommon\Generator\ExceptionGenerator;
use Jane\Component\OpenApiCommon\Generator\Traits\OpenApiNumberTypeResolverTrait;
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
    use MediaTypesTrait;
    use OpenApiNumberTypeResolverTrait;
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

                [$outputType, $throwType, $ifStatus] = $this->createResponseDenormalizationStatement(
                    $endpointName,
                    $status,
                    $response->schema ?? null,
                    $context,
                    $reference,
                    ($response->description ?? null) ?? '',
                    $produces
                );

                if (null !== $outputType || null !== $throwType) {
                    if (null !== $outputType && !\in_array($outputType, $outputTypes, true)) {
                        $outputTypes[] = $outputType;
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
        $array = false;
        $classGuess = $this->guessClass->guessClass($schema, $reference, $context->getRegistry(), $array);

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

        // The denormalizer of an enum gives a case, and the one of a discriminator parent
        // may give a subclass: no lazy ghost proxy of that class can hold the result.
        if ((int) $status < 400 && ($classGuess instanceof EnumGuess || ($classGuess instanceof ParentClass && [] !== $classGuess->getChildEntryKeys()))) {
            $this->ghostableResponseBody = false;
        }

        if (null !== $classGuess) {
            $class = $context->getRegistry()->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();

            if ($array) {
                $class .= '[]';
            }

            $returnType = '\\' . $class;
            $serializeStmt = new Expr\MethodCall(
                new Expr\Variable('serializer'),
                'deserialize',
                [
                    new Arg(new Expr\Variable('body')),
                    new Arg(new Scalar\String_($class)),
                    new Arg(new Scalar\String_('json')),
                ]
            );

            // An enum (enums-as-objects) is read from the decoded JSON value, like an enum
            // property of a model: the serializer may have no enum denormalizer.
            if ($classGuess instanceof EnumGuess && !$array) {
                $isBareJsonDecode = true;
                $serializeStmt = new Expr\StaticCall(new Name\FullyQualified($class), 'from', [new Arg(new Expr\Variable('decodedBody'))]);
            }
        } elseif ($schema instanceof Schema) {
            $isBareJsonDecode = true;
            $serializeStmt = new Expr\Variable('decodedBody');

            $scalarReturnType = $this->convertResponseType($schema);

            if (null !== $scalarReturnType) {
                $returnType = $scalarReturnType;
            }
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

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $modelIsOptional = null !== $classGuess && $hasNonJsonType;

        if ((int) $status >= 400 && $registry->getGenerateErrorExceptions()) {
            $exceptionName = $this->exceptionGenerator->generate(
                $name,
                (int) $status,
                $context,
                $classGuess,
                $array,
                $class,
                $description,
                $modelIsOptional
            );

            $returnType = null;
            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            $returnStmt = [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), $classGuess ? [
                new Arg($serializeStmt), new Arg(new Expr\Variable('response')),
            ] : [new Arg(new Expr\Variable('response'))])))];

            // An operation that also produces a media type other than JSON can answer an error with
            // a body that is not JSON, or with none: the exception then gets no model.
            if ($modelIsOptional) {
                $returnStmt = [
                    new Stmt\If_(
                        new Expr\BinaryOp\BooleanAnd(
                            new Expr\BinaryOp\NotIdentical(new Scalar\String_(''), new Expr\Variable('body')),
                            $this->createJsonContentTypeCondition($jsonTypes)
                        ),
                        ['stmts' => $isBareJsonDecode ? [$this->wrapInMalformedJsonHandling($returnStmt)] : $returnStmt]
                    ),
                    new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [
                        new Arg(new Expr\ConstFetch(new Name('null'))), new Arg(new Expr\Variable('response')),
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
            $returnStmt = [$this->wrapInMalformedJsonHandling($returnStmt)];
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
     * without a model.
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
        if ((int) $status >= 400 && $registry->getGenerateErrorExceptions()) {
            $exceptionName = $this->exceptionGenerator->generate($name, (int) $status, $context, null, false, null, $description);
            $returnType = null;
            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            $returnStmt = [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [new Arg(new Expr\Variable('response'))])))];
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
        return new Expr\MethodCall(
            new Expr\Variable('this'),
            'deserializeListResponse',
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
     */
    private function wrapInMalformedJsonHandling(array $stmts): Stmt\TryCatch
    {
        return new Stmt\TryCatch(
            array_merge(
                [
                    new Stmt\Expression(new Expr\Assign(
                        new Expr\Variable('decodedBody'),
                        new Expr\FuncCall(new Name('json_decode'), [
                            new Arg(new Expr\Variable('body')),
                            new Arg(new Expr\ConstFetch(new Name('false'))),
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

        return match ($type) {
            'string' => 'string',
            'number' => $this->isNumberFloat(
                $schema->format ?? null,
                $schema->default ?? null,
                $schema->minimum ?? null,
                $schema->maximum ?? null,
                $schema->multipleOf ?? null,
                $enum
            ) ? 'float' : 'int',
            'boolean' => 'bool',
            'integer' => 'int',
            'array' => 'array',
            default => null,
        };
    }
}
