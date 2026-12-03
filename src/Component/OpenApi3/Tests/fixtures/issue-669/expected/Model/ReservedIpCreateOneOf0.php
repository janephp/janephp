<?php

namespace Jane\Generated\DigitalOcean\Model;

use Jane\Generated\DigitalOcean\Runtime\AdditionalAndPatternProperties;
use Jane\Generated\DigitalOcean\Runtime\AdditionalPropertiesInterface;
class ReservedIpCreateOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The ID of the Droplet that the reserved IP will be assigned to.
     *
     * @var int
     */
    public int $dropletId;
    public function definedProperties(): array
    {
        return ['dropletId' => 'droplet_id'];
    }
}