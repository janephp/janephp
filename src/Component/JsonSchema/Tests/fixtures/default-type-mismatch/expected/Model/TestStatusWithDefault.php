<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model;

enum TestStatusWithDefault : string
{
    case Active = 'active';
    case Inactive = 'inactive';
}