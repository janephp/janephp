<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;

trait OperationDocTrait
{
    /**
     * The docblock lines describing an operation, before its parameters: the
     * summary, the description (unless it repeats the summary) and `@deprecated`.
     *
     * The endpoint constructor leaves `@deprecated` out: the endpoint class carries it, and
     * the client method calling the constructor would be reported as using a deprecated method.
     *
     * @param bool $skipBlankLines whether the blank lines of the description are dropped
     *
     * @return list<string>
     */
    private function operationDocHeader(OperationGuess $operation, bool $skipBlankLines = false, bool $withDeprecated = true): array
    {
        $operationObject = $operation->getOperation();
        $summary = $operationObject->summary ?? null;
        $description = $operationObject->description ?? null;
        $lines = [];

        if (\is_string($summary) && '' !== trim($summary)) {
            foreach (explode("\n", trim($summary)) as $line) {
                if ('' !== trim($line)) {
                    $lines[] = self::operationDocLine($line);
                }
            }
        }

        if (\is_string($description) && '' !== $description && (!\is_string($summary) || trim($description) !== trim($summary))) {
            if ([] !== $lines) {
                $lines[] = ' *';
            }

            foreach (explode("\n", $description) as $line) {
                // Skip empty lines: YAML folded scalars can yield consecutive breaks
                // (blank paragraphs, or a break next to a more-indented line whose
                // folding differs across symfony/yaml versions). Keeping output
                // canonical makes it independent of the installed YAML parser.
                if ($skipBlankLines && '' === trim($line)) {
                    continue;
                }

                $lines[] = self::operationDocLine($line);
            }
        }

        if ($withDeprecated && true === ($operationObject->deprecated ?? null)) {
            if ([] !== $lines) {
                $lines[] = ' *';
            }

            $lines[] = ' * @deprecated';
        }

        return $lines;
    }

    private static function operationDocLine(string $line): string
    {
        return rtrim(' * ' . str_replace('*/', '*\\/', $line));
    }
}
