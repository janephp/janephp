<?php

namespace Jane\Component\JsonSchema\Generator;

use Jane\Component\JsonSchema\Event\FileGeneratedEvent;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\Comment\Doc;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

class EnumGenerator implements GeneratorInterface
{
    public const FILE_TYPE_ENUM = 'enum';

    public function __construct(
        private readonly ?Naming $naming = null,
    ) {
    }

    public function generate(Schema $schema, string $className, Context $context): void
    {
        $naming = $this->naming ?? new Naming();

        foreach ($schema->getClasses() as $class) {
            if (!$class instanceof EnumGuess) {
                continue;
            }

            $subNamespace = $class->getSubNamespace();
            $namespace = $naming->getModelNamespace($schema->getNamespace(), $subNamespace);
            $enum = $this->createEnum($class);

            $namespaceStmt = new Stmt\Namespace_(new Name($namespace), [$enum]);
            $file = new File($naming->getArtifactPath($schema->getDirectory(), 'Model', $subNamespace) . '/' . $class->getName() . '.php', $namespaceStmt, self::FILE_TYPE_ENUM);
            $schema->addFile($file);
            $context->dispatch(new FileGeneratedEvent($schema, $file));
        }
    }

    protected function createEnum(EnumGuess $enumGuess): Stmt\Enum_
    {
        $cases = [];
        $caseNames = $enumGuess->getCaseNames();

        foreach (array_values($enumGuess->getValues()) as $index => $value) {
            $cases[] = new Stmt\EnumCase(
                $caseNames[$index],
                'string' === $enumGuess->getBackingType()
                    ? new Scalar\String_((string) $value)
                    : new Scalar\Int_((int) $value)
            );
        }

        $attributes = [];

        if ($enumGuess->isDeprecated()) {
            $attributes['comments'] = [new Doc(<<<EOD
/**
 * @deprecated
 */
EOD
            )];
        }

        return new Stmt\Enum_(
            $enumGuess->getName(),
            [
                'scalarType' => new Identifier($enumGuess->getBackingType()),
                'stmts' => $cases,
            ],
            $attributes
        );
    }
}
