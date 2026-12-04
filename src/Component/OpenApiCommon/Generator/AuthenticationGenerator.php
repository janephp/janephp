<?php

namespace Jane\Component\OpenApiCommon\Generator;

use Jane\Component\JsonSchema\Event\FileGeneratedEvent;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\File;
use Jane\Component\JsonSchema\Generator\GeneratorInterface;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Generator\UniqueNameRegistry;
use Jane\Component\JsonSchema\Registry\Schema as BaseSchema;
use Jane\Component\OpenApiCommon\Generator\Authentication\AuthenticationGenerator as AuthenticationMethodGenerator;
use Jane\Component\OpenApiCommon\Generator\Authentication\ClassGenerator;
use Jane\Component\OpenApiCommon\Generator\Authentication\ConstructGenerator;
use Jane\Component\OpenApiCommon\Generator\Authentication\GetScopeGenerator;
use Jane\Component\OpenApiCommon\Registry\Schema;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;

class AuthenticationGenerator implements GeneratorInterface
{
    use AuthenticationMethodGenerator;
    use ClassGenerator;
    use ConstructGenerator;
    use GetScopeGenerator;

    protected const REFERENCE = 'Authentication';
    protected const FILE_TYPE_AUTH = 'auth';

    protected Naming $naming;

    public function __construct()
    {
        $this->naming = new Naming();
    }

    protected function getNaming(): Naming
    {
        return $this->naming;
    }

    public function generate(BaseSchema $schema, string $className, Context $context): void
    {
        if ($schema instanceof Schema) {
            $baseNamespace = \sprintf('%s\\%s', $schema->getNamespace(), self::REFERENCE);

            // Scheme names differing only by characters a class name cannot hold
            // (api-key, api_key) give the same class name: the later schemes get a
            // suffix instead of overwriting the first one's file. getScope() keeps
            // the raw scheme name, so the AuthenticationRegistry still tells them apart.
            $classNames = new UniqueNameRegistry();

            $securitySchemes = $schema->getSecuritySchemes();
            foreach ($securitySchemes as $securityScheme) {
                $className = $classNames->reserve($this->getNaming()->getAuthName($securityScheme->getName()), $securityScheme->getName());

                $statements = $this->createConstruct($securityScheme);
                $statements[] = $this->createAuthentication($securityScheme);
                $statements[] = $this->createGetScope($securityScheme);
                $authentication = $this->createClass($className, $statements);

                $namespace = new Stmt\Namespace_(new Name($baseNamespace), [$authentication]);

                $file = new File(\sprintf('%s/%s/%s.php', $schema->getDirectory(), self::REFERENCE, $className), $namespace, self::FILE_TYPE_AUTH);
                $schema->addFile($file);
                $context->dispatch(new FileGeneratedEvent($schema, $file));
            }
        }
    }
}
