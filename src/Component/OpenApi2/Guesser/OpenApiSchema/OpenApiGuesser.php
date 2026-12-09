<?php

namespace Jane\Component\OpenApi2\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Tools\JsonPointer;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\BodyParameter;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\Operation;
use Jane\Component\OpenApi2\JsonSchema\Model\PathItem;
use Jane\Component\OpenApi2\JsonSchema\Model\Response;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema as SchemaModel;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Guesser\SecurityRequirementsTrait;
use Jane\Component\OpenApiCommon\Naming\FetchModeResolver;
use Jane\Component\OpenApiCommon\Naming\OperationNamingFactory;
use Jane\Component\OpenApiCommon\Naming\OperationNamingInterface;
use Jane\Component\OpenApiCommon\Naming\XNamespaceResolver;
use Jane\Component\OpenApiCommon\Registry\Registry as OpenApiRegistry;
use Jane\Component\OpenApiCommon\Registry\Schema;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class OpenApiGuesser implements GuesserInterface, ClassGuesserInterface, ChainGuesserAwareInterface
{
    use ChainGuesserAwareTrait;
    use SecurityRequirementsTrait;

    private OperationNamingInterface $naming;
    private XNamespaceResolver $xNamespaceResolver;
    private FetchModeResolver $fetchModeResolver;
    private ?GuessClass $guessClass;

    public function __construct(?OperationNamingInterface $naming = null, ?string $defaultFetchMode = null, ?DenormalizerInterface $denormalizer = null, private readonly ?DiscriminatorChildren $discriminatorChildren = null)
    {
        $this->naming = $naming ?? OperationNamingFactory::create();
        // resolves the path items and the parameters given as references
        $this->guessClass = null !== $denormalizer ? new GuessClass(SchemaModel::class, $denormalizer) : null;
        $this->xNamespaceResolver = new XNamespaceResolver();
        $this->fetchModeResolver = new FetchModeResolver($defaultFetchMode);
    }

    public function supportObject($object): bool
    {
        return $object instanceof OpenApi;
    }

    /**
     * @param OpenApi         $object
     * @param OpenApiRegistry $registry
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        // The children of the discriminated definitions, before the classes of the parents are guessed.
        $this->discriminatorChildren?->collect($object, $reference);

        if (null !== ($object->definitions ?? null)) {
            foreach (($object->definitions ?? null ?? []) as $key => $definition) {
                $definitionReference = $reference . '/definitions/' . JsonPointer::escapeToken($key);
                $this->chainGuesser->guessClass($definition, $key, $definitionReference, $registry);
                $this->xNamespaceResolver->stampClassGuess($registry, $definitionReference, $definition);
            }
        }
        if (null !== ($object->securityDefinitions ?? null) && is_iterable($object->securityDefinitions ?? null)) {
            foreach (($object->securityDefinitions ?? null ?? []) as $key => $definition) {
                $this->chainGuesser->guessClass($definition, $key, $reference . '/securityDefinitions/' . JsonPointer::escapeToken($key), $registry);
            }
        }

        if ($object->responses ?? null) {
            foreach (($object->responses ?? null ?? []) as $responseName => $response) {
                $this->chainGuesser->guessClass($response->schema ?? null, 'Response' . ucfirst($responseName), $reference . '/responses/' . JsonPointer::escapeToken($responseName), $registry);
            }
        }

        if (is_iterable($object->paths ?? null)) {
            $whitelistedPaths = $registry->getWhitelistedPaths() ?? [];
            $checkWhitelistedPaths = \count($whitelistedPaths) > 0;

            $globalSecurityRequirements = $this->resolveSecurityRequirements($object->security ?? null) ?? [];

            foreach (($object->paths ?? null ?? []) as $pathName => $path) {
                if ($checkWhitelistedPaths && null === ($allowedMethods = $this->isWhitelisted($pathName, $whitelistedPaths))) {
                    continue;
                }

                if ($path instanceof Reference && null !== $this->guessClass) {
                    [, $path] = $this->guessClass->resolve($path, PathItem::class);
                }

                if ($path instanceof PathItem) {
                    if ($checkWhitelistedPaths) {
                        if (\in_array(OperationGuess::DELETE, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->delete ?? null, $pathName, OperationGuess::DELETE, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::GET, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->get ?? null, $pathName, OperationGuess::GET, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::HEAD, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->head ?? null, $pathName, OperationGuess::HEAD, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::OPTIONS, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->options ?? null, $pathName, OperationGuess::OPTIONS, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::PATCH, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->patch ?? null, $pathName, OperationGuess::PATCH, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::POST, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->post ?? null, $pathName, OperationGuess::POST, $reference, $globalSecurityRequirements, $registry);
                        }
                        if (\in_array(OperationGuess::PUT, $allowedMethods)) {
                            $this->guessClassFromOperation($path, $path->put ?? null, $pathName, OperationGuess::PUT, $reference, $globalSecurityRequirements, $registry);
                        }
                    } else {
                        $this->guessClassFromOperation($path, $path->delete ?? null, $pathName, OperationGuess::DELETE, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->get ?? null, $pathName, OperationGuess::GET, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->head ?? null, $pathName, OperationGuess::HEAD, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->options ?? null, $pathName, OperationGuess::OPTIONS, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->patch ?? null, $pathName, OperationGuess::PATCH, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->post ?? null, $pathName, OperationGuess::POST, $reference, $globalSecurityRequirements, $registry);
                        $this->guessClassFromOperation($path, $path->put ?? null, $pathName, OperationGuess::PUT, $reference, $globalSecurityRequirements, $registry);
                    }

                    if ($path->parameters ?? null) {
                        foreach (($path->parameters ?? null ?? []) as $key => $parameter) {
                            if ($parameter instanceof BodyParameter) {
                                $this->chainGuesser->guessClass($parameter->schema ?? null, $pathName . 'Body' . $key, $reference . '/' . $pathName . '/parameters/' . $key, $registry);
                            }
                        }
                    }
                }
            }
        }

        if ($object->parameters ?? null) {
            foreach (($object->parameters ?? null ?? []) as $parameterName => $parameter) {
                if ($parameter instanceof BodyParameter) {
                    $this->chainGuesser->guessClass($parameter->schema ?? null, $parameterName, $reference . '/parameters/' . JsonPointer::escapeToken($parameterName), $registry);
                }
            }
        }
    }

    private function isWhitelisted(string $path, array $whitelistedPaths): ?array
    {
        foreach ($whitelistedPaths as $data) {
            $whitelistedPath = $data;
            $whitelistedMethods = [];
            if (\is_string($data) || (\is_array($data) && 1 === \count($data))) {
                $whitelistedMethods = [
                    OperationGuess::DELETE,
                    OperationGuess::GET,
                    OperationGuess::HEAD,
                    OperationGuess::OPTIONS,
                    OperationGuess::PATCH,
                    OperationGuess::POST,
                    OperationGuess::PUT,
                ];
            } elseif (\is_array($data) && 2 === \count($data)) {
                $whitelistedMethods = $data[1];
                if (\is_string($whitelistedMethods)) {
                    $whitelistedMethods = [$whitelistedMethods];
                }
            }
            if (\is_array($data)) {
                $whitelistedPath = $data[0];
            }

            if (preg_match(\sprintf('#%s#', $whitelistedPath), $path)) {
                return $whitelistedMethods;
            }
        }

        return null;
    }

    protected function guessClassFromOperation(PathItem $pathItem, ?Operation $operation, string $path, string $operationType, string $reference, array $globalSecurityRequirements, OpenApiRegistry $registry): void
    {
        if (null === $operation) {
            return;
        }

        // An operation-level `security` replaces the global one, and an empty list removes it.
        // Each entry is an alternative (OR) listing the schemes to apply together (AND).
        $securityRequirements = $this->resolveSecurityRequirements($operation->security ?? null) ?? $globalSecurityRequirements;

        $name = $path . ucfirst(strtolower($operationType));
        $reference = $reference . '/' . $path . '/' . strtolower($operationType);
        $operationGuess = new OperationGuess($pathItem, $operation, $path, $operationType, $reference, $securityRequirements);
        // An operation parameter overrides the path item one with the same `name` and `in`.
        $operationGuess->deduplicateParameters(fn (mixed $parameter): mixed => $parameter instanceof Reference && null !== $this->guessClass ? $this->guessClass->resolveParameter($parameter) : $parameter);
        $operationName = $this->naming->getEndpointName($operationGuess);

        /** @var Schema $schema */
        $schema = $registry->getSchema($reference);
        $schema->addOperation($reference, $operationGuess);
        $schema->initOperationRelations($operationName);

        $operationSubNamespace = $this->xNamespaceResolver->resolveFromObject($operation);
        $operationGuess->setSubNamespace($operationSubNamespace);

        if (\in_array($operationType, [OperationGuess::GET, OperationGuess::HEAD], true)) {
            $operationGuess->setFetchMode($this->fetchModeResolver->resolveFromObject($operation));
        }

        // The keys of the parameters merged with the ones of the path item: the generators look the body model up with them
        foreach ($operationGuess->getParameters() as $key => $parameter) {
            $subReference = $reference . '/parameters/' . $key;
            $bodyName = $name . 'Body';

            if ($parameter instanceof Reference && null !== $this->guessClass) {
                // the model of a parameter given as a reference is registered under the referenced parameter
                [$subReference, $parameter] = $this->guessClass->resolveParameterWithReference($parameter);
                $fragment = explode('/', (string) parse_url($subReference, \PHP_URL_FRAGMENT));
                $bodyName = str_replace(['~1', '~0'], ['/', '~'], (string) end($fragment));
            }

            if ($parameter instanceof BodyParameter) {
                $this->chainGuesser->guessClass($parameter->schema ?? null, $bodyName, $subReference, $registry);
                if (null !== ($parameter->schema ?? null)) {
                    $this->xNamespaceResolver->stampClassGuess($registry, $subReference, $parameter->schema ?? null);
                }
                if (null !== ($guessClass = $schema->getClass($subReference))) {
                    $schema->addOperationRelation($operationName, $guessClass->getName());
                }
            }
        }

        if ($operation->responses ?? null) {
            foreach (($operation->responses ?? null ?? []) as $status => $response) {
                if ($response instanceof Response) {
                    $subReference = $reference . '/responses/' . $status;
                    $this->chainGuesser->guessClass($response->schema ?? null, $name . 'Response' . $status, $subReference, $registry);
                    if (null !== ($response->schema ?? null)) {
                        $this->xNamespaceResolver->stampClassGuess($registry, $subReference, $response->schema ?? null);
                    }
                    if (null !== ($guessClass = $schema->getClass($subReference))) {
                        $schema->addOperationRelation($operationName, $guessClass->getName());
                    }
                }
            }
        }

        $this->xNamespaceResolver->propagateToOperationModels($schema, $operationGuess, $operationSubNamespace);
    }
}
