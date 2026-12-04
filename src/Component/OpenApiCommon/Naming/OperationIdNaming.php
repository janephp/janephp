<?php

namespace Jane\Component\OpenApiCommon\Naming;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Tools\InflectorTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\String\Slugger\SluggerInterface;

class OperationIdNaming implements OperationNamingInterface
{
    use InflectorTrait;

    private SluggerInterface $slugger;
    private Naming $naming;

    public function __construct()
    {
        $this->slugger = new AsciiSlugger();
        $this->naming = new Naming();
    }

    public function getFunctionName(OperationGuess $operation): string
    {
        $name = $this->getInflector()->camelize($this->slugger->slug((string) ($operation->getOperation()->operationId ?? null)));

        // a PHP method name cannot start with a digit ("123start")
        if (is_numeric(substr($name, 0, 1))) {
            $name = '_' . $name;
        }

        return $name;
    }

    public function getEndpointName(OperationGuess $operation): string
    {
        $operationId = (string) ($operation->getOperation()->operationId ?? null);
        $operationId = $this->slugger->slug($operationId, '-');

        return $this->naming->fixReservedClassName($this->getInflector()->classify($operationId));
    }
}
