<?php

namespace Jane\Component\OpenApiCommon\Guesser;

/**
 * Reads an OpenAPI `security` list while keeping its structure: the list holds
 * alternatives (logical OR), each requirement object holds schemes that must
 * all be applied together (logical AND).
 */
trait SecurityRequirementsTrait
{
    /**
     * @param iterable<mixed>|null $security
     *
     * @return list<list<string>>|null null when no `security` is declared (inherit), otherwise one list of scheme names per alternative;
     *                                 `[]` removes security and an empty alternative (`{}`) means anonymous access is allowed
     */
    protected function resolveSecurityRequirements(?iterable $security): ?array
    {
        if (null === $security) {
            return null;
        }

        $requirements = [];
        $seen = [];
        foreach ($security as $requirement) {
            $schemes = [];
            if (!is_iterable($requirement)) {
                $requirement = \is_object($requirement) ? get_object_vars($requirement) : [];
            }

            foreach ($requirement as $scheme => $_) {
                $schemes[] = (string) $scheme;
            }

            $key = $schemes;
            sort($key);
            $key = implode("\0", $key);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $requirements[] = $schemes;
        }

        return $requirements;
    }
}
