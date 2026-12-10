<?php

namespace Jane\Component\OpenApiCommon\Guesser;

use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\OpenApiCommon\Guesser\Guess\SecuritySchemeGuess;

trait SecuritySchemeWarningTrait
{
    private function warnUnsupportedSecurityType(Registry $registry, string $name, string $type): void
    {
        $registry->addWarning(\sprintf('The security scheme "%s" (type "%s") is not supported: no authentication class is generated for it. Authenticate its requests yourself, with a decorator in the $additionalPlugins of Client::create() for example.', $name, $type));
    }

    private function warnUnsupportedHttpScheme(Registry $registry, string $name, ?string $scheme): void
    {
        if (\in_array($scheme, [SecuritySchemeGuess::SCHEME_BEARER, SecuritySchemeGuess::SCHEME_BASIC], true)) {
            return;
        }

        $registry->addWarning(\sprintf('The security scheme "%s" uses the HTTP "%s" authentication scheme, which is not supported: its authentication class sends no credentials.', $name, $scheme));
    }
}
