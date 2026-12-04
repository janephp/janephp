<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model;

class Test
{
    /**
     * @var \DateTime
     */
    public \DateTime $dateTime;
    /**
     * @var \DateTime
     */
    public \DateTime $date;
    /**
     * @var Status
     */
    public Status $status = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Status::Active;
    /**
     * @var TestStatusWithDefault
     */
    public TestStatusWithDefault $statusWithDefault = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestStatusWithDefault::Inactive;
    /**
     * @var TestStatusWithUnknownDefault
     */
    public TestStatusWithUnknownDefault $statusWithUnknownDefault;
    /**
     * @var TestPriority
     */
    public TestPriority $priority = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestPriority::Value2;
    /**
     * @var int
     */
    public int $integerWithString;
    /**
     * @var int
     */
    public int $integerWithNumericString = 42;
    /**
     * @var bool
     */
    public bool $booleanWithString;
    /**
     * @var bool
     */
    public bool $booleanWithStringFalse = false;
    /**
     * @var float
     */
    public float $numberWithInteger = 1.0;
    /**
     * @var string
     */
    public string $stringWithBoolean;
    /**
     * @var string
     */
    public string $requiredWithDefault = 'always sent';
}