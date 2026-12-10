<?php

namespace Jane\Component\JsonSchema\Tests\Event;

use Jane\Component\JsonSchema\Event\GenerationWarningEvent;
use Jane\Component\JsonSchema\Generator\ChainGenerator;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\GeneratorInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;

class GenerationWarningEventTest extends TestCase
{
    public function testEachWarningIsDispatchedOnce(): void
    {
        $registry = new Registry();
        $registry->addSchema(new Schema('one.json', 'Jane\Test\One', '/tmp/one', 'One'));
        $registry->addSchema(new Schema('two.json', 'Jane\Test\Two', '/tmp/two', 'Two'));

        $dispatcher = new EventDispatcher();
        $messages = [];
        $dispatcher->addListener(GenerationWarningEvent::class, static function (GenerationWarningEvent $event) use (&$messages): void {
            $messages[] = $event->getMessage();
        });

        $chainGenerator = new class($dispatcher) extends ChainGenerator {
            public function __construct(EventDispatcher $dispatcher)
            {
                $this->dispatcher = $dispatcher;
            }

            protected function createContext(Registry $registry): Context
            {
                $registry->addWarning('guessing');
                $registry->addWarning('guessing');

                return new Context($registry, true, $this->dispatcher);
            }
        };
        $chainGenerator->addGenerator(new class() implements GeneratorInterface {
            public function generate(Schema $schema, string $className, Context $context): void
            {
                $context->getRegistry()->addWarning('generating ' . $className);
                $context->getRegistry()->addWarning('every schema');
            }
        });

        $chainGenerator->generate($registry);

        self::assertSame(['guessing', 'generating One', 'every schema', 'generating Two'], $messages);
        self::assertSame($messages, $registry->getWarnings());
    }
}
