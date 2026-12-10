<?php

namespace Jane\Component\OpenApi3\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\OpenApi3\JsonSchema\Model\APIKeySecurityScheme;
use Jane\Component\OpenApi3\JsonSchema\Model\HTTPSecurityScheme;
use Jane\Component\OpenApi3\JsonSchema\Model\OAuth2SecurityScheme;
use Jane\Component\OpenApi3\JsonSchema\Model\OpenIdConnectSecurityScheme;
use Jane\Component\OpenApiCommon\Guesser\Guess\SecuritySchemeGuess;
use Jane\Component\OpenApiCommon\Guesser\SecuritySchemeWarningTrait;
use Jane\Component\OpenApiCommon\Registry\Schema;

class SecurityGuesser implements GuesserInterface, ClassGuesserInterface
{
    use SecuritySchemeWarningTrait;

    public function supportObject($object): bool
    {
        return ($object instanceof APIKeySecurityScheme || $object instanceof HTTPSecurityScheme || $object instanceof OAuth2SecurityScheme || $object instanceof OpenIdConnectSecurityScheme) && \in_array($object->type, SecuritySchemeGuess::getAvailableTypes());
    }

    /**
     * @param APIKeySecurityScheme|HTTPSecurityScheme|OAuth2SecurityScheme|OpenIdConnectSecurityScheme $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if (!\in_array($object->type, [SecuritySchemeGuess::TYPE_HTTP, SecuritySchemeGuess::TYPE_API_KEY])) {
            $this->warnUnsupportedSecurityType($registry, $name, (string) $object->type);

            return;
        }

        $securitySchemeGuess = new SecuritySchemeGuess($name, $object, $object instanceof HTTPSecurityScheme ? $name : $object->name, $object->type);
        switch ($securitySchemeGuess->getType()) {
            case SecuritySchemeGuess::TYPE_HTTP:
                $scheme = ($object->scheme ?? null) ?? SecuritySchemeGuess::SCHEME_BEARER;
                $scheme = ucfirst(mb_strtolower($scheme));
                $securitySchemeGuess->setScheme($scheme);
                $this->warnUnsupportedHttpScheme($registry, $name, $scheme);
                break;
            case SecuritySchemeGuess::TYPE_API_KEY:
                $securitySchemeGuess->setIn($object->in ?? null);
                break;
        }

        /** @var Schema $schema */
        $schema = $registry->getSchema($reference);
        $schema->addSecurityScheme($reference, $securitySchemeGuess);
    }
}
