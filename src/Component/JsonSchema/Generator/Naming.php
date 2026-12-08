<?php

namespace Jane\Component\JsonSchema\Generator;

use Jane\Component\JsonSchema\Tools\InflectorTrait;

/**
 * Helper to generate name for property / class / ...
 */
class Naming
{
    use InflectorTrait;

    public const BAD_CLASS_NAME_REGEX = '/^
        ([0-9])|
        \b(
            (a(bstract|nd|rray|s))|
            (c(a(llable|se|tch)|l(ass|one)|on(st|tinue)))|
            (d(e(clare|fault)|ie|o))|
            (e(cho|lse(if)?|mpty|nd(declare|for(each)?|if|switch|while)|val|x(it|tends)))|
            (f(inal|or(each)?|unction))|
            (g(lobal|oto))|
            (i(f|mplements|n(clude(_once)?|st(anceof|eadof)|terface)|sset))|
            (n(amespace|ew))|
            (p(arent|r(i(nt|vate)|otected)|ublic))|
            (re(quire(_once)?|turn))|
            (s(elf|tatic|witch))|
            (t(hrow|r(ait|y)))|
            (u(nset|se))|
            (__halt_compiler|break|list|(x)?or|var|while)|
            (f(inally|n)|match|readonly|yield)|
            (bool|f(alse|loat)|i(nt|terable)|mixed|n(ever|ull)|object|string|true|void)
        )\b
    /ix';

    public function getPropertyName(string $name): string
    {
        $name = $this->cleaning($name);
        // php property can't start with a number
        if (is_numeric(substr($name, 0, 1))) {
            $name = 'n' . $name;
        }

        return $name;
    }

    /**
     * @param string             $name                Property name to be cleaned/deduplicated
     * @param array<string, int> $otherPropertiesName
     */
    public function getDeduplicatedName(string $name, array &$otherPropertiesName): string
    {
        $cleanedName = $this->cleaning($name);

        $duplicateName = strtolower($cleanedName);
        if (\array_key_exists($duplicateName, $otherPropertiesName)) {
            ++$otherPropertiesName[$duplicateName];
            $cleanedName .= '' . $otherPropertiesName[$duplicateName];
        } else {
            $otherPropertiesName[$duplicateName] = 1;
        }

        return $cleanedName;
    }

    public function getPrefixedMethodName(string $prefix, string $name): string
    {
        $name = $this->cleaning($name);
        // since it's prefixed, it doesn't require to check if it start with a number

        return \sprintf('%s%s', $prefix, $this->getInflector()->classify($name));
    }

    public function getClassName(string $name): string
    {
        return $this->fixReservedClassName($this->cleaning($name, true));
    }

    /**
     * Whether the name holds something getClassName() can build a class name from, rather than its generic fallback.
     */
    public function hasUsableClassName(string $name): bool
    {
        return '' !== trim($this->doCleaning($name, true), '_');
    }

    public function fixReservedClassName(string $name): string
    {
        if (preg_match(self::BAD_CLASS_NAME_REGEX, $name)) {
            return '_' . $name;
        }

        return $name;
    }

    public function getAuthName(string $name): string
    {
        return $this->getClassName(\sprintf('%sAuthentication', $name));
    }

    public function getConstraintName(string $name): string
    {
        return $this->getClassName(\sprintf('%sConstraint', $name));
    }

    public function getRuntimeNamespace(string $schemaNamespace, array $namespace): string
    {
        $namespaceSuffix = '';
        if (\count($namespace) > 0) {
            $namespaceSuffix = '\\' . implode('\\', $namespace);
        }

        return $schemaNamespace . '\\Runtime' . $namespaceSuffix;
    }

    public function getRuntimeClassFQCN(string $schemaNamespace, array $namespace, string $class): string
    {
        return \sprintf('%s\\%s', $this->getRuntimeNamespace($schemaNamespace, $namespace), $class);
    }

    public function getModelNamespace(string $schemaNamespace, array $subNamespace = []): string
    {
        return $this->getNamespacedChild($schemaNamespace, 'Model', $subNamespace);
    }

    public function getNormalizerNamespace(string $schemaNamespace, array $subNamespace = []): string
    {
        return $this->getNamespacedChild($schemaNamespace, 'Normalizer', $subNamespace);
    }

    public function getValidatorNamespace(string $schemaNamespace, array $subNamespace = []): string
    {
        return $this->getNamespacedChild($schemaNamespace, 'Validator', $subNamespace);
    }

    public function getEndpointNamespace(string $schemaNamespace, array $subNamespace = []): string
    {
        return $this->getNamespacedChild($schemaNamespace, 'Endpoint', $subNamespace);
    }

    /**
     * Base directory for generated artifacts of a given type, e.g. "<dir>/Model" or "<dir>/Model/Users".
     *
     * @param string[] $subNamespace Sanitized segments appended after the artifact directory
     */
    public function getArtifactPath(string $directory, string $artifact, array $subNamespace = []): string
    {
        $path = $directory . '/' . $artifact;
        foreach ($subNamespace as $segment) {
            $path .= '/' . $segment;
        }

        return $path;
    }

    /**
     * @param string[] $subNamespace Sanitized segments appended after the child namespace, e.g. ['Users'] => "<ns>\Model\Users"
     */
    private function getNamespacedChild(string $schemaNamespace, string $child, array $subNamespace): string
    {
        $namespaceSuffix = '';
        if (\count($subNamespace) > 0) {
            $namespaceSuffix = '\\' . implode('\\', $subNamespace);
        }

        return $schemaNamespace . '\\' . $child . $namespaceSuffix;
    }

    protected function cleaning(string $name, bool $class = false): string
    {
        $cleaned = $this->doCleaning($name, $class);

        // A name made only of characters outside [a-z0-9] (a non-Latin script
        // such as "Ελληνικά") cleans to nothing, an invalid PHP name: it falls
        // back on a generic name, numbered by the callers' deduplication
        // (property, property2; Model, Model2). A transliteration would depend
        // on the ext-intl / iconv flavour of the machine, the generated code
        // must not. Names that clean to something keep it: "café" stays "caf".
        if ('' === trim($cleaned, '_')) {
            $cleaned = $class ? 'Model' : 'property';
        }

        return $cleaned;
    }

    private function doCleaning(string $name, bool $class): string
    {
        if (preg_match('/\$/', $name)) {
            $name = preg_replace_callback('/\$([a-z])/', function ($matches) {
                return 'dollar' . ucfirst($matches[1]);
            }, $name);
        }

        $name = preg_replace_callback('#[/\{\}]+(\w)#', function ($matches) {
            return ucfirst($matches[1]);
        }, $name);

        // Doctrine Inflector does not seem to handle some characters (like dots, @, :) well.
        // So replace invalid char by an underscore to allow Doctrine to uppercase word correctly.
        $name = trim(preg_replace('/[^a-z0-9 ]+/iu', '_', $name));

        if ($class) {
            return $this->getInflector()->classify($name);
        }

        return $this->getInflector()->camelize($name);
    }
}
