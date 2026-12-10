<?php

namespace Jane\Component\OpenApi3;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\JsonSchema\Model\MediaType;
use Jane\Component\OpenApi3\JsonSchema\Model\Parameter;
use Jane\Component\OpenApi3\JsonSchema\Model\RequestBody;
use Jane\Component\OpenApi3\JsonSchema\Model\Response;
use Jane\Component\OpenApi3\JsonSchema\Model\Responses;
use Jane\Component\OpenApi3\JsonSchema\Model\Schema as SchemaModel;
use Jane\Component\OpenApiCommon\Contracts\WhitelistFetchInterface;
use Jane\Component\OpenApiCommon\Generator\ContentType;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Guesser\GuessClass;
use Jane\Component\OpenApiCommon\Naming\OperationNamingFactory;
use Jane\Component\OpenApiCommon\Naming\OperationNamingInterface;
use Jane\Component\OpenApiCommon\Registry\Registry;
use Jane\Component\OpenApiCommon\Registry\Schema;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class WhitelistedSchema implements WhitelistFetchInterface
{
    private OperationNamingInterface $naming;
    private GuessClass $guessClass;

    public function __construct(
        private readonly Schema $schema,
        DenormalizerInterface $denormalizer,
        ?OperationNamingInterface $naming = null,
    ) {
        $this->naming = $naming ?? OperationNamingFactory::create();
        $this->guessClass = new GuessClass(SchemaModel::class, $denormalizer);
    }

    public function addOperationRelations(OperationGuess $operationGuess, Registry $registry): void
    {
        $baseOperation = $this->naming->getEndpointName($operationGuess);
        if ($this->schema->relationExists($baseOperation)) {
            return;
        }

        /** @var RequestBody|null $requestBody */
        $requestBody = $operationGuess->getOperation()->requestBody ?? null;
        if (null !== $requestBody) {
            if (null !== ($requestBody->content ?? null) && is_iterable($requestBody->content ?? null)) {
                /** @var MediaType $content */
                foreach (($requestBody->content ?? null) as $contentType => $content) {
                    $baseContentType = ContentType::withoutParameters($contentType);

                    if (\in_array($baseContentType, ['application/json', 'application/x-www-form-urlencoded', 'multipart/form-data'], true) || str_ends_with($baseContentType, '+json')) {
                        $contentReference = $operationGuess->getReference() . '/content/' . $contentType . '/schema';
                        $schema = ($content->schema ?? null);
                        $classGuess = $this->guessClass->guessClass($schema, $contentReference, $registry);
                        if (null !== $classGuess) {
                            $this->schema->addOperationRelation($baseOperation, $classGuess->getName());
                        }
                    }
                }
            }
        }

        /** @var Responses|null $responses */
        $responses = $operationGuess->getOperation()->responses ?? null;
        if (null !== $responses && \count($responses) > 0) {
            foreach ($responses as $response) {
                $this->addResponseRelations($operationGuess, $baseOperation, $response, $registry);
            }

            $defaultResponse = ($responses->default ?? null);
            if (null !== $defaultResponse) {
                $this->addResponseRelations($operationGuess, $baseOperation, $defaultResponse, $registry);
            }
        }

        /** @var Parameter[]|null $parameters */
        $parameters = $operationGuess->getOperation()->parameters ?? null;
        if (null !== $parameters && \count($parameters) > 0) {
            foreach ($parameters as $key => $parameter) {
                if ($parameter instanceof Parameter && 'body' === ($parameter->in ?? null)) {
                    $reference = $operationGuess->getReference() . '/parameters/' . $key;
                    $schema = ($parameter->schema ?? null);
                    $classGuess = $this->guessClass->guessClass($schema, $reference, $registry);
                    if (null !== $classGuess) {
                        $this->schema->addOperationRelation($baseOperation, $classGuess->getName());
                    }
                }
            }
        }

        $this->addContentParameterRelations($operationGuess, $baseOperation, $registry);
    }

    /**
     * The models of the parameters declaring a `content` (query, header, path or cookie), the
     * path item ones included.
     */
    private function addContentParameterRelations(OperationGuess $operationGuess, string $baseOperation, Registry $registry): void
    {
        foreach ($operationGuess->getParameters() as $key => $parameter) {
            if ($parameter instanceof Reference) {
                [, $parameter] = $this->guessClass->resolve($parameter, Parameter::class);
            }

            if (!$parameter instanceof Parameter || !is_iterable($parameter->content ?? null)) {
                continue;
            }

            foreach ($parameter->content as $contentType => $mediaType) {
                $schema = $mediaType->schema ?? null;
                $classGuess = $this->guessClass->guessClass($schema, $operationGuess->getReference() . '/parameters/' . $key . '/content/' . $contentType . '/schema', $registry);
                if (null !== $classGuess) {
                    $this->schema->addOperationRelation($baseOperation, $classGuess->getName());
                }
            }
        }
    }

    private function addResponseRelations(OperationGuess $operationGuess, string $baseOperation, mixed $response, Registry $registry): void
    {
        if ($response instanceof Reference) {
            [$_, $response] = $this->guessClass->resolve($response, Response::class);
        }
        if (!($response instanceof Response)) {
            return;
        }

        if (null === ($response->content ?? null)) {
            $schema = null;
            $classGuess = $this->guessClass->guessClass($schema, $operationGuess->getReference(), $registry);
            if (null !== $classGuess) {
                $this->schema->addOperationRelation($baseOperation, $classGuess->getName());
            }
        }

        if (null !== ($response->content ?? null) && is_iterable($response->content ?? null)) {
            /** @var MediaType $content */
            foreach (($response->content ?? null) as $contentType => $content) {
                $baseContentType = ContentType::withoutParameters($contentType);

                if (\in_array($baseContentType, ['application/json', 'application/x-www-form-urlencoded'], true) || str_ends_with($baseContentType, '+json')) {
                    $contentReference = $operationGuess->getReference() . '/content/' . $contentType . '/schema';
                    $schema = ($content->schema ?? null);
                    $classGuess = $this->guessClass->guessClass($schema, $contentReference, $registry);
                    if (null !== $classGuess) {
                        $this->schema->addOperationRelation($baseOperation, $classGuess->getName());
                    }
                }
            }
        }
    }
}
