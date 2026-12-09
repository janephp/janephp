<?php

namespace Jane\Component\JsonSchema\Guesser\Guess;

class Property
{
    use ValidatorGuessTrait;

    /** @var string Used for generate class properties */
    private string $phpName;
    private bool $readOnly;
    private bool $writeOnly;
    private bool $deprecated = false;
    private bool $required;
    /** @var string Used for generate getter/setter name */
    private string $accessorName;

    public function __construct(
        private readonly object $object,
        private readonly string $name,
        private readonly string $reference,
        private readonly bool $nullable = false,
        bool $required = false,
        private ?Type $type = null,
        private readonly ?string $description = null,
        private readonly mixed $default = null,
        ?bool $readOnly = null,
        ?bool $writeOnly = null,
    ) {
        $this->required = $required;
        $this->readOnly = $readOnly ?? false;
        $this->writeOnly = $writeOnly ?? false;
    }

    public function setPhpName(string $name): void
    {
        $this->phpName = $name;
    }

    public function getPhpName(): string
    {
        return $this->phpName;
    }

    public function setAccessorName(string $name): void
    {
        $this->accessorName = $name;
    }

    public function getAccessorName(): string
    {
        return $this->accessorName;
    }

    public function getObject(): object
    {
        return $this->object;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function isNullable(): bool
    {
        return $this->nullable;
    }

    /**
     * Tell whether the generated property, getter, setter and (de)normalizer must accept null.
     */
    public function acceptsNull(bool $strict): bool
    {
        return !$strict || $this->nullable || $this->getType()->canBeNull();
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    /**
     * Mark the property as required by a schema other than the one declaring it, such as the
     * `required` list of an allOf wrapper or of another allOf member.
     */
    public function setRequired(bool $required): void
    {
        $this->required = $required;
    }

    public function getType(): Type
    {
        return $this->type;
    }

    public function setType(Type $type): void
    {
        $this->type = $type;
    }

    public function getDescription(): string
    {
        return (string) $this->description;
    }

    public function getDefault()
    {
        return $this->default;
    }

    public function isReadOnly(): bool
    {
        return $this->readOnly;
    }

    public function isWriteOnly(): bool
    {
        return $this->writeOnly;
    }

    public function setDeprecated(bool $deprecated): void
    {
        $this->deprecated = $deprecated;
    }

    public function isDeprecated(): bool
    {
        return $this->deprecated;
    }
}
