<?php

namespace Jane\Generated\DigitalOcean\Model;

use Jane\Generated\DigitalOcean\Runtime\AdditionalAndPatternProperties;
use Jane\Generated\DigitalOcean\Runtime\AdditionalPropertiesInterface;
class PartnerAttachmentUpdatableAnyOf2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * BGP configurations
     *
     * @var PartnerAttachmentUpdatableAnyOf2Bgp
     */
    public PartnerAttachmentUpdatableAnyOf2Bgp $bgp;
    public function definedProperties(): array
    {
        return ['bgp' => 'bgp'];
    }
}