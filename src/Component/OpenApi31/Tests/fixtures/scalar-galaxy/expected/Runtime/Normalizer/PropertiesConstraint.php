<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
/**
 * Validates the values of the properties matched by "patternProperties", and of
 * the properties that are neither declared nor matched ("additionalProperties").
 */
class PropertiesConstraint extends Constraint
{
    public string $message = 'This field was not expected.';
    /**
     * @param list<string>                    $declared   names of the declared properties
     * @param array<string, list<Constraint>> $patterns   constraints of the values whose key matches the regex
     * @param list<Constraint>|false|null     $additional constraints of the other values, false to refuse them, null to allow them
     * @param string[]|null                   $groups
     */
    public function __construct(public array $declared = [], public array $patterns = [], public array|false|null $additional = null, ?string $message = null, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct(null, $groups, $payload);
        $this->message = $message ?? $this->message;
    }
}