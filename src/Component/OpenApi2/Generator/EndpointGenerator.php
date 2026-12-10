<?php

namespace Jane\Component\OpenApi2\Generator;

use Jane\Component\JsonSchema\Event\FileGeneratedEvent;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\File;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\OpenApi2\Generator\Endpoint\GetConstructorTrait;
use Jane\Component\OpenApi2\Generator\Endpoint\GetGetBodyTrait;
use Jane\Component\OpenApi2\Generator\Endpoint\GetGetExtraHeadersTrait;
use Jane\Component\OpenApi2\Generator\Endpoint\GetGetUriTrait;
use Jane\Component\OpenApi2\Generator\Endpoint\GetOptionsResolverMethodTrait;
use Jane\Component\OpenApi2\Generator\Endpoint\GetTransformResponseBodyTrait;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\HeaderParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\QueryParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\GetAuthenticationScopesTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\GetFetchModeTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\GetGetMethodTrait;
use Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface;
use Jane\Component\OpenApiCommon\Generator\ExceptionGenerator;
use Jane\Component\OpenApiCommon\Generator\Traits\OptionResolverNormalizationTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Naming\OperationNamingInterface;
use PhpParser\Comment\Doc;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class EndpointGenerator implements EndpointGeneratorInterface
{
    use GetAuthenticationScopesTrait;
    use GetConstructorTrait;
    use GetFetchModeTrait;
    use GetGetBodyTrait;
    use GetGetExtraHeadersTrait;
    use GetGetMethodTrait;
    use GetGetUriTrait;
    use GetOptionsResolverMethodTrait;
    use GetTransformResponseBodyTrait;
    use OptionResolverNormalizationTrait;

    private GuessClass $guessClass;

    public function __construct(
        private readonly OperationNamingInterface $operationNaming,
        private readonly Parameter\BodyParameterGenerator $bodyParameterGenerator,
        private readonly Parameter\NonBodyParameterGenerator $nonBodyParameterGenerator,
        DenormalizerInterface $denormalizer,
        private readonly ExceptionGenerator $exceptionGenerator,
    ) {
        $this->guessClass = new GuessClass(Schema::class, $denormalizer);
    }

    public function createEndpointClass(OperationGuess $operation, Context $context): array
    {
        $naming = new Naming();
        $schema = $context->getCurrentSchema();
        $openApi = $schema->getParsed();
        $endpointName = $this->operationNaming->getEndpointName($operation);

        $schema->addRequiredRuntimeFile($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'BaseEndpoint'));
        $schema->addRequiredRuntimeFile($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'Endpoint'));
        $schema->addRequiredRuntimeFile($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'EndpointTrait'));

        [$constructorMethod, $methodParams, $methodParamsDoc, $pathProperties, $queryParamsInfo] = $this->getConstructor($operation, $context, $this->guessClass, $this->bodyParameterGenerator, $this->nonBodyParameterGenerator);
        [$transformBodyMethod, $outputTypes, $throwTypes, $ghostableResponses] = $this->getTransformResponseBody($operation, $endpointName, $this->guessClass, $this->exceptionGenerator, $context);
        $class = new Stmt\Class_($endpointName, [
            'extends' => new Name\FullyQualified($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'BaseEndpoint')),
            'implements' => [new Name\FullyQualified($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'Endpoint'))],
            'stmts' => array_merge($pathProperties, $constructorMethod === null ? [] : [$constructorMethod], [
                new Stmt\Use_([new Stmt\UseUse(new Name\FullyQualified($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'EndpointTrait')))]),
                $this->getGetMethod($operation),
                $this->getGetUri($operation, $this->guessClass, $openApi instanceof OpenApi ? $openApi : null),
                $this->getGetBody($operation, $context),
            ]),
        ]);

        [$genericCustomQueryResolver, $operationCustomQueryResolver] = $this->customOptionResolvers($operation, $context);
        if ($genericCustomQueryResolver || $operationCustomQueryResolver) {
            $schema->addRequiredRuntimeFile($naming->getRuntimeClassFQCN($schema->getNamespace(), ['Client'], 'CustomQueryResolver'));
        }

        $extraHeadersMethod = $this->getExtraHeadersMethod($openApi, $operation);
        $queryResolverMethod = $this->getOptionsResolverMethod($operation, QueryParameterSubSchema::class, 'getQueryOptionsResolver', $this->guessClass, $this->nonBodyParameterGenerator, $operationCustomQueryResolver, $genericCustomQueryResolver);
        $formResolverMethod = $this->getOptionsResolverMethod($operation, FormDataParameterSubSchema::class, 'getFormOptionsResolver', $this->guessClass, $this->nonBodyParameterGenerator);
        $headerResolverMethod = $this->getOptionsResolverMethod($operation, HeaderParameterSubSchema::class, 'getHeadersOptionsResolver', $this->guessClass, $this->nonBodyParameterGenerator);

        if ($extraHeadersMethod) {
            $class->stmts[] = $extraHeadersMethod;
        }

        foreach ($this->getCollectionStylesMethods($operation, $this->guessClass) as $stylesMethod) {
            $class->stmts[] = $stylesMethod;
        }

        if ($queryResolverMethod) {
            $class->stmts[] = $queryResolverMethod;
        }

        if ($formResolverMethod) {
            $class->stmts[] = $formResolverMethod;
        }

        if (null !== $headerResolverMethod) {
            $class->stmts[] = $headerResolverMethod;
        }

        $class->stmts[] = $transformBodyMethod;
        $class->stmts[] = $this->getAuthenticationScopesMethod($operation);
        $class->stmts[] = $this->getFetchModeMethod($operation);
        $class->stmts[] = $this->getTargetClassMethod($operation, $outputTypes, $ghostableResponses);

        if (true === ($operation->getOperation()->deprecated ?? null)) {
            $class->setDocComment(new Doc("/**\n * @deprecated\n */"));
        }

        $subNamespace = $operation->getSubNamespace();
        $endpointPath = $naming->getArtifactPath($schema->getDirectory(), 'Endpoint', $subNamespace);
        $endpointNamespace = $naming->getEndpointNamespace($schema->getNamespace(), $subNamespace);

        $file = new File(
            $endpointPath . \DIRECTORY_SEPARATOR . $endpointName . '.php',
            new Stmt\Namespace_(
                new Name($endpointNamespace),
                [
                    $class,
                ]
            ),
            'Endpoint'
        );

        $schema->addFile($file);
        $context->dispatch(new FileGeneratedEvent($schema, $file));

        return [$endpointNamespace . '\\' . $endpointName, $methodParams, $methodParamsDoc, $outputTypes, $throwTypes, $queryParamsInfo];
    }
}
