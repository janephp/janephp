<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model;

enum TestStatusWithUnknownDefault : string
{
    case Active = 'active';
    case Inactive = 'inactive';
}