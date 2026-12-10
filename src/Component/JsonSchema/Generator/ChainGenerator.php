<?php

namespace Jane\Component\JsonSchema\Generator;

use Jane\Component\JsonSchema\Event\GeneratingEndedEvent;
use Jane\Component\JsonSchema\Event\GeneratingStartedEvent;
use Jane\Component\JsonSchema\Event\GenerationEndedEvent;
use Jane\Component\JsonSchema\Event\GenerationStartedEvent;
use Jane\Component\JsonSchema\Event\GenerationWarningEvent;
use Jane\Component\JsonSchema\Event\GuessingEndedEvent;
use Jane\Component\JsonSchema\Event\GuessingStartedEvent;
use Jane\Component\JsonSchema\Event\SchemaEndedEvent;
use Jane\Component\JsonSchema\Event\SchemaStartedEvent;
use Jane\Component\JsonSchema\Exception\GenerationFailedException;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

abstract class ChainGenerator
{
    /** @var GeneratorInterface[] */
    private array $generators = [];

    protected EventDispatcherInterface $dispatcher;

    /** Number of registry warnings already dispatched */
    private int $dispatchedWarnings = 0;

    public function addGenerator(GeneratorInterface $generator): void
    {
        $this->generators[] = $generator;
    }

    abstract protected function createContext(Registry $registry): Context;

    public function generate(Registry $registry): void
    {
        $startedAt = hrtime(true);
        $this->dispatchedWarnings = 0;
        $this->dispatcher->dispatch(new GenerationStartedEvent($registry));

        $this->dispatcher->dispatch(new GuessingStartedEvent());
        $context = $this->createContext($registry);
        $this->dispatcher->dispatch(new GuessingEndedEvent());
        $this->dispatchWarnings($registry);

        foreach ($registry->getSchemas() as $schema) {
            $context->setCurrentSchema($schema);
            $this->dispatcher->dispatch(new SchemaStartedEvent($schema));
            $this->dispatcher->dispatch(new GeneratingStartedEvent());

            foreach ($this->generators as $generator) {
                try {
                    $generator->generate($schema, $schema->getRootName(), $context);
                } catch (JaneExceptionInterface $exception) {
                    throw $exception;
                } catch (\Throwable $exception) {
                    throw new GenerationFailedException($context->getCurrentSchema()->getOrigin(), $exception);
                }
            }

            $this->dispatcher->dispatch(new GeneratingEndedEvent());
            $this->dispatchWarnings($registry);
            $this->dispatcher->dispatch(new SchemaEndedEvent($schema));
        }

        $this->dispatcher->dispatch(new GenerationEndedEvent($registry, (hrtime(true) - $startedAt) / 1e9));
    }

    /**
     * Dispatches the warnings the registry got since the last call.
     */
    private function dispatchWarnings(Registry $registry): void
    {
        $warnings = $registry->getWarnings();

        foreach (\array_slice($warnings, $this->dispatchedWarnings) as $warning) {
            $this->dispatcher->dispatch(new GenerationWarningEvent($warning));
        }

        $this->dispatchedWarnings = \count($warnings);
    }
}
