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
    /** @var array<string, string> The name of the model property of each exception */
    private array $propertyNames = [];
    /** @var array<string, true> The exceptions that a content type without a model throws too */
    private array $modelless = [];
    private readonly BaseExceptionsGenerator $baseExceptionsGenerator;

    public function __construct()
    {
        $this->exceptionNaming = new ExceptionNaming();
        $this->baseExceptionsGenerator = new BaseExceptionsGenerator();
    }

    public function generate(string $functionName, int|string $status, Context $context, ?ClassGuess $classGuess, bool $isArray, ?string $classFqdn, ?string $description): ?string
    {
        $isRange = $this->isStatusCodeRange((string) $status);
        $lowerBound = $isRange ? $this->statusCodeRangeBounds((string) $status)[0] : (int) $status;

        if ($lowerBound < 400) {
            return null;
        }

        $status = $isRange ? (string) $status : (int) $status;

        if ((null === $description || '' === $description) && \array_key_exists((int) $status, self::STATUS_TEXTS)) {
            $description = self::STATUS_TEXTS[(int) $status];
        }

        $schema = $context->getCurrentSchema();
        $this->createBaseExceptions($context);

        $highLevelExceptionName = $this->createHighLevelException($context, $status);
        $exceptionName = $this->exceptionNaming->generateExceptionName($status, $functionName);

        // Each content type of a response can have its own model, or none. This method runs once
        // per content type and the last run writes the class, so it accepts the models of all runs.
        $unique = $schema->getRootName() . $schema->getDirectory() . $exceptionName;

        if ($classGuess) {
            $propertyName = lcfirst($classGuess->getName());
            if ($isArray) {
                $propertyName .= 'List';
            }

            if (\in_array($propertyName, self::BANNED_VARIABLES)) {
                $propertyName = \sprintf('%sObject', $propertyName);
            }

            $this->modelTypes[$unique]['\\' . $classFqdn . ($isArray ? '[]' : '')] = $isArray ? 'array' : '\\' . $classFqdn;
            $this->propertyNames[$unique] = $propertyName;

            return $this->writeModelException($context, $unique, $exceptionName, $highLevelExceptionName, $description);
        }

        // A content type without a model next to a content type with a model: the exception
        // keeps the model argument, which this content type passes as null.
        $this->modelless[$unique] = true;

        if (isset($this->modelTypes[$unique])) {
            return $this->writeModelException($context, $unique, $exceptionName, $highLevelExceptionName, $description);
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

    public function createBaseExceptions(Context $context): void
    {
        $this->baseExceptionsGenerator->generate($context->getCurrentSchema(), '', $context);
    }

    /**
     * Write the exception that receives the model of the response, typed with the models of
     * all its content types. A content type without a model makes this model nullable.
     */
    private function writeModelException(Context $context, string $unique, string $exceptionName, string $highLevelExceptionName, ?string $description): string
    {
        $schema = $context->getCurrentSchema();
        $propertyName = $this->propertyNames[$unique];
        $nullable = $this->modelless[$unique] ?? false;
        $typeNames = array_values(array_unique($this->modelTypes[$unique]));
        $typeNode = static fn (string $typeName): Node\Identifier|Name => 'array' === $typeName ? new Node\Identifier('array') : new Name($typeName);
        $modelType = static function () use ($typeNames, $typeNode, $nullable): Node\ComplexType|Node\Identifier|Name {
            if (1 === \count($typeNames)) {
                return $nullable ? new Node\NullableType($typeNode($typeNames[0])) : $typeNode($typeNames[0]);
            }

            $types = array_map($typeNode, $typeNames);
            if ($nullable) {
                $types[] = new Node\Identifier('null');
            }

            return new Node\UnionType($types);
        };

        $propertyComment = \sprintf(<<<EOD
/**
 * @var %s
 */
EOD, implode('|', array_keys($this->modelTypes[$unique])) . ($nullable ? '|null' : ''));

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
                                new Stmt\Expression(new Expr\StaticCall(new Name('parent'), '__construct', [new Node\Arg(new Scalar\String_($description))])),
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
                            'returnType' => ['array'] === $typeNames && !$nullable ? null : $modelType(),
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
