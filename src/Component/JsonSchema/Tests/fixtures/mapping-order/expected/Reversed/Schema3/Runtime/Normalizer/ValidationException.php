<?php

namespace Jane\Component\JsonSchema\Tests\Expected\MappingOrder\Reversed\Schema3\Runtime\Normalizer;

use RuntimeException;
use Symfony\Component\Validator\ConstraintViolationListInterface;
class ValidationException extends RuntimeException
{
    public function __construct(private readonly ConstraintViolationListInterface $violationList)
    {
        parent::__construct(sprintf('Model validation failed with %d errors.', $violationList->count()), 400);
    }
    public function getViolationList(): ConstraintViolationListInterface
    {
        return $this->violationList;
    }
}