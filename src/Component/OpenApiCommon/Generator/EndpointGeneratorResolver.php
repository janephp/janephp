<?php

namespace Jane\Component\OpenApiCommon\Generator;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;

/**
 * Turns the `endpoint-generator` option into an endpoint generator: an
 * instance is used as is, a class name is built with the constructor
 * arguments of the OpenAPI version being generated.
 *
 * @internal
 */
final class EndpointGeneratorResolver
{
    /** The base endpoint generator of each OpenAPI version, whose constructor arguments differ */
    private const VERSION_GENERATORS = [
        'Jane\Component\OpenApi2\Generator\EndpointGenerator' => 'OpenAPI 2.0',
        'Jane\Component\OpenApi3\Generator\EndpointGenerator' => 'OpenAPI 3.0',
        'Jane\Component\OpenApi31\Generator\EndpointGenerator' => 'OpenAPI 3.1',
    ];

    /**
     * @param class-string<EndpointGeneratorInterface> $versionGenerator the base endpoint generator of the version being generated
     * @param list<mixed>                              $arguments        the constructor arguments of $versionGenerator
     *
     * @throws InvalidOptionException when the class does not exist, is no endpoint generator, or is built for another OpenAPI version
     */
    public static function resolve(EndpointGeneratorInterface|string $endpointGenerator, string $versionGenerator, array $arguments): EndpointGeneratorInterface
    {
        if ($endpointGenerator instanceof EndpointGeneratorInterface) {
            return $endpointGenerator;
        }

        if (!class_exists($endpointGenerator)) {
            throw new InvalidOptionException(\sprintf('Unknown generator class %s', $endpointGenerator));
        }

        if (!is_a($endpointGenerator, EndpointGeneratorInterface::class, true)) {
            throw new InvalidOptionException(\sprintf('Class %s does not implement %s', $endpointGenerator, EndpointGeneratorInterface::class));
        }

        $version = self::VERSION_GENERATORS[$versionGenerator] ?? $versionGenerator;

        foreach (self::VERSION_GENERATORS as $otherGenerator => $otherVersion) {
            if ($otherGenerator !== $versionGenerator && !is_a($endpointGenerator, $versionGenerator, true) && is_a($endpointGenerator, $otherGenerator, true)) {
                throw new InvalidOptionException(\sprintf('Endpoint generator %s is built for %s, not %s: extend %s.', $endpointGenerator, $otherVersion, $version, $versionGenerator));
            }
        }

        try {
            return new $endpointGenerator(...$arguments);
        } catch (\TypeError|\ArgumentCountError $exception) {
            throw new InvalidOptionException(\sprintf('Endpoint generator %s cannot be built with the constructor arguments of %s (%s): extend %s.', $endpointGenerator, $versionGenerator, $exception->getMessage(), $versionGenerator), 0, $exception);
        }
    }
}
