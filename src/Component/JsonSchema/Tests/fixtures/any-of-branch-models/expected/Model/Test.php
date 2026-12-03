<?php

namespace Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model;

class Test
{
    /**
     * @var TestCredentialsAnyOf0|TestCredentialsAnyOf1|Certificate
     */
    public $credentials;
    /**
     * @var TestPaymentOneOf0|TestPaymentOneOf1|Certificate
     */
    public $payment;
    /**
     * @var TestShape
     */
    public TestShape $shape;
}