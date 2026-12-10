<?php

namespace Jane\Component\JsonSchema;

use Jane\Component\JsonSchema\Event\PropertyGuessedEvent;
use Jane\Component\JsonSchema\Exception\CouldNotParseSchemaException;
use Jane\Component\JsonSchema\Exception\GenerationListenerException;
use Jane\Component\JsonSchema\Generator\ChainGenerator;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\EnumGenerator;
use Jane\Component\JsonSchema\Generator\ModelGenerator;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Generator\NormalizerGenerator;
use Jane\Component\JsonSchema\Generator\Options;
use Jane\Component\JsonSchema\Generator\RuntimeGenerator;
use Jane\Component\JsonSchema\Generator\ValidatorGenerator;
use Jane\Component\JsonSchema\Guesser\ChainGuesser;
use Jane\Component\JsonSchema\Guesser\ClassFingerprinter;
use Jane\Component\JsonSchema\Guesser\Guess\NonObjectGuessInterface;
use Jane\Component\JsonSchema\Guesser\JsonSchema\JsonSchemaGuesserFactory;
use Jane\Component\JsonSchema\Guesser\Validator\ChainValidatorFactory;
use Jane\Component\JsonSchema\JsonSchema\Normalizer\JaneObjectNormalizer;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchemaRuntime\ReferenceResolver;
use Jane\Component\JsonSchemaRuntime\SchemaIdentifiers;
use PhpParser\ParserFactory;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Serializer\Encoder\JsonDecode;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;

class Jane extends ChainGenerator
{
    public function __construct(
        private readonly SerializerInterface $serializer,
        private readonly ChainGuesser $chainGuesser,
        private readonly Naming $naming,
        private readonly ChainValidatorFactory $chainValidatorFactory,
        ?EventDispatcherInterface $dispatcher = null,
        private readonly bool $strict = true,
    ) {
        $this->dispatcher = $dispatcher ?? new EventDispatcher();
    }

    public function createContext(Registry $registry): Context
    {
        // List of schemas can evolve, but we don't want to generate new schema dynamically added, so we "clone" the array
        // to have a fixed list of schemas
        $schemas = array_values($registry->getSchemas());

        $registry->startDeferringMappedReferences();

        // Every mapped document declares its "$id"s and anchors before any reference is resolved, so a reference
        // to one declared in another mapped document reaches it
        $identifiers = new SchemaIdentifiers(ReferenceResolver::default());
        $documents = [];

        foreach ($schemas as $index => $schema) {
            $documents[$index] = $this->readSchema($schema->getOrigin());
            $identifiers->index(json_decode($documents[$index], false), $identifiers->documentKey($schema->getOrigin()));
        }

        /** @var Schema $schema */
        foreach ($schemas as $index => $schema) {
            $contents = $identifiers->processJson($documents[$index], $identifiers->documentKey($schema->getOrigin()));
            $jsonSchema = $this->serializer->deserialize($contents, 'Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema', 'json', [
                'document-origin' => $schema->getOrigin(),
            ]);

            if ($jsonSchema instanceof Reference) {
                // A root "$ref" makes the document a Reference, which hides its definitions: guess the
                // reference (its target in another document gets the root class), then the document
                // without its "$ref"
                $this->chainGuesser->guessClass($jsonSchema, $schema->getRootName(), $schema->getOrigin() . '#', $registry);

                $data = json_decode($contents, true, 512, \JSON_THROW_ON_ERROR);
                unset($data['$ref']);
                $jsonSchema = $this->serializer->deserialize(json_encode($data, \JSON_THROW_ON_ERROR), 'Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema', 'json', [
                    'document-origin' => $schema->getOrigin(),
                ]);
            }

            $this->chainGuesser->guessClass($jsonSchema, $schema->getRootName(), $schema->getOrigin() . '#', $registry);
        }

        foreach ($registry->stopDeferringMappedReferences() as [$reference, $name, $referringReference]) {
            $this->chainGuesser->guessClass($reference, $name, $referringReference, $registry);
        }

        foreach ($registry->getSchemas() as $schema) {
            $schema->deduplicateClassNames((new ClassFingerprinter($this->chainGuesser, $registry, $schema->getRootName()))(...));
        }

        $chainValidator = $this->chainValidatorFactory->create($this->naming, $registry, $this->serializer);

        foreach ($registry->getSchemas() as $schema) {
            foreach ($schema->getClasses() as $class) {
                if ($class instanceof NonObjectGuessInterface) {
                    continue;
                }

                $properties = $this->chainGuesser->guessProperties($class->getObject(), $schema->getRootName(), $class->getReference(), $registry);

                $names = [];
                foreach ($properties as $property) {
                    $deduplicatedName = $this->naming->getDeduplicatedName($property->getName(), $names);

                    $property->setAccessorName($deduplicatedName);
                    $property->setPhpName($this->naming->getPropertyName($deduplicatedName));

                    $property->setType($this->chainGuesser->guessType($property->getObject(), $property->getName(), $property->getReference(), $registry));

                    try {
                        $this->dispatcher->dispatch(new PropertyGuessedEvent($schema, $class, $property));
                    } catch (\Throwable $exception) {
                        throw GenerationListenerException::forPropertyGuessed($class, $property, $exception);
                    }
                }

                $class->setProperties($properties);

                $extensionsTypes = [];
                foreach ($class->getExtensionsObject() as $pattern => $extensionData) {
                    $extensionsTypes[$pattern] = $this->chainGuesser->guessType($extensionData['object'], $class->getName(), $extensionData['reference'], $registry);
                }
                $class->setExtensionsType($extensionsTypes);
                // after the extension types: they are relations too
                $schema->addClassRelations($class);

                $chainValidator->guess($class->getObject(), $class->getName(), $class);
            }
        }

        return new Context($registry, $this->strict, $this->dispatcher);
    }

    /**
     * @throws CouldNotParseSchemaException when the file cannot be read or is not valid JSON
     */
    private function readSchema(string $origin): string
    {
        $contents = @file_get_contents($origin);

        if (false === $contents) {
            throw new CouldNotParseSchemaException(\sprintf('Could not read JSON Schema "%s": %s', $origin, error_get_last()['message'] ?? 'unknown error'));
        }

        try {
            json_decode($contents, false, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw CouldNotParseSchemaException::fromJsonError($origin, $contents, $exception);
        }

        return $contents;
    }

    public static function build(array $options = [], ?EventDispatcherInterface $dispatcher = null): self
    {
        $options = Options::fromArray($options);
        ReferenceResolver::default()->applyOptions($options->toArray());

        $chainValidatorFactory = new ChainValidatorFactory(
            $options->fullDateFormat,
            $options->dateFormat,
            $options->dateInputFormat,
        );
        foreach ($options->validators as $validator) {
            $chainValidatorFactory->addValidator($validator);
        }

        $serializer = self::buildSerializer();
        $chainGuesser = JsonSchemaGuesserFactory::create($serializer, $options->toArray(), $chainValidatorFactory);
        $naming = new Naming();
        $parser = (new ParserFactory())->createForHostVersion();

        $self = new self($serializer, $chainGuesser, $naming, $chainValidatorFactory, $dispatcher, $options->strict);
        $self->addGenerator(new ModelGenerator($naming, $parser));
        $self->addGenerator(new NormalizerGenerator($naming, $parser, $options->reference, $options->useCacheableSupportsMethod ?? false, $options->skipNullValues, $options->skipRequiredFields, $options->validation, $options->includeNullValue));
        // Before the runtime generator: the validators require the runtime constraints they use.
        if (false !== $options->validation) {
            $self->addGenerator(new ValidatorGenerator($naming, $options->defaultAdditionalProperties));
        }
        $self->addGenerator(new RuntimeGenerator($naming, $parser));
        if ($options->enumsAsObjects) {
            $self->addGenerator(new EnumGenerator());
        }

        return $self;
    }

    public static function buildSerializer(): SerializerInterface|NormalizerInterface|DenormalizerInterface
    {
        $encoders = [new JsonEncoder(new JsonEncode([JsonEncode::OPTIONS => \JSON_UNESCAPED_SLASHES]), new JsonDecode([JsonDecode::ASSOCIATIVE => true]))];

        return new Serializer([new JaneObjectNormalizer()], $encoders);
    }
}
