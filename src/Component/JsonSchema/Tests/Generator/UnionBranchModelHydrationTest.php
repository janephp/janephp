<?php

namespace Jane\Component\JsonSchema\Tests\Generator;

use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\Printer;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Serializer;

/**
 * A property that is an anyOf or a oneOf of several models hydrates the model of the branch its
 * data belongs to: through the property each branch narrows to its own value, else through the
 * properties that only one branch declares. Data that no branch matches keeps its decoded value.
 *
 * @see https://github.com/janephp/janephp/issues/1187
 */
class UnionBranchModelHydrationTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/jane-union-branch-models-' . uniqid('', true);
        (new Filesystem())->mkdir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->tmpDir);
    }

    public static function enumsAsObjectsProvider(): iterable
    {
        yield 'enums as strings' => [false];
        yield 'enums as objects' => [true];
    }

    #[DataProvider('enumsAsObjectsProvider')]
    public function testEachBranchHydratesItsOwnModel(bool $enumsAsObjects): void
    {
        $namespace = $this->generate($enumsAsObjects);
        $serializer = new Serializer([new ($namespace . '\Normalizer\JaneObjectNormalizer')()], [new JsonEncoder()]);
        $hydrate = static fn (array $data): object => $serializer->deserialize((string) json_encode($data), $namespace . '\Model\Test', 'json');
        $enumValue = static fn (object|string $value): string => $value instanceof \BackedEnum ? (string) $value->value : $value;

        // anyOf without a narrowed property: the branch declaring every key of the data.
        $credentials = $hydrate(['credentials' => ['username' => 'jane', 'password' => 'secret']])->credentials;
        self::assertInstanceOf($namespace . '\Model\TestCredentialsAnyOf0', $credentials);
        self::assertSame(['jane', 'secret'], [$credentials->username, $credentials->password]);

        $credentials = $hydrate(['credentials' => ['token' => 'abc']])->credentials;
        self::assertInstanceOf($namespace . '\Model\TestCredentialsAnyOf1', $credentials);
        self::assertSame('abc', $credentials->token);

        $credentials = $hydrate(['credentials' => ['fingerprint' => 'f00']])->credentials;
        self::assertInstanceOf($namespace . '\Model\Certificate', $credentials);
        self::assertSame('f00', $credentials->fingerprint);

        // A key no branch declares does not change the branch.
        self::assertInstanceOf($namespace . '\Model\TestCredentialsAnyOf1', $hydrate(['credentials' => ['token' => 'abc', 'scope' => 'read']])->credentials);

        // Keys of two branches: the data stays intact instead of losing fields to the first branch.
        self::assertSame(['username' => 'jane', 'token' => 'abc'], $hydrate(['credentials' => ['username' => 'jane', 'token' => 'abc']])->credentials);

        // oneOf whose branches narrow `method` to their own value.
        $payment = $hydrate(['payment' => ['method' => 'card', 'number' => '4242']])->payment;
        self::assertInstanceOf($namespace . '\Model\TestPaymentOneOf0', $payment);
        self::assertSame(['card', '4242'], [$enumValue($payment->method), $payment->number]);

        $payment = $hydrate(['payment' => ['method' => 'iban', 'iban' => 'FR76']])->payment;
        self::assertInstanceOf($namespace . '\Model\TestPaymentOneOf1', $payment);
        self::assertSame(['iban', 'FR76'], [$enumValue($payment->method), $payment->iban]);

        $payment = $hydrate(['payment' => ['fingerprint' => 'f00']])->payment;
        self::assertInstanceOf($namespace . '\Model\Certificate', $payment);
        self::assertSame('f00', $payment->fingerprint);

        // A value that names no branch reaches no enum it would fail.
        self::assertSame(['method' => 'cash'], $hydrate(['payment' => ['method' => 'cash']])->payment);
    }

    /**
     * Generate the any-of-branch-models fixture schema and autoload its namespace.
     */
    private function generate(bool $enumsAsObjects): string
    {
        $namespace = 'JaneTest\UnionBranchModels' . str_replace('.', '', uniqid('', true));
        $directory = $this->tmpDir . '/generated';

        $registry = new Registry();
        $registry->addSchema(new Schema(__DIR__ . '/../fixtures/any-of-branch-models/schema.json', $namespace, $directory, 'Test'));
        $registry->addOutputDirectory($directory);

        Jane::build(['enums-as-objects' => $enumsAsObjects])->generate($registry);
        (new Printer(new Standard(['shortArraySyntax' => true])))->output($registry);

        spl_autoload_register(static function (string $class) use ($namespace, $directory): void {
            if (str_starts_with($class, $namespace . '\\')) {
                require_once $directory . '/' . str_replace('\\', '/', substr($class, \strlen($namespace) + 1)) . '.php';
            }
        });

        return $namespace;
    }
}
