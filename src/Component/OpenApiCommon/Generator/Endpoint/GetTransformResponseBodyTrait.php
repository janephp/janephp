<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\CheckNullableTrait;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApiCommon\Generator\ContentType;
use Jane\Component\OpenApiCommon\Generator\ExceptionGenerator;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\JsonBodyContentGenerator;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Guesser\Guess\ParentClass;
use Jane\Component\OpenApiCommon\Guesser\GuessClass;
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
    use ResponseDocTypesTrait;
    use UnmatchedResponseStatementTrait;

    /**
     * False once a success response of the operation being generated parses
     * to something a lazy ghost proxy of its model class cannot hold: an enum
     * case, a subclass picked by a discriminator, or the branch picked by a
     * union dispatch (another model or the decoded JSON).
     */
    private bool $ghostableResponseBody = true;

    /**
     * The version specific schema model class (e.g. OpenApi3 Schema or the
     * JSON Schema based OpenApi31 Schema).
     */
    abstract protected function schemaClassName(): string;

    /**
     * The version specific Response model class.
     */
    abstract protected function responseClassName(): string;

    /**
     * The version specific Response normalizer class.
     */
    abstract protected function responseNormalizerClassName(): string;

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

        if ($operation->getOperation()->responses ?? null) {
            $responses = $operation->getOperation()->responses ?? null;
            $statuses = array_keys(iterator_to_array($responses));
            usort($statuses, fn (int|string $a, int|string $b): int => (int) $this->isStatusCodeRange($a) <=> (int) $this->isStatusCodeRange($b));

            foreach ($statuses as $status) {
                if ('default' === $status) {
                    continue;
                }
                $response = $responses[$status];
                if (null === $response) {
                    continue;
                }
                $reference = $operation->getReference() . '/responses/' . $status;

                if ($response instanceof Reference) {
                    [$reference, $response] = $guessClass->resolve($response, $this->responseClassName());
                }
                if (\is_array($response)) {
                    $normalizer = new ($this->responseNormalizerClassName())();
                    $normalizer->setDenormalizer($this->denormalizer);
                    $response = $normalizer->denormalize(
                        $response,
                        $this->responseClassName(),
                        'json',
                        ['document-origin' => $context->getCurrentSchema()->getOrigin()]
                    );

                    if ($response instanceof Reference) {
                        [$reference, $response] = $guessClass->resolve($response, $this->responseClassName());
                    }
                }

                /* @var $response */
                [$newOutputTypes, $newThrowTypes, $ifStatements] = $this->createResponseDenormalizationStatement(
                    $endpointName,
                    $status,
                    $response,
                    $context,
                    $reference,
                    ($response->description ?? null) ?? '',
                    $guessClass,
                    $exceptionGenerator
                );

                $outputTypes = array_merge($outputTypes, $newOutputTypes);
                $throwTypes = array_merge($throwTypes, $newThrowTypes);
                $outputStatements = array_merge($outputStatements, $ifStatements);
            }

            $defaultResponses = ($operation->getOperation()->responses ?? null);
            if (($defaultResponses->default ?? null) !== null) {
                $response = $defaultResponses->default;
                $reference = $operation->getReference() . '/responses/default';

                if ($response instanceof Reference) {
                    [$reference, $response] = $guessClass->resolve($response, $this->responseClassName());
                }

                if (\is_array($response)) {
                    $normalizer = new ($this->responseNormalizerClassName())();
                    $normalizer->setDenormalizer($this->denormalizer);
                    $response = $normalizer->denormalize(
                        $response,
                        $this->responseClassName(),
                        'json',
                        ['document-origin' => $context->getCurrentSchema()->getOrigin()]
                    );

                    if ($response instanceof Reference) {
                        [$reference, $response] = $guessClass->resolve($response, $this->responseClassName());
                    }
                }

                // The `default` response covers the statuses no other response declares: a 2xx one
                // returns its value, any other one throws the `default` exception of the operation.
                /* @var $response */
                $createStatements = fn (): array => $this->createResponseDenormalizationStatement(
                    $endpointName,
                    'default',
                    $response,
                    $context,
                    $reference,
                    ($response->description ?? null) ?? '',
                    $guessClass,
                    $exceptionGenerator
                );
                [$newOutputTypes, $newThrowTypes, $successStatements] = $createStatements();
                $outputTypes = array_merge($outputTypes, $newOutputTypes);
                $throwTypes = array_merge($throwTypes, $newThrowTypes);
                $errorStatements = [];

                if ($registry->getGenerateErrorExceptions()) {
                    [, $newThrowTypes, $errorStatements] = $this->generateDefaultErrorStatements($createStatements);
                    $throwTypes = array_merge($throwTypes, $newThrowTypes);
                }

                $outputStatements[] = $this->createDefaultResponseStatement($successStatements, $errorStatements);
            }

            $outputTypes = self::uniqueDocTypes($outputTypes);
            $throwTypes = array_values(array_unique($throwTypes));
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

        $returnDoc = implode('', array_map(static function ($value) {
            return ' * @throws ' . $value . "\n";
        }, $throwTypes))
            . " *\n"
            // No declared response yields a value (every one throws, or none
            // has a content type the generator deserializes): fall back to
            // the `mixed` of the abstract method, like the client method does.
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

    private function createResponseDenormalizationStatement(string $name, string $status, $response, Context $context, string $reference, string $description, GuessClass $guessClass, ExceptionGenerator $exceptionGenerator): array
    {
        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $throwsError = $this->statusLowerBound($status) >= 400 && $registry->getGenerateErrorExceptions();

        // A non-2xx status reaching the `default` response without content: its exception gets
        // the raw body.
        if (!($response->content ?? null) && $this->isDefaultErrorPass($status)) {
            [$throwType, $throwStatement] = $this->createModellessErrorThrow($exceptionGenerator, $name, $status, $context, $description, false, true);

            return [[], [$throwType], [$throwStatement]];
        }

        // No content response
        if (!($response->content ?? null)) {
            [$returnType, $throwType, $returnStatement] = $this->createContentDenormalizationStatement(
                $name,
                $status,
                null,
                $context,
                $reference,
                $description,
                $guessClass,
                $exceptionGenerator,
                hasContent: false
            );

            $returnTypes = $returnType === null ? [] : [$returnType];
            $throwTypes = $throwType === null ? [] : [$throwType];

            if ('default' === $status) {
                return [$returnTypes, $throwTypes, $returnStatement];
            }

            return [$returnTypes, $throwTypes, [new Stmt\If_(
                $this->createStatusCondition($status),
                [
                    'stmts' => $returnStatement,
                ]
            )]];
        }

        $returnTypes = [];
        $throwTypes = [];
        $statements = [];
        $strtolowerCalls = [];
        $rawBodyContentTypes = [];

        // An error response can have a model for one content type and none for another. Its
        // exception then takes the model as nullable, and a content type without a model passes
        // null. The generator handles the content types one by one, so it looks at all first.
        $withModel = false;
        $withoutModel = false;
        $withRawContentType = false;
        foreach (($response->content ?? null ?? []) as $contentType => $content) {
            if (null === $this->contentFormat(ContentType::withoutParameters($contentType))) {
                $withRawContentType = true;

                continue;
            }

            $contentSchema = $content->schema ?? null;
            if (null === $this->guessContentClass($status, $contentSchema, $reference . '/content/' . $contentType . '/schema', $context, $guessClass)) {
                $withoutModel = true;
            } else {
                $withModel = true;
            }
        }

        // The exception of an error response takes the model when a content type has one: as
        // nullable when another content type has none, or when a non-2xx status reaching the
        // `default` response may carry any content type. Without any model, it takes the body:
        // the decoded JSON, or the raw body of another content type.
        $modelIsOptional = $withModel && ($withoutModel || $withRawContentType || $this->isDefaultErrorPass($status));
        $errorCarriesBody = $throwsError && !$withModel;

        foreach (($response->content ?? null ?? []) as $contentType => $content) {
            $baseContentType = ContentType::withoutParameters($contentType);
            $format = $this->contentFormat($baseContentType);

            if (null === $format) {
                // A content type that is not JSON or form data (a PDF, a CSV, a
                // wildcard such as application/*...) returns the raw body for a
                // success response, and throws the exception of an error one.
                // The branches are appended after the JSON and form ones so a
                // wildcard never shadows them, the most specific content types
                // first. A non-2xx status reaching `default` throws anyway.
                if ($this->isSuccessStatus($status) || ($throwsError && !$this->isDefaultErrorPass($status))) {
                    $rawBodyContentTypes[] = $baseContentType;
                }

                continue;
            }

            [$returnType, $throwType, $returnStatement] = $this->createContentDenormalizationStatement(
                $name,
                $status,
                $content->schema ?? null,
                $context,
                $reference . '/content/' . $contentType . '/schema',
                $description,
                $guessClass,
                $exceptionGenerator,
                $format,
                $modelIsOptional,
                $errorCarriesBody
            );

            if ($returnType !== null) {
                $returnTypes[] = $returnType;
            }

            if ($throwType !== null) {
                $throwTypes[] = $throwType;
            }

            $statements[] = new Stmt\If_(
                new Expr\BinaryOp\NotIdentical(
                    new Expr\FuncCall(new Name('stripos'), [
                        new Arg(
                            $this->createStrtolowerContentTypeExpression($strtolowerCalls)
                        ),
                        new Arg(new Scalar\String_($baseContentType)),
                    ]),
                    new Expr\ConstFetch(new Name('false'))
                ),
                [
                    'stmts' => $returnStatement,
                ]
            );
        }

        // Any other content type (a PDF, a CSV, a wildcard such as
        // application/*...) returns the raw body of a success response, or
        // throws the exception of an error one. These branches come after the
        // JSON and form ones so a wildcard never shadows them, the most
        // specific content types first.
        if ([] !== $rawBodyContentTypes) {
            if ($throwsError) {
                [$throwTypes[], $throwStatement] = $this->createModellessErrorThrow($exceptionGenerator, $name, $status, $context, $description, $modelIsOptional, $errorCarriesBody);
                $rawBranch = [$throwStatement];
            } else {
                $returnTypes[] = 'string';
                $rawBranch = [new Stmt\Return_(new Expr\Variable('body'))];
            }

            $statements = array_merge($statements, $this->createRawBodyStatements($rawBodyContentTypes, $strtolowerCalls, $rawBranch));
        }

        if ($this->isDefaultErrorPass($status)) {
            // A non-2xx status reaching `default` with another content type, or none, throws too.
            [$throwTypes[], $statements[]] = $this->createModellessErrorThrow($exceptionGenerator, $name, $status, $context, $description, $modelIsOptional, $errorCarriesBody);
        }

        $throwTypes = array_values(array_unique($throwTypes));

        if ('default' === $status) {
            $this->castStrtolowerContentTypeArguments($strtolowerCalls);

            return [$returnTypes, $throwTypes, $statements];
        }

        // Avoid useless imbrication of ifs
        if (\count($statements) === 1 && $statements[0] instanceof Stmt\If_) {
            // The "null !== $contentType" guard below makes an explicit cast
            // redundant: Mago would flag it as a redundant-cast.
            return [$returnTypes, $throwTypes, [new Stmt\If_(
                new Expr\BinaryOp\BooleanAnd(
                    new Expr\BinaryOp\NotIdentical(
                        new Expr\Variable('contentType'),
                        new Expr\ConstFetch(new Name('null'))
                    ),
                    new Expr\BinaryOp\BooleanAnd(
                        $this->createStatusCondition($status),
                        $statements[0]->cond
                    )
                ),
                [
                    'stmts' => $statements[0]->stmts,
                ]
            )]];
        }

        $this->castStrtolowerContentTypeArguments($strtolowerCalls);

        return [$returnTypes, $throwTypes, [new Stmt\If_(
            $this->createStatusCondition($status),
            [
                'stmts' => $statements,
            ]
        )]];
    }

    /**
     * The format that a response body of this content type is read with:
     * 'json', 'form', or null for a content type the generator does not
     * deserialize.
     */
    private function contentFormat(string $baseContentType): ?string
    {
        if (\in_array($baseContentType, JsonBodyContentGenerator::JSON_TYPES) || str_ends_with($baseContentType, '+json')) {
            return 'json';
        }

        if ('application/x-www-form-urlencoded' === $baseContentType) {
            return 'form';
        }

        return null;
    }

    /**
     * The model of a response body, if it has one. An error response falls
     * back to the first class of a composite schema, and gives all the
     * classes of that composite schema in $compositeClassGuesses. Like
     * GuessClass::guessClass(), this resolves a reference in $schema.
     *
     * A list of lists of models gives the depth of its lists in $listDepth, and a map of models
     * (an object schema with no properties but `additionalProperties`) sets $map: both set $array.
     *
     * @param ClassGuess[]|null $compositeClassGuesses
     */
    private function guessContentClass(string $status, &$schema, string $reference, Context $context, GuessClass $guessClass, ?bool &$array = null, ?array &$compositeClassGuesses = null, ?int &$listDepth = null, ?bool &$map = null): ?ClassGuess
    {
        $originalSchema = $schema;
        $classGuess = $guessClass->guessClass($schema, $reference, $context->getRegistry(), $array);
        $compositeClassGuesses = [];
        $listDepth = $array ? 1 : 0;
        $map = false;

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        if (null === $classGuess) {
            $collection = $guessClass->guessCollectionClass($originalSchema, $reference, $registry);

            if (null !== $collection) {
                [$classGuess, $listDepth, $map] = $collection;
                $array = true;
            }
        }

        if ($this->statusLowerBound($status) >= 400 && $registry->getGenerateErrorExceptions() && null === $classGuess) {
            $compositeClassGuesses = $guessClass->guessCompositeClasses($originalSchema, $reference, $context->getRegistry());
            $classGuess = $compositeClassGuesses[0] ?? null;
        }

        return $classGuess;
    }

    /**
     * A 2xx status or status range: only those return a raw body for a
     * content type the generator does not deserialize. The `default`
     * response is one when it handles a 2xx status.
     */
    private function isSuccessStatus(string $status): bool
    {
        $lowerBound = $this->statusLowerBound($status);

        return $lowerBound >= 200 && $lowerBound < 300;
    }

    /**
     * The exception of an error response for a body without a model, and
     * `throw new <exception>(null, $response);` when another content type has a model
     * ($modelIsOptional), `throw new <exception>($body, $response);` otherwise.
     *
     * @return array{string, Stmt\Expression} The exception type and the statement
     */
    private function createModellessErrorThrow(ExceptionGenerator $exceptionGenerator, string $name, string $status, Context $context, string $description, bool $modelIsOptional, bool $carriesBody): array
    {
        $exceptionName = $exceptionGenerator->generate($name, $status, $context, null, false, null, $description, $modelIsOptional, carriesBody: $carriesBody);
        $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;

        return [$throwType, new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [
            new Arg($modelIsOptional ? new Expr\ConstFetch(new Name('null')) : new Expr\Variable('body')),
            new Arg(new Expr\Variable('response')),
        ])))];
    }

    /**
     * Statements returning the raw body for the given content types: a
     * concrete type (application/pdf) matches like the JSON ones, a wildcard
     * (application/*) matches the content types starting with its type and
     * the any-type wildcard (*\/*) returns the body unconditionally. Concrete
     * types come first, then the wildcards, the any-type one last.
     *
     * An error response throws its exception ($branch) instead of returning the body.
     *
     * @param string[]    $contentTypes
     * @param Stmt[]|null $branch       The statements of a matching content type, `return $body;` by default
     *
     * @return Stmt[]
     */
    private function createRawBodyStatements(array $contentTypes, array &$strtolowerCalls, ?array $branch = null): array
    {
        $specificity = static fn (string $contentType): int => match (true) {
            '*/*' === $contentType || '*' === $contentType => 2,
            str_ends_with($contentType, '/*') => 1,
            default => 0,
        };

        $contentTypes = array_values(array_unique($contentTypes));
        usort($contentTypes, static fn (string $a, string $b): int => $specificity($a) <=> $specificity($b));

        $returnBody = $branch ?? [new Stmt\Return_(new Expr\Variable('body'))];
        $statements = [];

        foreach ($contentTypes as $contentType) {
            if (2 === $specificity($contentType)) {
                // Nothing can match after it.
                return array_merge($statements, $returnBody);
            }

            $condition = 1 === $specificity($contentType)
                ? new Expr\FuncCall(new Name('str_starts_with'), [
                    new Arg($this->createStrtolowerContentTypeExpression($strtolowerCalls)),
                    new Arg(new Scalar\String_(substr($contentType, 0, -1))),
                ])
                : new Expr\BinaryOp\NotIdentical(
                    new Expr\FuncCall(new Name('stripos'), [
                        new Arg($this->createStrtolowerContentTypeExpression($strtolowerCalls)),
                        new Arg(new Scalar\String_($contentType)),
                    ]),
                    new Expr\ConstFetch(new Name('false'))
                );

            $statements[] = new Stmt\If_($condition, ['stmts' => $returnBody]);
        }

        return $statements;
    }

    /**
     * Collect the strtolower("content-type" header) call sites so their
     * argument can receive an explicit (string) cast on code paths that are
     * not guarded by a "null !== $contentType" check: the header may be
     * absent at runtime there.
     */
    private function createStrtolowerContentTypeExpression(array &$strtolowerCalls): Expr\FuncCall
    {
        $call = new Expr\FuncCall(new Name('strtolower'), [
            new Arg(new Expr\Variable('contentType')),
        ]);
        $strtolowerCalls[] = $call;

        return $call;
    }

    private function castStrtolowerContentTypeArguments(array $strtolowerCalls): void
    {
        foreach ($strtolowerCalls as $call) {
            $call->args[0]->value = new Expr\Cast\String_($call->args[0]->value);
        }
    }

    /**
     * @param bool $modelIsOptional  The exception of an error response takes a nullable model
     * @param bool $errorCarriesBody The exception of an error response takes the body (the decoded JSON, or the raw body)
     * @param bool $hasContent       False for a response without content: it has no body to read
     */
    private function createContentDenormalizationStatement(string $name, string $status, $schema, Context $context, string $reference, string $description, GuessClass $guessClass, ExceptionGenerator $exceptionGenerator, string $format = 'json', bool $modelIsOptional = false, bool $errorCarriesBody = false, bool $hasContent = true): array
    {
        $originalSchema = $schema;
        $classGuess = $this->guessContentClass($status, $schema, $reference, $context, $guessClass, $array, $compositeClassGuesses, $listDepth, $map);

        /** @var Registry $registry */
        $registry = $context->getRegistry();

        // An error response that is a union of several models (the branches of an anyOf / oneOf):
        // the first branch is not the model of every error, so pick the branch of the body.
        $branchDispatch = null;
        if ('json' === $format && \count($compositeClassGuesses) > 1) {
            $branchDispatch = $this->createErrorBranchDispatch($originalSchema, $reference, $context, $guessClass, $compositeClassGuesses);
        }

        $returnType = 'null';
        $throwType = null;
        $serializeStmt = new Expr\ConstFetch(new Name('null'));
        $class = null;
        $isBareJsonDecode = false;
        $decodeAssociative = false;

        if (null !== $classGuess) {
            $modelClass = $context->getRegistry()->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();
            $class = $modelClass;

            // A list of lists of models gives one `[]` per list, and a map of models one: the
            // array denormalizer keeps the keys of the map.
            if ($array) {
                $class .= str_repeat('[]', max(1, $listDepth));
            }

            $returnType = $map ? 'array<string, \\' . $modelClass . '>' : '\\' . $class;
            $serializeStmt = $this->createDeserializeCall($class, $format);

            // An enum (enums-as-objects) is read from the decoded JSON value, like an enum
            // property of a model: the serializer may have no enum denormalizer.
            if ($classGuess instanceof EnumGuess && !$array && 'json' === $format) {
                $isBareJsonDecode = true;
                $serializeStmt = new Expr\StaticCall(new Name\FullyQualified($class), 'from', [new Arg(new Expr\Variable('decodedBody'))]);
            }
        } elseif ($schema instanceof ($schemaClassName = $this->schemaClassName()) || ($hasContent && null === $schema && 'json' === $format)) {
            // A schema without a model, or a JSON content type without a schema, gives the
            // decoded JSON.
            $isBareJsonDecode = true;
            $serializeStmt = new Expr\Variable('decodedBody');
            $returnType = $this->convertResponseType($schema) ?? 'mixed';
            // A map of scalars is an array: a JSON object would decode to a \stdClass.
            $decodeAssociative = str_starts_with($returnType, 'array<string, ');
        }

        $lowerBound = $this->statusLowerBound($status);

        // The denormalizer of an enum gives a case, and the one of a discriminator parent
        // may give a subclass: no lazy ghost proxy of that class can hold the result.
        if ($lowerBound < 400 && ($classGuess instanceof EnumGuess || ($classGuess instanceof ParentClass && [] !== $classGuess->getChildEntryKeys()))) {
            $this->ghostableResponseBody = false;
        }

        // The denormalizer of a nullable model gives null for a null body: no proxy can be null.
        if ($lowerBound < 400 && null !== $classGuess && !$array && $this->isNullable($classGuess->getObject())) {
            $this->ghostableResponseBody = false;
        }

        // A oneOf or anyOf response has no class of its own. With a discriminator, the response
        // picks the model of the branch that the discriminator value names. An array response
        // whose items are such a oneOf or anyOf picks the model of each item.
        $dispatchStatements = null;
        if (null === $classGuess && 'json' === $format && $lowerBound < 400) {
            $dispatch = $this->createDiscriminatedResponseDispatch($originalSchema, $reference, $context, $guessClass, $format);

            if (null !== $dispatch) {
                [$returnType, $dispatchStatements] = $dispatch;
                $isBareJsonDecode = true;
                // The branch model, or the decoded JSON when no branch matches.
                $this->ghostableResponseBody = false;
            }
        }

        // A list response is deserialized through a class-string with an
        // array suffix (e.g. 'Acme\Item[]') that no static analyser maps
        // back to the documented array<array-key, Item> shape: route the
        // call through the runtime helper which validates the value so the
        // return statement stays statically verifiable.
        $contentStatement = $dispatchStatements ?? (null !== $classGuess
            ? ($array
                ? [new Stmt\Return_($this->createDeserializeListCall($class, $format))]
                : [new Stmt\Return_($serializeStmt)])
            : [new Stmt\Return_($serializeStmt)]);
        if ($lowerBound >= 400 && $registry->getGenerateErrorExceptions() && null !== $branchDispatch) {
            [$property, $cases, $branchClasses] = $branchDispatch;
            $modelPropertyName = self::branchModelPropertyName($branchClasses);
            $exceptionName = null;

            // One run per branch model: the exception accepts the union of them, nullable when
            // another content type of the response has no model.
            foreach ($branchClasses as [$branchClassGuess, $branchClass]) {
                $exceptionName = $exceptionGenerator->generate(
                    $name,
                    $status,
                    $context,
                    $branchClassGuess,
                    false,
                    $branchClass,
                    $description,
                    modelIsOptional: $modelIsOptional,
                    modelPropertyName: $modelPropertyName,
                );
            }

            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            $throwModel = static fn (Expr $model): Stmt => new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), [
                new Arg($model), new Arg(new Expr\Variable('response')),
            ])));
            $decodedBody = new Expr\Variable('decodedBody');

            // A value that names no branch keeps the historical behaviour: the first branch model.
            $contentStatement = [
                new Stmt\If_(new Expr\FuncCall(new Name('is_object'), [new Arg($decodedBody)]), [
                    'stmts' => [
                        $this->createDiscriminatorSwitch($decodedBody, $property, $cases, fn (string $branchClass): array => [
                            $throwModel($this->createDeserializeCall($branchClass, $format)),
                        ]),
                    ],
                ]),
                $throwModel($serializeStmt),
            ];

            return [null, $throwType, [$this->wrapInMalformedJsonHandling($contentStatement)]];
        }

        if ($lowerBound >= 400 && $registry->getGenerateErrorExceptions()) {
            $exceptionName = $exceptionGenerator->generate(
                $name,
                $status,
                $context,
                $classGuess,
                $array,
                $class,
                $description,
                $modelIsOptional,
                carriesBody: $errorCarriesBody
            );

            $returnType = null;
            $throwType = '\\' . $context->getCurrentSchema()->getNamespace() . '\\Exception\\' . $exceptionName;
            // A content type without a model passes null when another content type has one. With
            // no model at all, the exception gets the decoded JSON (or the raw body of a form).
            $arguments = match (true) {
                null !== $classGuess => [new Arg($serializeStmt), new Arg(new Expr\Variable('response'))],
                $modelIsOptional => [new Arg(new Expr\ConstFetch(new Name('null'))), new Arg(new Expr\Variable('response'))],
                $errorCarriesBody => [new Arg($isBareJsonDecode ? new Expr\Variable('decodedBody') : new Expr\Variable('body')), new Arg(new Expr\Variable('response'))],
                default => [new Arg(new Expr\Variable('response'))],
            };
            $contentStatement = [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name($throwType), $arguments)))];
        }

        if ($isBareJsonDecode) {
            $contentStatement = [$this->wrapInMalformedJsonHandling($contentStatement, $decodeAssociative)];
        }

        return [$returnType, $throwType, $contentStatement];
    }

    /**
     * Pick the model of a oneOf or anyOf response through its discriminator.
     *
     * A composite schema registers no class of its own, so such a response came back as decoded
     * JSON. The discriminator property names the branch: the mapping gives the schema of each
     * value, and without a mapping the value is the schema name. A value that names no branch
     * still gives the decoded JSON.
     *
     * An array response whose items schema is such a oneOf or anyOf gets the same dispatch for
     * each item.
     *
     * Without a discriminator, the property each branch narrows to its own value acts as the
     * discriminator (see inferUnionBranchDiscriminator()).
     *
     * @return array{string, Stmt[]}|null The return types and the statements, or null without a discriminator
     */
    private function createDiscriminatedResponseDispatch($schema, string $reference, Context $context, GuessClass $guessClass, string $format): ?array
    {
        // Without a discriminator, a property each branch narrows to its own value acts as one.
        $branches = $this->guessDiscriminatedClasses($schema, $reference, $context, $guessClass)
            ?? $this->inferUnionBranchDiscriminator($schema, $reference, $context, $guessClass);

        if (null !== $branches) {
            [$property, $cases] = $branches;
            $decodedBody = new Expr\Variable('decodedBody');

            // The body is one object: return the model of its branch.
            $statements = [
                new Stmt\If_(new Expr\FuncCall(new Name('is_object'), [new Arg($decodedBody)]), [
                    'stmts' => [
                        $this->createDiscriminatorSwitch($decodedBody, $property, $cases, fn (string $class): array => [
                            new Stmt\Return_($this->createDeserializeCall($class, $format)),
                        ]),
                    ],
                ]),
                new Stmt\Return_($decodedBody),
            ];

            return [implode('|', self::discriminatedClassTypes($cases)), $statements];
        }

        $items = $this->resolveListItems($schema, $reference, $guessClass);

        if (null === $items) {
            return null;
        }

        $branches = $this->guessDiscriminatedClasses($items[0], $items[1], $context, $guessClass)
            ?? $this->inferUnionBranchDiscriminator($items[0], $items[1], $context, $guessClass);

        if (null === $branches) {
            return null;
        }

        [$property, $cases] = $branches;
        $decodedBody = new Expr\Variable('decodedBody');
        $key = new Expr\Variable('key');
        $item = new Expr\Variable('item');

        // The body is a list: replace each item by the model of its branch. The serializer reads
        // a document, so each item goes back to JSON first. An item whose value names no branch
        // stays the decoded JSON.
        $statements = [
            new Stmt\If_(new Expr\FuncCall(new Name('is_array'), [new Arg($decodedBody)]), [
                'stmts' => [
                    new Stmt\Foreach_($decodedBody, $item, [
                        'keyVar' => $key,
                        'stmts' => [
                            new Stmt\If_(new Expr\FuncCall(new Name('is_object'), [new Arg($item)]), [
                                'stmts' => [
                                    $this->createDiscriminatorSwitch($item, $property, $cases, static fn (string $class): array => [
                                        new Stmt\Expression(new Expr\Assign(
                                            new Expr\ArrayDimFetch($decodedBody, $key),
                                            new Expr\MethodCall(new Expr\Variable('serializer'), 'deserialize', [
                                                new Arg(new Expr\FuncCall(new Name('json_encode'), [
                                                    new Arg($item),
                                                    new Arg(new Expr\BinaryOp\BitwiseOr(
                                                        new Expr\ConstFetch(new Name('JSON_THROW_ON_ERROR')),
                                                        new Expr\ConstFetch(new Name('JSON_PRESERVE_ZERO_FRACTION'))
                                                    )),
                                                ])),
                                                new Arg(new Scalar\String_($class)),
                                                new Arg(new Scalar\String_($format)),
                                            ])
                                        )),
                                        new Stmt\Break_(),
                                    ]),
                                ],
                            ]),
                        ],
                    ]),
                ],
            ]),
            new Stmt\Return_($decodedBody),
        ];

        $types = self::discriminatedClassTypes($cases);

        return [(1 === \count($types) ? $types[0] : '(' . implode('|', $types) . ')') . '[]', $statements];
    }

    /**
     * Find the discriminator property of a oneOf or anyOf schema and the model class of each value.
     *
     * @return array{string, array<int|string, string>}|null The property name and the class of each value, or null without a discriminator
     */
    private function guessDiscriminatedClasses($schema, string $reference, Context $context, GuessClass $guessClass): ?array
    {
        // The JSON Schema model of a resolved reference has no discriminator, so read the raw document.
        $resolvedSchema = $schema;

        while ($resolvedSchema instanceof Reference) {
            $resolvedSchema = $resolvedSchema->resolve();
        }

        $discriminator = self::documentValue($resolvedSchema, 'discriminator');
        $property = self::documentValue($discriminator, 'propertyName');

        if (!\is_string($property) || '' === $property) {
            return null;
        }

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $classesBySchemaName = [];

        foreach ($guessClass->guessCompositeClasses($schema, $reference, $registry) as $classGuess) {
            $schemaName = substr((string) strrchr($classGuess->getReference(), '/'), 1);
            $classesBySchemaName[$schemaName] = $registry->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();
        }

        $mapping = self::documentValue($discriminator, 'mapping');
        $mapping = \is_object($mapping) || \is_array($mapping) ? (array) $mapping : [];
        $cases = [];

        if ([] !== $mapping) {
            foreach ($mapping as $value => $entryReference) {
                $schemaName = substr((string) strrchr((string) $entryReference, '/'), 1);

                if (isset($classesBySchemaName[$schemaName])) {
                    $cases[(string) $value] = $classesBySchemaName[$schemaName];
                }
            }
        } else {
            $cases = $classesBySchemaName;
        }

        return [] === $cases ? null : [$property, $cases];
    }

    /**
     * Pick the model of each branch of an error response that is a oneOf or anyOf of models.
     *
     * An explicit discriminator wins; without one, the property that each branch narrows to its
     * own value acts as the discriminator (see inferUnionBranchDiscriminator()).
     *
     * @param ClassGuess[] $compositeClassGuesses The models of the branches
     *
     * @return array{string, array<int|string, string>, list<array{ClassGuess, string}>}|null The property name, the class of each value and the model of each branch, or null when nothing tells the branches apart
     */
    private function createErrorBranchDispatch($schema, string $reference, Context $context, GuessClass $guessClass, array $compositeClassGuesses): ?array
    {
        $branches = $this->guessDiscriminatedClasses($schema, $reference, $context, $guessClass);

        if (null === $branches) {
            return $this->inferUnionBranchDiscriminator($schema, $reference, $context, $guessClass);
        }

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $branchClasses = [];

        // Every branch model, the first one included: a value that names no branch throws with it.
        foreach ($compositeClassGuesses as $classGuess) {
            $branchClasses[] = [$classGuess, $registry->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName()];
        }

        return [$branches[0], $branches[1], $branchClasses];
    }

    /**
     * Infer a discriminator for an anyOf or oneOf schema without one.
     *
     * Each branch must have a model and narrow one shared property to a single value, through
     * `const` or a one-value `enum` (an OAuth error branch narrows `error` to `invalid_grant`, for
     * example). The values must differ between branches.
     *
     * @return array{string, array<int|string, string>, list<array{ClassGuess, string}>}|null The property name, the class of each value and the model of each branch, or null when no property tells the branches apart
     */
    private function inferUnionBranchDiscriminator($schema, string $reference, Context $context, GuessClass $guessClass): ?array
    {
        $schemaClassName = $this->schemaClassName();

        if ($schema instanceof Reference) {
            [$reference, $schema] = $guessClass->resolve($schema, $schemaClassName);
        }

        if (!$schema instanceof $schemaClassName) {
            return null;
        }

        $keyword = \is_array($schema->anyOf ?? null) ? 'anyOf' : 'oneOf';
        $branches = $schema->{$keyword} ?? null;

        if (!\is_array($branches) || \count($branches) < 2) {
            return null;
        }

        /** @var Registry $registry */
        $registry = $context->getRegistry();
        $branchClasses = [];
        $narrowedValues = [];

        foreach ($branches as $key => $branch) {
            $branchReference = $reference . '/' . $keyword . '/' . $key;

            if ($branch instanceof Reference) {
                $branchReference = (string) $branch->getMergedUri();

                if ($branchReference === (string) $branch->getMergedUri()->withFragment('')) {
                    $branchReference .= '#';
                }

                [, $branch] = $guessClass->resolve($branch, $schemaClassName);
            }

            $classGuess = $registry->getClass($branchReference);

            if (null === $classGuess || !$branch instanceof $schemaClassName) {
                return null;
            }

            $branchClasses[] = [$classGuess, $registry->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName()];
            $narrowedValues[] = $this->narrowedPropertyValues($branch, $guessClass);
        }

        foreach (array_keys($narrowedValues[0]) as $property) {
            $cases = [];

            foreach ($narrowedValues as $index => $values) {
                if (!\array_key_exists($property, $values) || \array_key_exists($values[$property], $cases)) {
                    continue 2;
                }

                $cases[$values[$property]] = $branchClasses[$index][1];
            }

            return [(string) $property, $cases, $branchClasses];
        }

        return null;
    }

    /**
     * Give the properties of an object schema that allow a single scalar value, with that value.
     *
     * @return array<string, int|string>
     */
    private function narrowedPropertyValues(object $schema, GuessClass $guessClass): array
    {
        $schemaClassName = $this->schemaClassName();
        $values = [];

        foreach (($schema->properties ?? null) ?? [] as $property => $propertySchema) {
            if ($propertySchema instanceof Reference) {
                [, $propertySchema] = $guessClass->resolve($propertySchema, $schemaClassName);
            }

            if (!$propertySchema instanceof $schemaClassName) {
                continue;
            }

            $value = property_exists($propertySchema, 'const') ? ($propertySchema->const ?? null) : null;
            $enum = $propertySchema->enum ?? null;

            if (null === $value && \is_array($enum) && 1 === \count($enum)) {
                $value = reset($enum);
            }

            if (\is_string($value) || \is_int($value)) {
                $values[(string) $property] = $value;
            }
        }

        return $values;
    }

    /**
     * Name the exception property holding one of the branch models: the name the branches share
     * without their position (`TokenPostResponse400AnyOf0` and `…AnyOf1` give
     * `tokenPostResponse400AnyOf`), or `model` when their names differ otherwise.
     *
     * @param list<array{ClassGuess, string}> $branchClasses
     */
    private static function branchModelPropertyName(array $branchClasses): string
    {
        $names = array_unique(array_map(static fn (array $branchClass): string => (string) preg_replace('/\d+$/', '', $branchClass[0]->getName()), $branchClasses));

        return 1 === \count($names) && '' !== reset($names) ? lcfirst(reset($names)) : 'model';
    }

    /**
     * Give the items schema of an array schema and the reference of these items.
     *
     * @return array{mixed, string}|null The items schema and its reference, or null when the schema is no array
     */
    private function resolveListItems($schema, string $reference, GuessClass $guessClass): ?array
    {
        $schemaClassName = $this->schemaClassName();

        if ($schema instanceof Reference) {
            [$reference, $schema] = $guessClass->resolve($schema, $schemaClassName);
        }

        if (!$schema instanceof $schemaClassName) {
            return null;
        }

        $type = $schema->type ?? null;

        if (!(\is_array($type) ? \in_array('array', $type, true) : 'array' === $type)) {
            return null;
        }

        $items = $schema->items ?? null;

        if (!$items instanceof Reference && !$items instanceof $schemaClassName) {
            return null;
        }

        return [$items, $reference . '/items'];
    }

    /**
     * Build the switch on the discriminator value of a decoded JSON object.
     *
     * The mapping keys of an OpenAPI document are strings, so each case is a string. A switch
     * compares loosely: the integer 202 of a payload matches the case '202'.
     *
     * @param array<int|string, string>    $cases          The model class of each discriminator value. PHP turns a key such as "202" into an integer
     * @param callable(string): list<Stmt> $caseStatements Gives the statements of a case from its model class
     */
    private function createDiscriminatorSwitch(Expr $object, string $property, array $cases, callable $caseStatements): Stmt\Switch_
    {
        $switchCases = [];
        foreach ($cases as $value => $class) {
            $switchCases[] = new Stmt\Case_(new Scalar\String_((string) $value), $caseStatements($class));
        }

        $propertyName = preg_match('/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/', $property)
            ? new Node\Identifier($property)
            : new Scalar\String_($property);

        return new Stmt\Switch_(
            new Expr\BinaryOp\Coalesce(
                new Expr\PropertyFetch($object, $propertyName),
                new Expr\ConstFetch(new Name('null'))
            ),
            $switchCases
        );
    }

    /**
     * Give the docblock type of each model class, without duplicates.
     *
     * @param array<int|string, string> $cases The model class of each discriminator value
     *
     * @return list<string>
     */
    private static function discriminatedClassTypes(array $cases): array
    {
        return array_values(array_unique(array_map(static fn (string $class): string => '\\' . $class, $cases)));
    }

    /**
     * Read a key of a document node that is an object, an array, or a model.
     */
    private static function documentValue(mixed $node, string $key): mixed
    {
        if (\is_array($node)) {
            return $node[$key] ?? null;
        }

        return \is_object($node) ? ($node->{$key} ?? null) : null;
    }

    /**
     * Emit `$this->deserializeListResponse($serializer, $body, $type, $format)`:
     * deserializing a list response goes through a class-string with an array
     * suffix (e.g. 'Acme\Item[]') that no static analyser maps back to the
     * documented array<array-key, Item> shape, so the conversion is delegated
     * to the runtime helper which validates the decoded value.
     */
    private function createDeserializeListCall(string $class, string $format): Expr\MethodCall
    {
        return $this->createRuntimeDeserializeCall('deserializeListResponse', $class, $format);
    }

    /**
     * Emit `$this->deserializeResponse($serializer, $body, $type, $format)`: the runtime helper
     * turns a malformed JSON body into a MalformedJsonException, like a body decoded with
     * json_decode(), instead of the exception of the serializer.
     */
    private function createDeserializeCall(string $class, string $format): Expr\MethodCall
    {
        return $this->createRuntimeDeserializeCall('deserializeResponse', $class, $format);
    }

    private function createRuntimeDeserializeCall(string $method, string $class, string $format): Expr\MethodCall
    {
        return new Expr\MethodCall(
            new Expr\Variable('this'),
            $method,
            [
                new Arg(new Expr\Variable('serializer')),
                new Arg(new Expr\Variable('body')),
                new Arg(new Scalar\String_($class)),
                new Arg(new Scalar\String_($format)),
            ]
        );
    }

    /**
     * Raw json_decode() responses must fail loudly on malformed JSON instead
     * of silently returning null: decode with JSON_THROW_ON_ERROR and convert
     * a JsonException into a RuntimeException (after rethrowing the endpoint
     * error exception when one is being built).
     *
     * @param Stmt[] $statements
     * @param bool   $associative Decode JSON objects into arrays (a map) instead of \stdClass
     */
    private function wrapInMalformedJsonHandling(array $statements, bool $associative = false): Stmt\TryCatch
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
                $statements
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
     * map of scalars (decoded as an associative array) to `array<string, T>`. A schema that
     * allows `null` (a `null` type, OpenAPI 3.0 `nullable`) adds `|null`.
     */
    private function convertResponseType($schema): ?string
    {
        if (!$schema instanceof ($schemaClassName = $this->schemaClassName())) {
            return null;
        }

        $types = $schema->type ?? null;
        $types = \is_array($types) ? $types : (null === $types ? [] : [$types]);
        $nullable = $this->isNullable($schema);
        $types = array_values(array_filter($types, static fn ($type): bool => 'null' !== $type));

        if ([] === $types && null !== ($schema->enum ?? null) && \count($schema->enum ?? null) > 0) {
            $types = ['string'];
        }

        $docTypes = [];
        foreach ($types as $type) {
            $docType = 'object' === $type ? $this->convertMapType($schema) ?? '\\stdClass' : self::scalarDocType($type);

            // A type the generator does not know: the value can be anything.
            if (null === $docType) {
                return null;
            }

            $docTypes[] = $docType;
        }

        if ([] === $docTypes) {
            return null;
        }

        return implode('|', array_unique($docTypes)) . ($nullable ? '|null' : '');
    }

    /**
     * `array<string, T>` for an object schema whose only keyword is an `additionalProperties`
     * schema of a scalar type, or null.
     */
    private function convertMapType(object $schema): ?string
    {
        $schemaClassName = $this->schemaClassName();
        $values = $schema->additionalProperties ?? null;

        if (!$values instanceof $schemaClassName || [] !== (array) (($schema->properties ?? null) ?? [])) {
            return null;
        }

        $valueType = 'array' === ($values->type ?? null) ? null : self::scalarDocType($values->type ?? null);

        return null === $valueType ? null : 'array<string, ' . $valueType . ($this->isNullable($values) ? '|null' : '') . '>';
    }

    private function createStatusCondition(int|string $status): Expr\BinaryOp
    {
        if ($this->isStatusCodeRange($status)) {
            [$min, $max] = $this->statusCodeRangeBounds((string) $status);

            return new Expr\BinaryOp\BooleanAnd(
                new Expr\BinaryOp\GreaterOrEqual(new Expr\Variable('status'), new Scalar\LNumber($min)),
                new Expr\BinaryOp\SmallerOrEqual(new Expr\Variable('status'), new Scalar\LNumber($max))
            );
        }

        return new Expr\BinaryOp\Identical(
            new Scalar\LNumber((int) $status),
            new Expr\Variable('status')
        );
    }
}
