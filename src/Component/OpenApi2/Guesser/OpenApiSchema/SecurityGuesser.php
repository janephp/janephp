<?php

namespace Jane\Component\OpenApi2\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\OpenApi2\JsonSchema\Model\ApiKeySecurity;
use Jane\Component\OpenApi2\JsonSchema\Model\BasicAuthenticationSecurity;
use Jane\Component\OpenApi2\JsonSchema\Model\Oauth2AccessCodeSecurity;
use Jane\Component\OpenApi2\JsonSchema\Model\Oauth2ApplicationSecurity;
use Jane\Component\OpenApi2\JsonSchema\Model\Oauth2ImplicitSecurity;
use Jane\Component\OpenApi2\JsonSchema\Model\Oauth2PasswordSecurity;
use Jane\Component\OpenApiCommon\Guesser\Guess\SecuritySchemeGuess;
use Jane\Component\OpenApiCommon\Guesser\SecuritySchemeWarningTrait;
use Jane\Component\OpenApiCommon\Registry\Schema;

class SecurityGuesser implements GuesserInterface, ClassGuesserInterface
{
    use SecuritySchemeWarningTrait;

    /** The Swagger 2.0 HTTP basic authentication type */
    private const TYPE_BASIC = 'basic';

    public function supportObject($object): bool
    {
        return $object instanceof ApiKeySecurity
            || $object instanceof BasicAuthenticationSecurity
            || $object instanceof Oauth2AccessCodeSecurity
            || $object instanceof Oauth2ApplicationSecurity
            || $object instanceof Oauth2ImplicitSecurity
            || $object instanceof Oauth2PasswordSecurity;
    }

    /**
     * @param ApiKeySecurity|BasicAuthenticationSecurity|Oauth2AccessCodeSecurity|Oauth2ApplicationSecurity|Oauth2ImplicitSecurity|Oauth2PasswordSecurity $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        $securitySchemeGuess = match ($object->type ?? null) {
            SecuritySchemeGuess::TYPE_API_KEY => new SecuritySchemeGuess($name, $object, $object->name, SecuritySchemeGuess::TYPE_API_KEY),
            // Sent as the OpenAPI 3 `http` type with the `basic` scheme.
            self::TYPE_BASIC => new SecuritySchemeGuess($name, $object, $name, SecuritySchemeGuess::TYPE_HTTP),
            default => null,
        };

        if (null === $securitySchemeGuess) {
            $this->warnUnsupportedSecurityType($registry, $name, (string) ($object->type ?? null));

            return;
        }

        if (SecuritySchemeGuess::TYPE_API_KEY === $securitySchemeGuess->getType()) {
            $securitySchemeGuess->setIn($object->in ?? null);
        } else {
            $securitySchemeGuess->setScheme(SecuritySchemeGuess::SCHEME_BASIC);
        }

        /** @var Schema $schema */
        $schema = $registry->getSchema($reference);
        $schema->addSecurityScheme($reference, $securitySchemeGuess);
    }
}
