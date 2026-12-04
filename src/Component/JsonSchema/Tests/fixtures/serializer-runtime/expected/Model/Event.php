<?php

namespace Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Model;

class Event
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var \DateTime
     */
    public \DateTime $at;
    /**
     * @var Location
     */
    public Location $location;
}