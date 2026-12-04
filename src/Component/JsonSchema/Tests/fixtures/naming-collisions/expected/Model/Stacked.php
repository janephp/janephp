<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NamingCollisions\Model;

enum Stacked : string
{
    case AB = 'a-b';
    case AB2 = 'a_b';
    case AB3 = 'a.b';
    case AB4 = 'a b';
}