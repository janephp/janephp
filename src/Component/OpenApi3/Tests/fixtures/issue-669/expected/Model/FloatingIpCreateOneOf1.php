<?php

namespace Jane\Generated\DigitalOcean\Model;

use Jane\Generated\DigitalOcean\Runtime\AdditionalAndPatternProperties;
use Jane\Generated\DigitalOcean\Runtime\AdditionalPropertiesInterface;
class FloatingIpCreateOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The slug identifier for the region the floating IP will be reserved to.
     *
     * @var string
     */
    public string $region;
    /**
     * The UUID of the project to which the floating IP will be assigned.
     *
     * @var string
     */
    public string $projectId;
    public function definedProperties(): array
    {
        return ['region' => 'region', 'projectId' => 'project_id'];
    }
}