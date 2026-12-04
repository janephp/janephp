<?php

namespace Jane\Component\JsonSchema\Guesser;

use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class ReferenceGuesser implements ClassGuesserInterface, GuesserInterface, TypeGuesserInterface, ChainGuesserAwareInterface
{
    use ChainGuesserAwareTrait;
    use GuesserResolverTrait;

    /** @var array<string, true> Class keys whose type is being guessed, to stop on a recursive schema */
    private array $typesInProgress = [];

    public function __construct(DenormalizerInterface $denormalizer)
    {
        $this->denormalizer = $denormalizer;
    }

    public function supportObject($object): bool
    {
        return $object instanceof Reference;
    }

    /**
     * @param Reference $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        $document = (string) $object->getMergedUri()->withFragment('');

        // The root guesser walks the whole of a root document, a reference within it adds nothing
        if ($object->isInCurrentDocument() && $registry->isRootDocument($document)) {
            return;
        }

        // another mapped schema names its own classes first (see Registry::startDeferringMappedReferences())
        if ($registry->deferMappedReference($object, $name, $reference, (string) $object->getMergedUri())) {
            return;
        }

        $classKey = self::getClassKey($object);

        // Each target is walked once: documents referencing each other would recurse forever
        if (!$registry->markReferenceGuessed($classKey)) {
            return;
        }

        if (null === $registry->getSchema((string) $object->getMergedUri())) {
            $schema = $registry->getSchema((string) $object->getOriginUri());
            $schema->addReference($document);
        }

        $this->chainGuesser->guessClass(
            $this->resolve($object, $this->getSchemaClass()),
            $name,
            $classKey,
            $registry
        );
    }

    /**
     * @param Reference $object
     */
    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $resolved = $this->resolve($object, $this->getSchemaClass());
        $classKey = self::getClassKey($object);

        // An alias or a chain of references ($ref to a $ref) reaches the class of its last hop
        $hop = $object;
        while (!$registry->hasClass($hopKey = self::getClassKey($hop)) && ($next = $this->resolveOneHop($hop)) instanceof Reference) {
            $hop = $next;
        }

        if ($registry->hasClass($hopKey)) {
            return $this->chainGuesser->guessType($resolved, $registry->getClass($hopKey)->getName(), $hopKey, $registry);
        }

        if (isset($this->typesInProgress[$classKey])) {
            // A recursive schema without a class (a oneOf of every JSON value, …) types its recursion as mixed
            return new Type($object, 'mixed');
        }

        $this->typesInProgress[$classKey] = true;

        try {
            return $this->chainGuesser->guessType($resolved, $name, $classKey, $registry);
        } finally {
            unset($this->typesInProgress[$classKey]);
        }
    }

    /**
     * The key a reference target is registered under: its merged URI, with a trailing "#" for a whole document.
     */
    public static function getClassKey(Reference $reference): string
    {
        $classKey = (string) $reference->getMergedUri();

        if ($classKey === (string) $reference->getMergedUri()->withFragment('')) {
            $classKey .= '#';
        }

        return $classKey;
    }

    private function resolveOneHop(Reference $reference): mixed
    {
        return $reference->resolve(function ($data) use ($reference) {
            return $this->denormalizer->denormalize($data, $this->getSchemaClass(), 'json', [
                'document-origin' => (string) $reference->getMergedUri()->withFragment(''),
            ]);
        });
    }

    protected function getSchemaClass(): string
    {
        return JsonSchema::class;
    }
}
