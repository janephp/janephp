<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model;

enum Status : string
{
    case Active = 'active';
    case Inactive = 'inactive';
}