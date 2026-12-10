<?php

namespace Jane\Component\OpenApiCommon\Generator;

use Jane\Component\JsonSchema\Event\FileGeneratedEvent;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\File;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\OpenApiCommon\Generator\Traits\StatusCodeRangeTrait;
use Jane\Component\OpenApiCommon\Naming\ExceptionNaming;
use PhpParser\Comment\Doc;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

class ExceptionGenerator
{
    use StatusCodeRangeTrait;

    private const STATUS_TEXTS = [
        400 => 'Bad Request',
        401 => 'Unauthorized',
        402 => 'Payment Required',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        406 => 'Not Acceptable',
        407 => 'Proxy Authentication Required',
        408 => 'Request Timeout',
        409 => 'Conflict',
        410 => 'Gone',
        411 => 'Length Required',
        412 => 'Precondition Failed',
        413 => 'Content Too Large',                                           // RFC-ietf-httpbis-semantics
        414 => 'URI Too Long',
        415 => 'Unsupported Media Type',
        416 => 'Range Not Satisfiable',
        417 => 'Expectation Failed',
        418 => 'I\'m a teapot',                                               // RFC2324
        421 => 'Misdirected Request',                                         // RFC7540
        422 => 'Unprocessable Content',                                       // RFC-ietf-httpbis-semantics
        423 => 'Locked',                                                      // RFC4918
        424 => 'Failed Dependency',                                           // RFC4918
        425 => 'Too Early',                                                   // RFC-ietf-httpbis-replay-04
        426 => 'Upgrade Required',                                            // RFC2817
        428 => 'Precondition Required',                                       // RFC6585
        429 => 'Too Many Requests',                                           // RFC6585
        431 => 'Request Header Fields Too Large',                             // RFC6585
        451 => 'Unavailable For Legal Reasons',                               // RFC7725
        500 => 'Internal Server Error',
        501 => 'Not Implemented',
        502 => 'Bad Gateway',
        503 => 'Service Unavailable',
        504 => 'Gateway Timeout',
        505 => 'HTTP Version Not Supported',
        506 => 'Variant Also Negotiates',                                     // RFC2295
        507 => 'Insufficient Storage',                                        // RFC4918
        508 => 'Loop Detected',                                               // RFC5842
        510 => 'Not Extended',                                                // RFC2774
        511 => 'Network Authentication Required',                             // RFC6585
    ];

    private const BANNED_VARIABLES = ['message', 'code', 'file', 'line'];
    private ExceptionNaming $exceptionNaming;
    private array $initialized = [];
    /** @var array<string, array<string, string>> The PHP type of each model an exception receives, keyed by its docblock type */
    private array $modelTypes = [];
    private readonly BaseExceptionsGenerator $baseExceptionsGenerator;

    public function __construct()
    {
        $this->exceptionNaming = new ExceptionNaming();
        $this->baseExceptionsGenerator = new BaseExceptionsGenerator();
    }

    /**
     * @param bool        $modelIsOptional   Another content type of the same response has a model when this one has none, or the other way
     *                                       around. The exception then takes the model as nullable
     * @param string|null $modelPropertyName The name of the property holding the model, when several models (the branches of an
     *                                       anyOf / oneOf response) share it; defaults to the name of the model
     * @param bool        $carriesBody       without a model, the exception takes the body of the response (the decoded JSON
     *                                       or the raw body), available through getBody()
     *
     * The `default` status gives the exception of a non-2xx status reaching the `default` response: it extends the
     * generated DefaultException, whose getStatusCode() gives the status of the response
     */
    public function generate(string $functionName, int|string $status, Context $context, ?ClassGuess $classGuess, bool $isArray, ?string $classFqdn, ?string $description, bool $modelIsOptional = false, ?string $modelPropertyName = null, bool $carriesBody = false): ?string
    {
        $isDefault = 'default' === $status;
        $isRange = $this->isStatusCodeRange((string) $status);
        $lowerBound = $isRange ? $this->statusCodeRangeBounds((string) $status)[0] : (int) $status;

        if (!$isDefault && $lowerBound < 400) {
            return null;
        }

        $status = $isDefault || $isRange ? (string) $status : (int) $status;

        if ((null === $description || '' === $description) && \array_key_exists((int) $status, self::STATUS_TEXTS)) {
            $description = self::STATUS_TEXTS[(int) $status];
        }

        $schema = $context->getCurrentSchema();
        $this->createBaseExceptions($context);

        $highLevelExceptionName = $isDefault ? $this->createDefaultHighLevelException($context) : $this->createHighLevelException($context, $status);
        $exceptionName = $this->exceptionNaming->generateExceptionName($status, $functionName);

        // The run of a content type with a model writes the class, with a nullable model.
        if (null === $classGuess && $modelIsOptional) {
            return $exceptionName;
        }

        // The exception of the `default` response gives the status of the response as its code.
        $parentConstructorArgs = array_merge(
            [new Node\Arg(new Scalar\String_($description))],
            $isDefault ? [new Node\Arg(new Expr\MethodCall(new Expr\Variable('response'), 'getStatusCode'))] : []
        );

        if ($classGuess) {
            // The models of an anyOf response share one property, named by the caller.
            $propertyName = $modelPropertyName ?? lcfirst($classGuess->getName());
            if ($isArray) {
                $propertyName .= 'List';
            }

            if (\in_array($propertyName, self::BANNED_VARIABLES)) {
                $propertyName = \sprintf('%sObject', $propertyName);
            }

            // Each content type of a response can have its own model. This method runs once per
            // content type and the last run writes the class, so it accepts the models of all runs.
            $unique = $schema->getRootName() . $schema->getDirectory() . $exceptionName;
            // The class of a list already ends with `[]`.
            $this->modelTypes[$unique]['\\' . $classFqdn . ($isArray && !str_ends_with((string) $classFqdn, '[]') ? '[]' : '')] = $isArray ? 'array' : '\\' . $classFqdn;
            $typeNames = array_values(array_unique($this->modelTypes[$unique]));
            $requiredModelType = static fn (): Node\ComplexType|Node\Identifier|Name => 1 === \count($typeNames)
                ? ($isArray ? new Node\Identifier('array') : new Name('\\' . $classFqdn))
                : new Node\UnionType(array_map(static fn (string $typeName): Node\Identifier|Name => 'array' === $typeName ? new Node\Identifier('array') : new Name($typeName), $typeNames));
            $modelType = static function () use ($requiredModelType, $modelIsOptional): Node\ComplexType|Node\Identifier|Name {
                $type = $requiredModelType();

                if (!$modelIsOptional) {
                    return $type;
                }

                return $type instanceof Node\UnionType
                    ? new Node\UnionType([...$type->types, new Node\Identifier('null')])
                    : new Node\NullableType($type);
            };

            $propertyComment = \sprintf(<<<EOD
/**
 * @var %s
 */
EOD, implode('|', array_keys($this->modelTypes[$unique])) . ($modelIsOptional ? '|null' : ''));

            $methodName = 'get' . ucfirst($propertyName);
            $exception = new Stmt\Namespace_(new Name($schema->getNamespace() . '\\Exception'), [
                new Stmt\Class_(
                    $exceptionName,
                    [
                        'extends' => new Name($highLevelExceptionName),
                        'stmts' => [
                            new Stmt\ClassMethod('__construct', [
                                'flags' => Modifiers::PUBLIC,
                                'params' => [
                                    new Param(
                                        new Expr\Variable($propertyName),
                                        null,
                                        $modelType(),
                                        false,
                                        false,
                                        ['comments' => [new Doc($propertyComment)]],
                                        Modifiers::PRIVATE | Modifiers::READONLY
                                    ),
                                    new Param(
                                        new Expr\Variable('response'),
                                        null,
                                        new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface'),
                                        false,
                                        false,
                                        ['comments' => [new Doc(<<<EOD
/**
 * @var \Symfony\Contracts\HttpClient\ResponseInterface
 */
EOD
                                        )]],
                                        Modifiers::PRIVATE | Modifiers::READONLY
                                    ),
                                ],
                                'stmts' => [
                                    new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', $parentConstructorArgs)),
                                ],
                            ]),
                            new Stmt\ClassMethod($methodName, [
                                'flags' => Modifiers::PUBLIC,
                                'stmts' => [
                                    new Stmt\Return_(
                                        new Expr\PropertyFetch(
                                            new Expr\Variable('this'),
                                            $propertyName
                                        )
                                    ),
                                ],
                                'returnType' => 1 === \count($typeNames) && $isArray ? null : $modelType(),
                            ]),
                            new Stmt\ClassMethod('getResponse', [
                                'flags' => Modifiers::PUBLIC,
                                'stmts' => [
                                    new Stmt\Return_(
                                        new Expr\PropertyFetch(
                                            new Expr\Variable('this'),
                                            'response'
                                        )
                                    ),
                                ],
                                'returnType' => new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface'),
                            ]),
                        ],
                    ]
                ),
            ]);

            $file = new File($schema->getDirectory() . '/Exception/' . $exceptionName . '.php', $exception, 'Exception');
            $schema->addFile($file);
            $context->dispatch(new FileGeneratedEvent($schema, $file));

            return $exceptionName;
        }

        if ($carriesBody || $isDefault) {
            $this->writeBodyException($context, $exceptionName, $highLevelExceptionName, $parentConstructorArgs);

            return $exceptionName;
        }

        $exception = new Stmt\Namespace_(new Name($schema->getNamespace() . '\\Exception'), [
            new Stmt\Class_(
                $exceptionName,
                [
                    'extends' => new Name($highLevelExceptionName),
                    'stmts' => [
                        new Stmt\ClassMethod('__construct', [
                            'flags' => Modifiers::PUBLIC,
                            'params' => [
                                new Param(
                                    new Expr\Variable('response'),
                                    new Expr\ConstFetch(new Name('null')),
                                    new Node\NullableType(new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface')),
                                    false,
                                    false,
                                    ['comments' => [new Doc(<<<EOD
/**
 * @var \Symfony\Contracts\HttpClient\ResponseInterface|null
 */
EOD
                                    )]],
                                    Modifiers::PRIVATE | Modifiers::READONLY
                                ),
                            ],
                            'stmts' => [
                                new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', [
                                    new Node\Arg(new Scalar\String_($description)),
                                ])),
                            ],
                        ]),
                        new Stmt\ClassMethod('getResponse', [
                            'flags' => Modifiers::PUBLIC,
                            'stmts' => [
                                new Stmt\Return_(
                                    new Expr\PropertyFetch(
                                        new Expr\Variable('this'),
                                        'response'
                                    )
                                ),
                            ],
                            'returnType' => new Name('?\\Symfony\\Contracts\\HttpClient\\ResponseInterface'),
                        ]),
                    ],
                ]
            ),
        ]);

        $file = new File($schema->getDirectory() . '/Exception/' . $exceptionName . '.php', $exception, 'Exception');
        $schema->addFile($file);
        $context->dispatch(new FileGeneratedEvent($schema, $file));

        return $exceptionName;
    }

    /**
     * Write the exception of an error response without a model: it holds the body of the
     * response (the decoded JSON, or the raw body of a content type that is not JSON).
     *
     * @param Node\Arg[] $parentConstructorArgs
     */
    private function writeBodyException(Context $context, string $exceptionName, string $highLevelExceptionName, array $parentConstructorArgs): void
    {
        $schema = $context->getCurrentSchema();
        $exception = new Stmt\Namespace_(new Name($schema->getNamespace() . '\\Exception'), [
            new Stmt\Class_(
                $exceptionName,
                [
                    'extends' => new Name($highLevelExceptionName),
                    'stmts' => [
                        new Stmt\ClassMethod('__construct', [
                            'flags' => Modifiers::PUBLIC,
                            'params' => [
                                new Param(
                                    new Expr\Variable('body'),
                                    null,
                                    new Node\Identifier('mixed'),
                                    false,
                                    false,
                                    ['comments' => [new Doc(<<<EOD
/**
 * @var mixed The decoded JSON body, or the raw body of another content type
 */
EOD
                                    )]],
                                    Modifiers::PRIVATE | Modifiers::READONLY
                                ),
                                new Param(
                                    new Expr\Variable('response'),
                                    null,
                                    new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface'),
                                    false,
                                    false,
                                    ['comments' => [new Doc(<<<EOD
/**
 * @var \Symfony\Contracts\HttpClient\ResponseInterface
 */
EOD
                                    )]],
                                    Modifiers::PRIVATE | Modifiers::READONLY
                                ),
                            ],
                            'stmts' => [
                                new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', $parentConstructorArgs)),
                            ],
                        ]),
                        new Stmt\ClassMethod('getBody', [
                            'flags' => Modifiers::PUBLIC,
                            'stmts' => [
                                new Stmt\Return_(new Expr\PropertyFetch(new Expr\Variable('this'), 'body')),
                            ],
                            'returnType' => new Node\Identifier('mixed'),
                        ]),
                        new Stmt\ClassMethod('getResponse', [
                            'flags' => Modifiers::PUBLIC,
                            'stmts' => [
                                new Stmt\Return_(new Expr\PropertyFetch(new Expr\Variable('this'), 'response')),
                            ],
                            'returnType' => new Name('\\Symfony\\Contracts\\HttpClient\\ResponseInterface'),
                        ]),
                    ],
                ]
            ),
        ]);

        $file = new File($schema->getDirectory() . '/Exception/' . $exceptionName . '.php', $exception, 'Exception');
        $schema->addFile($file);
        $context->dispatch(new FileGeneratedEvent($schema, $file));
    }

    /**
     * The parent of the exceptions of the `default` responses: it covers any status, so it is
     * neither a ClientException nor a ServerException, and gives the status of the response.
     */
    private function createDefaultHighLevelException(Context $context): string
    {
        $schema = $context->getCurrentSchema();
        $highLevelExceptionName = $this->exceptionNaming->generateExceptionName('default');
        $unique = $schema->getRootName() . $schema->getDirectory();

        if ($this->initialized[$unique]['high-level']['default'] ?? false) {
            return $highLevelExceptionName;
        }
        $this->initialized[$unique]['high-level']['default'] = true;

        $highLevelException = new Stmt\Namespace_(new Name($schema->getNamespace() . '\\Exception'), [
            new Stmt\Class_(
                $highLevelExceptionName,
                [
                    'flags' => Modifiers::ABSTRACT,
                    'extends' => new Name('\\RuntimeException'),
                    'implements' => [
                        new Name('ApiException'),
                        new Name('WithResponseInterface'),
                    ],
                    'stmts' => [
                        new Stmt\ClassMethod('__construct', [
                            'flags' => Modifiers::PUBLIC,
                            'params' => [
                                new Param(new Expr\Variable('message'), null, new Name('string')),
                                new Param(new Expr\Variable('statusCode'), null, new Name('int'), false, false, [], Modifiers::PRIVATE | Modifiers::READONLY),
                            ],
                            'stmts' => [
                                new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', [
                                    new Node\Arg(new Expr\Variable('message')),
                                    new Node\Arg(new Expr\Variable('statusCode')),
                                ])),
                            ],
                        ]),
                        new Stmt\ClassMethod('getStatusCode', [
                            'flags' => Modifiers::PUBLIC,
                            'stmts' => [
                                new Stmt\Return_(new Expr\PropertyFetch(new Expr\Variable('this'), 'statusCode')),
                            ],
                            'returnType' => new Name('int'),
                        ]),
                    ],
                ]
            ),
        ]);

        $file = new File(\sprintf('%s/Exception/%s.php', $schema->getDirectory(), $highLevelExceptionName), $highLevelException, 'Exception');
        $schema->addFile($file);
        $context->dispatch(new FileGeneratedEvent($schema, $file));

        return $highLevelExceptionName;
    }

    public function createBaseExceptions(Context $context): void
    {
        $this->baseExceptionsGenerator->generate($context->getCurrentSchema(), '', $context);
    }

    private function createHighLevelException(Context $context, int|string $status): string
    {
        $schema = $context->getCurrentSchema();
        $isRange = $this->isStatusCodeRange((string) $status);
        $lowerBound = $isRange ? $this->statusCodeRangeBounds((string) $status)[0] : (int) $status;
        $highLevelExceptionName = $this->exceptionNaming->generateExceptionName($status);
        $unique = $schema->getRootName() . $schema->getDirectory();

        if ($this->initialized[$unique]['high-level'][$status] ?? false) {
            return $highLevelExceptionName;
        }
        $this->initialized[$unique]['high-level'][$status] = true;

        $parentConstructorArgs = [
            new Node\Arg(new Expr\Variable('message')),
        ];
        if (!$isRange) {
            $parentConstructorArgs[] = new Node\Arg(new Scalar\LNumber((int) $status));
        }

        $highLevelException = new Stmt\Namespace_(new Name($schema->getNamespace() . '\\Exception'), [
            new Stmt\Class_(
                $highLevelExceptionName,
                [
                    'flags' => Modifiers::ABSTRACT,
                    'extends' => new Name('\\RuntimeException'),
                    'implements' => [
                        new Name($lowerBound >= 500 ? 'ServerException' : 'ClientException'),
                        new Name('WithResponseInterface'),
                    ],
                    'stmts' => [
                        new Stmt\ClassMethod('__construct', [
                            'flags' => Modifiers::PUBLIC,
                            'params' => [
                                new Param(new Expr\Variable('message'), null, new Name('string')),
                            ],
                            'stmts' => [
                                new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', $parentConstructorArgs)),
                            ],
                        ]),
                    ],
                ]
            ),
        ]);

        $file = new File(\sprintf('%s/Exception/%s.php', $schema->getDirectory(), $highLevelExceptionName), $highLevelException, 'Exception');
        $schema->addFile($file);
        $context->dispatch(new FileGeneratedEvent($schema, $file));

        return $highLevelExceptionName;
    }
}
