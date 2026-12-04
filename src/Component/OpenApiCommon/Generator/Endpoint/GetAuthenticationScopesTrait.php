<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait GetAuthenticationScopesTrait
{
    /**
     * Generates getAuthenticationScopes(), returning one list of scheme names per
     * alternative security requirement: the runtime applies a single alternative.
     */
    public function getAuthenticationScopesMethod(OperationGuess $operation): Stmt\ClassMethod
    {
        $requirements = [];
        foreach ($operation->getSecurityRequirements() as $requirement) {
            $schemes = [];
            foreach ($requirement as $scheme) {
                $schemes[] = new Expr\ArrayItem(new Scalar\String_($scheme));
            }

            $requirements[] = new Expr\ArrayItem(new Expr\Array_($schemes));
        }

        return new Stmt\ClassMethod('getAuthenticationScopes', [
            'flags' => Modifiers::PUBLIC,
            'returnType' => new Name('array'),
            'stmts' => [new Stmt\Return_(new Expr\Array_($requirements))],
        ]);
    }
}
