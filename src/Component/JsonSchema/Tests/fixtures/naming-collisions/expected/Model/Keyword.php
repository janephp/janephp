<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NamingCollisions\Model;

enum Keyword : string
{
    case ValueClass = 'class';
    case ValueClass2 = 'CLASS';
    case Static = 'static';
}