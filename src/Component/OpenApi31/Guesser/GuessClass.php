<?php

namespace Jane\Component\OpenApi31\Guesser;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\JsonSchema\Model\Parameter;
use Jane\Component\OpenApiCommon\Guesser\GuessClass as BaseGuessClass;

class GuessClass extends BaseGuessClass
{
    public function resolveParameter(Reference $parameter)
    {
        // A parameter reference can target another reference: follow the chain to the parameter,
        // a cycle stops on the reference that closes it
        $visited = [];
        do {
            $visited[(string) $parameter->getMergedUri()] = true;
            $parameter = $parameter->resolve(fn ($value) => $this->denormalizer->denormalize($value, Parameter::class, 'json', [
                'document-origin' => (string) $parameter->getMergedUri()->withFragment(''),
            ]));
        } while ($parameter instanceof Reference && !isset($visited[(string) $parameter->getMergedUri()]));

        return $parameter;
    }
}
