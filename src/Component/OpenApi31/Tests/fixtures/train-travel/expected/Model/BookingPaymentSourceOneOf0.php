<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model;

use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\AdditionalPropertiesInterface;
class BookingPaymentSourceOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $object;
    /**
     * Cardholder's full name as it appears on the card.
     *
     * @var string
     */
    public string $name;
    /**
     * The card number, as a string without any separators. On read all but the last four digits will be masked for security.
     *
     * @var string
     */
    public string $number;
    /**
     * Card security code, 3 or 4 digits usually found on the back of the card.
     *
     * @var string
     */
    public string $cvc;
    /**
     * Two-digit number representing the card's expiration month.
     *
     * @var int
     */
    public int $expMonth;
    /**
     * Four-digit number representing the card's expiration year.
     *
     * @var int
     */
    public int $expYear;
    /**
     * @var string
     */
    public string $addressLine1;
    /**
     * @var string
     */
    public string $addressLine2;
    /**
     * @var string
     */
    public string $addressCity;
    /**
     * @var string
     */
    public string $addressCountry;
    /**
     * @var string
     */
    public string $addressPostCode;
    public function definedProperties(): array
    {
        return ['object' => 'object', 'name' => 'name', 'number' => 'number', 'cvc' => 'cvc', 'expMonth' => 'exp_month', 'expYear' => 'exp_year', 'addressLine1' => 'address_line1', 'addressLine2' => 'address_line2', 'addressCity' => 'address_city', 'addressCountry' => 'address_country', 'addressPostCode' => 'address_post_code'];
    }
}