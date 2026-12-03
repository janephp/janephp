<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model;

use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\AdditionalPropertiesInterface;
class BookingPaymentSourceOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $object;
    /**
     * @var string
     */
    public string $name;
    /**
     * The account number for the bank account, in string form. Must be a current account.
     *
     * @var string
     */
    public string $number;
    /**
     * The sort code for the bank account, in string form. Must be a six-digit number.
     *
     * @var string
     */
    public string $sortCode;
    /**
     * The type of entity that holds the account. This can be either `individual` or `company`.
     *
     * @var string
     */
    public string $accountType;
    /**
     * The name of the bank associated with the routing number.
     *
     * @var string
     */
    public string $bankName;
    /**
     * Two-letter country code (ISO 3166-1 alpha-2).
     *
     * @var string
     */
    public string $country;
    public function definedProperties(): array
    {
        return ['object' => 'object', 'name' => 'name', 'number' => 'number', 'sortCode' => 'sort_code', 'accountType' => 'account_type', 'bankName' => 'bank_name', 'country' => 'country'];
    }
}