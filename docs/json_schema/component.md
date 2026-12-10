# Component: JSON Schema

Jane JsonSchema is a library to generate models and serializers in PHP from a [JSON Schema](http://json-schema.org/)
specification ([draft-04, draft-06, draft-07, 2019-09 and 2020-12](https://json-schema.org/specification-links)).

## At a glance

- Generate models and normalizers from JSON Schema files.
- Supports generation from draft-04, draft-06, draft-07, 2019-09 and 2020-12 schemas.
- Supports JSON Schema 2020-12 validation via the `validation` option.

## Supported versions

- JSON Schema generation: draft-04, draft-06, draft-07, 2019-09 and 2020-12
- JSON Schema validation: draft 2020-12

### Draft-specific behaviour

Jane reads every draft with the same set of keywords and does not read `$schema`, so the declared draft does not change
the generated code. The keywords that differ between drafts are handled as follows:

- `definitions` (draft-04 to draft-07) and `$defs` (2019-09 and 2020-12) both generate models.
- Tuples: `prefixItems` (2020-12) and an `items` list with `additionalItems` (draft-04 to 2019-09) are both
  supported, see [Composition and other keywords](#composition-and-other-keywords).
- `$id` (draft-06 and later) changes the base URI of the references it encloses, and `$anchor` (2019-09, 2020-12) or
  a draft-07 `$id: "#name"` can be referenced, see
  [References](#references-ref-id-anchor-and-dynamicref). The draft-04 `id` keyword is not read: there, `$ref`
  resolves against the location of the file it is written in.
- `$recursiveRef` (2019-09) and `$dynamicRef` (2020-12) are resolved like a `$ref` to their `$recursiveAnchor` /
  `$dynamicAnchor`, without dynamic scope.
- The draft-04 boolean form of `exclusiveMinimum` / `exclusiveMaximum` is read as the bound `1`: use the numeric form
  of later drafts (see [what is not validated](../guides/validation.md#not-validated)).
- `dependencies` (draft-04 to draft-07) is ignored. Write its schema form as `dependentSchemas` (2019-09), whose
  properties become optional properties of the model.

## Jump to

- [Installation](#installation)
- [Generating a Model](#generating-a-model)
- [Options](#options)
- [Using a generated Model](#using-a-generated-model)

## Installation

Add this library with composer as a `dev` dependency:

```bash
composer require --dev jane-php/json-schema
```

This library contains a lot of dependencies to be able to generate code which are not needed on runtime. However, the
generated code depends on other libraries and a few classes that are available through the runtime package. It is
mandatory to add the runtime dependency as a requirement through composer:

```bash
composer require jane-php/json-schema-runtime
```

With Symfony ecosystem, we created a recipe to make it easier to use Jane. You just have to allow contrib recipes before
installing our packages:

```bash
composer config extra.symfony.allow-contrib true
```

Then when installing `jane-php/json-schema`, it will add all the required files:

- `bin/json-schema-generate`: a binary file to run JSON Schema generation based on `config/jane/json-schema.php`
configuration;
- `config/jane/json-schema.php`: your Jane configuration (see "Configuration file");
- `config/packages/json-schema.yaml`: Symfony Serializer configured to be optimized for Jane.

By default, generated code is not formatted, to make it compliant to PSR2 standard and others coding style formats, you
can add the [PHP CS Fixer](http://cs.sensiolabs.org/) library to your dev dependencies (and it makes it easier to
debug!):

```bash
composer require --dev friendsofphp/php-cs-fixer
```

## Generating a Model

This library provides a PHP console application to generate the Model. You can use it by executing the following command
at the root of your project:

```bash
php vendor/bin/jane generate
```

This command will try to read a config file named `.jane` located on the current working directory. However, you can
name it as you like and use the `--config-file` option to specify its location and name:

```bash
php vendor/bin/jane generate --config-file=jane-configuration.php
```

> [!NOTE]
> If you are using Symfony recipe, this command is embbeded in the ``bin/json-schema-generate`` binary file, you only
> have to run it to make it work 🎉

> [!NOTE]
> No others options can be passed to this command. Having a config file ensure that a team working on the project
> always use the same set of parameters and, when it changes, give vision of the new option(s) used to generate the
> code.

> [!TIP]
> If you have a really big specification and want to optimize your generation time, you can disable garbage collector
> during generation, you can read more about it on [Scrutinizer blog post](https://scrutinizer-ci.com/blog/composer-gc-performance-who-is-affected-too).
> To do that, use Jane as following: `php -d zend.enable_gc=0 vendor/bin/jane generate`.

### Configuration file

The configuration file consists of a simple PHP script returning an array:

```php
return [
  'json-schema-file' => __DIR__ . '/json-schema.json',
  'root-class' => 'MyModel',
  'namespace' => 'Vendor\Library\Generated',
  'directory' => __DIR__ . '/generated',
];
```

This example shows the minimum configuration required to generate a Model:

 * `json-schema-file`: Specify the location of your json schema file, it can be a local file or a remote one
 `https://my.domain.com/my-schema.json`
 * `root-class`: The root class of the root object defined in your json schema, if there is no property on the root
 object it will not be used
 * `namespace`: Root namespace of all of your generated code
 * `directory`: Directory where the code will be generated at

Given this configuration you will need to add the following configuration to composer, in order to setup the PSR-4
autoload for the generated files:

```json
"autoload": {
  "psr-4": {
    "Vendor\\Library\\Generated\\": "generated/"
  }
}
```

## Options

Other options are available to customize the generated code. An option of the wrong type (a string for a boolean,
for example) or with an unknown value is rejected with an error naming it, before the generation starts:

- `reference`: A boolean which indicate to add the support for
[JSON Reference](https://tools.ietf.org/id/draft-pbryan-zyp-json-ref-03.html) into the generated code.
- `date-format`: A date-time format to specify how the generated code should encode and decode `\DateTime` object
 to string.  This option is only for format `date-time`.
- `full-date-format`: A date format to specify how the generated code should encode and decode `\DateTime` object
 to string. This option is only for format `date`.
- `date-prefer-interface`: The `\DateTimeInterface` is the base of every `\DateTime` related action. This makes
 it more compatible with other DateTime libraries like [Carbon](https://carbon.nesbot.com/). This option replace
`\DateTime` returns with `\DateTimeInterface`, it's disabled by default.
- `date-input-format`: During denormalization (from array to object), we may have a different format than the output
 format. This option allows you to specify which format you want. By default it will take `date-format` configuration.
  > **[!NOTE]**
  > When the input format is the default `date-format` (`\DateTimeInterface::RFC3339`), the generated
  > denormalizer is lenient about valid RFC 3339 values that this strict PHP format cannot parse: a `Z`
  > designator and optional fractional seconds (`2026-08-31T15:39:33.601Z`) are retried with a bare
  > `new \DateTime(...)` in addition to the strict `\DateTime::createFromFormat(...)` parse (see
  > [GH#1102](https://github.com/janephp/janephp/issues/1102)). Relative date strings (`tomorrow`) and any
  > other value outside the strict RFC 3339 shape still throw the same `InvalidDateException` as before, and
  > impossible-but-well-shaped values (`2026-02-30T25:61:61Z`) are rolled over by PHP exactly as the
  > validator's own shape check tolerates them, so the denormalizer and validator stay in sync. When a
  > custom `date-input-format` is set, no such retry happens: the format is applied strictly and any value
  > that does not match it throws `InvalidDateException`.
- `strict`: A boolean which indicate strict mode (true by default), not strict mode generate more permissive client
 not respecting some standards (nullable field as an example) client.
- `use-fixer`: A boolean which indicate if we make a first cs-fix after code generation, is disabled by default.
- `fixer-config-file`: A string to specify where to find the custom configuration for the cs-fixer after code
 generation, will remove all Jane default cs-fixer default configuration.
- `clean-generated`: A boolean which indicate if we clean generated output before generating new files, is enabled by
 default.
- `use-cacheable-supports-method`: Whether the Symfony Serializer may cache the answer of the `supportsNormalization()`
  and `supportsDenormalization()` methods of the generated normalizers. When enabled, their `getSupportedTypes()`
  method returns `true` for their model, so the serializer asks them once per type, and they get a
  `hasCacheableSupportsMethod()` method returning `true`. Disabled by default. The `CacheableSupportsMethodInterface`
  this option used to implement no longer exists since Symfony 7: `getSupportedTypes()` replaces it.
- `skip-null-values`: When having nullable properties, you can enforce normalization to skip theses
 properties even if they are nullable. This option allows you to not have theses properties when they're not set
 (`null`). By default it is enabled.
- `skip-required-fields`: If your model has required fields, this option allows you to skip the normalization
  behavior that forces them to be always present in the normalization output. Denormalization never enforces
  required fields: only the keys present in the payload are assigned, so a missing required property is left
  uninitialized. Enable `validation` to reject payloads missing required properties. By default it is disabled.
- `validation`: Whether and where to run validation following the JSON Schema validation specification. By default it
  is disabled. Accepted values:
  - `false` (default): no validation at all.
  - `ValidationOption::NormalizeOnly`: the validator runs in the generated `normalize()` only (recommended for API
    clients, which validate what they send).
  - `ValidationOption::DenormalizeOnly`: the validator runs in the generated `denormalize()` only.
  - `ValidationOption::Both`: both directions, the historical behavior of the boolean `true`.

  The boolean `true` (deprecated, behaves as `ValidationOption::Both`) and an explicit `null` (deprecated, behaves as
  `false`) still work in this major but will be removed in the next one. Any other value is rejected with an
  `\InvalidArgumentException`. You can read more about it in the dedicated [Validation guide](../guides/validation.md).
- `validators`: An array of `Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface` instances to register
  additional validators during generation. Only meaningful when `validation` is enabled. See the
  [Custom validators](../guides/validation.md#custom-validators) section of the Validation guide.
- `include-null-value`: How the normalizer decides to send a property that is not required. Enabled by default.
  - `true` (default): the property is sent when it holds a value other than `null`. Set to `null`, it is sent as
    `null` only when the schema allows `null` and `skip-null-values` is `false`; it is left out otherwise.
  - `false`: the property is sent whenever it was set, through its setter or the constructor, even to `null`, and left
    out when it was never set: `skip-null-values` does not apply to it. Use it to tell "set to `null`" (sent as `null`)
    from "not set" (left out), for a `PATCH` body for example.

  In both cases, a property still holding its schema `default` is left out, and required properties are not concerned:
  they are always sent, unless `skip-required-fields` is enabled.
- `enums-as-objects`: When enabled, schemas with `type: string` or `type: integer` and an `enum` will be generated as native PHP backed enums instead of plain scalar types, and properties referencing these schemas will be typed with the enum class. Disabled by default. Case names come from the `x-enum-varnames` vendor extension when the schema has one.
- `enums-unknown-value`: How the generated code reads a value that is not part of the enum. Only applies with
  `enums-as-objects: true`.
  - `throw` (default): throws an error, as before.
  - `null`: reads the value as `null`.
  - `scalar`: keeps the raw value; the property is typed with the enum and its backing type (e.g. `Status|string`).

  With `validation` enabled, an unknown value still fails validation unless the `skip_validation` context option is set.
- `default-additional-properties`: Controls how a schema that leaves `additionalProperties` unspecified is treated.
  `null` (default) keeps each component's own behavior: closed models for the JsonSchema component and OpenAPI 2,
  open models (unknown keys captured) for OpenAPI 3 / 3.1. `true` treats unspecified `additionalProperties` as open
  in every component; `false` treats it as closed in every component — the recommended setting when migrating from
  older Jane versions where unspecified meant closed. An explicit `additionalProperties` value in the specification
  always wins over this option. The generated Symfony validation `Collection` constraint (`allowExtraFields`) follows
  the same resolution: while the option is unset it keeps its previous behavior (extra fields allowed), and once the
  option is set — or the specification sets `additionalProperties: false` — it matches the generated model.
- `allow-external-refs`: A boolean which indicates whether remote (`http://` / `https://`) references may be resolved
  during code generation. Disabled by default: Jane rejects external references to protect you from SSRF and
  unwanted network access at generation time. Enable it only if your specification legitimately references remote
  documents.
- `external-ref-allowed-hosts`: An array of host names restricting which remote hosts `allow-external-refs` may reach
  (subdomains of the listed hosts are allowed too). When empty, every host is allowed as long as
  `allow-external-refs` is enabled.
- `external-ref-follow-redirects`: A boolean controlling whether fetching a remote reference may follow HTTP
  redirects. Disabled by default: a redirect response aborts the resolution, so an allowlisted host cannot bounce
  the fetch to an arbitrary host. When enabled, redirects are followed blindly — the redirect target host is not
  re-checked against `external-ref-allowed-hosts`, so only enable this for specifications whose remote documents
  you fully trust.
- `allowed-local-ref-roots`: An array of directory roots a local reference may resolve into, in addition to the
  directory of the referencing document (which is always allowed). By default a local `$ref` can only point to a
  file inside its own directory, so split layouts where your JSON Schema documents reference siblings in another
  directory fail to generate. Declaring a common parent directory as an allowed root unlocks them:

```php
return [
  // your usual configuration ...
  'allowed-local-ref-roots' => [
    __DIR__ . '/schemas',
  ],
];
```

  Roots are normalized with `realpath()`: if your layout involves symlinks, declare the real target path.

  A local reference is a plain path or a `file://localhost/path` URI: a `file://` URI naming another host is
  rejected. A relative path is resolved against the working directory, like the specification path itself. A
  document fetched over HTTP(S) has no directory on your machine, so a local reference found in it is only
  accepted inside one of these roots.

## References: `$ref`, `$id`, `$anchor` and `$dynamicRef`

A `$ref` reaches the model of its target in the same document, another file or another mapped document:

- a JSON pointer: `#/$defs/Pet`, `other.json#/definitions/Pet`;
- a schema `$id`, absolute (`https://example.com/schemas/pet.json`) or relative to the enclosing `$id`
  (`pet.json`), declared in the same document or in another mapped one. A `$ref` inside a schema with its own `$id`
  resolves against that `$id`: `#/$defs/Bar` points into that schema, not into the document root;
- an `$anchor` (2019-09, 2020-12) or a draft-07 `$id: "#name"`: `#pet`, `other.json#pet`;
- `$recursiveRef` (2019-09) and `$dynamicRef` (2020-12) are resolved statically, to the schema carrying the
  `$recursiveAnchor` / `$dynamicAnchor`: the usual recursive schema (a tree whose `children` are `Node[]`) gets its
  model. The dynamic scope, an anchor overridden by the schema referencing it, is not followed.

A relative `$ref` matching no known `$id` resolves against the file of its document. An `$id` is only known once its
document is read: map the documents declaring the `$id`s that other documents reference. The draft-04 `id` keyword
is not supported.

## `anyOf` and `oneOf`

A property whose schema is an `anyOf` or a `oneOf` is typed with the union of its branches. Each inline object branch
gets its own model, named by its position (`…AnyOf0`, `…AnyOf1`, `…OneOf0`), and its own enums with
`enums-as-objects`; a `$ref` branch keeps the model of the schema it references. The branches of a `type: object`
schema's `oneOf` are named the same way (`…OneOf0`, `…OneOf1`).

> **Changed in 8.x (GH#1187):** the inline `anyOf` branches used to share one `…AnyOf` model, the inline object
> branches of a `oneOf` got no model (`object`), and the branches of a `type: object` schema's `oneOf` shared one
> `…Sub` model. Regenerating changes these class names.

When several branches are objects, the normalizer picks the model of the branch the data belongs to: through the
property that the branches narrow to their own value (`const` or a one-value `enum`), else through the properties that
only one branch declares (the data has one of them, and none that only another branch declares). Data that no branch
matches keeps its decoded value instead of losing its fields to the first branch.

Several list branches are told apart by their items: a list goes to the branch whose item type every item matches.
A list of a union is documented `list<A|B>`.

## Composition and other keywords

- `allOf`: the properties of every member are merged into one model, also those of a member that declares
  `properties` without `type: object`, and a property required by any schema of the composition is required. A
  property, item or branch that only wraps one `$ref` in `allOf` (next to annotations such as `description` or
  `default`) is typed with the referenced model instead of a copy of it.
- A property whose schema is `true` accepts any value (`mixed`); a property whose schema is `false` is left out.
- The properties declared under `if`/`then`/`else` (`then` and `else`) and `dependentSchemas` become optional
  properties of the model. They are kept, not validated: whether they apply depends on the data.
- `unevaluatedProperties: true` (or a schema) keeps the properties the schema does not declare, like
  `additionalProperties`, when `additionalProperties` is not set.
- Tuples, `prefixItems` (2020-12) or an `items` list (draft-04 to 2019-09), are typed by position
  (`array{0?: string, 1?: Cat, ...<int, int>}`): each item is read with the type of its position, and the items after
  them with `items` (next to `prefixItems`) or `additionalItems` (next to an `items` list). Each object position gets
  its model, named by its position (`…Item0`, `…Item1`).
- `type: [array, object]` keeps an object with keys as an object (a `JsonObject`) and a list as an array. An empty
  object stays an empty array: once decoded, JSON `{}` and `[]` are the same PHP array.

## Using a generated Model

This library generates basics P.O.P.O. objects (Plain Old PHP Objects) with a bunch of setters / getters. It also
generates all normalizers to handle denormalization from a json string, and normalization.

All normalizers respect the `Symfony\Component\Serializer\Normalizer\NormalizerInterface` and
``Symfony\Component\Serializer\Normalizer\DenormalizerInterface`` from the
[Symfony Serializer Component](https://symfony.com/doc/current/components/serializer.html).

It also generate a `JaneObjectNormalizer` class that will act as an usual Symfony Normalizer.

Given this configuration:

```php
return [
  'json-schema-file' => __DIR__ . '/json-schema.json',
  'root-class' => 'MyModel',
  'namespace' => 'Vendor\Library\Generated',
  'directory' => __DIR__ . '/generated',
];
```

You will have to do this::

```php
$normalizers = [
  new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(),
  new \Vendor\Library\Generated\Normalizer\JaneObjectNormalizer(),
];

$serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder()]);
$serializer->deserialize('{...}');
```

This serializer will be able to encode and decode every data respecting your json schema specification.

## Multi schemas generation

Jane JsonSchema allows to generate multiple schemas at the same time with different namespaces and directories to handle
JSON References on others schemas.

### Configuration

In order to use this feature, configuration of the `.jane` file will require a mapping of JSON Schema specification
file linked to a root class, namespace and directory.

As an example you may have this:

```php
return [
  'mapping' => [
    __DIR__ . '/schema-foo.json' => [
      'root-class' => 'Foo',
      'namespace' => 'Vendor\Library\Foo',
      'directory' => __DIR__ . '/generated/Foo',
    ],
    __DIR__ . '/schema-bar.json' => [
      'root-class' => 'Bar',
      'namespace' => 'Vendor\Library\Bar',
      'directory' => __DIR__ . '/generated/Bar',
    ],
  ],
];
```

Using this configuration, Jane JsonSchema will generate all class of the `schema-foo.json` and `schema-bar.json`
specification. Also, all references between both schemas will use the specific namespace.

As an example, given that you have the `Foo` object in `schema-foo.json`:

```json
{
  "type": "object",
  "properties": {
    "foo": { "type": "string" }
  }
}
```

And the `Bar` one in `schema-bar.json`:

```json
{
  "type": "object",
  "properties": {
    "foo": { "$ref": "schema-foo.json#" }
  }
}
```

The property `foo` of the `Bar` object will reference the `Vendor\Library\Foo\Foo` class.

> [!NOTE]
> If we don't specify the `schema-foo.json` in this configuration, Jane JsonSchema will still fetch the
> specification and generate its class. However, it will be under the namespace of the document referencing it
> (`Vendor\Library\Bar\Model`), and named after the root class of that document and the property referencing
> it: `BarFoo` instead of `Foo`.

> [!NOTE]
> A mapping entry only sets the `root-class`, `namespace` and `directory` of its document. Every other option
> (`reference`, `strict`, `use-fixer`, `fixer-config-file`, `clean-generated`, `validation`...) applies to all the
> documents together, so it has to be defined at the root level of the array: the documents are generated together,
> so that their references to each other resolve. An entry setting another option is rejected with an error.

### Usage

In this case, Jane JsonSchema will generate two distinct `JaneObjectNormalizer`, to be able to use references between
schemas, you will only need to use both normalizers:

```php
$normalizers = [
  new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(),
  new \Vendor\Library\Foo\Normalizer\JaneObjectNormalizer(),
  new \Vendor\Library\Bar\Normalizer\JaneObjectNormalizer(),
];

$serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder()]);
$serializer->deserialize('{...}');
```

> [!NOTE]
> With Symfony ecosystem, you just have to use the recipe and all the configuration will be added automatically.
> Both serializer will be able to encode and decode every data respecting your JSON Schema specification thanks to
> autowiring of the generated normalizers.

## Related

- [JSON Schema getting started](./getting_started.md)
- [Validation guide](../guides/validation.md)
- [Compatibility guide](../guides/compatibility.md)
- [Project changelog](https://github.com/janephp/janephp/blob/main/CHANGELOG.md)
