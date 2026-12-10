# Component: OpenAPI

Jane OpenAPI is a library to generate, in PHP, an HTTP client and its associated models and serializers from a
[OpenAPI](https://www.openapis.org/) specification: version 2.0, 3.0.x or 3.1.x. Jane supports OpenAPI v2, v3.0 and v3.1. Depending on
your OpenAPI version, the command line will detect which version to use and if this version is installed in
your dependencies.

## At a glance

- OpenAPI code generation supports 2.0, 3.0.x and 3.1.x.
- Generated client/runtime remains the same usage pattern across versions.
- Validation follows the JSON Schema validation rules (see [Validation guide](../guides/validation.md)).

## Supported versions

- OpenAPI 2.0
- OpenAPI 3.0.x
- OpenAPI 3.1.x

An OpenAPI 3.2.x document is generated as OpenAPI 3.1, with a warning: its 3.2 features are ignored. OpenAPI 4.0 and
later are rejected.

## Installation

Jane supports OpenAPI v2, v3.0 and v3.1. Depending on your OpenAPI version, the command line will detect which version to use
and if this version is installed in your dependencies.

You have to add the generation library as a `dev` dependency. This library contains a lot of dependencies, to be able
to generate code, which are not needed on runtime. However, the generated code depends on other libraries and a few
classes that are available through the runtime package. It is mandatory to add the runtime dependency as a requirement.
Choose your library depending on OpenAPI version you need (you can even install both if you want):

```bash
# OpenAPI 2
composer require --dev jane-php/open-api-2
composer require jane-php/open-api-runtime

# OpenAPI 3.0.x
composer require --dev jane-php/open-api-3
composer require jane-php/open-api-runtime

# OpenAPI 3.1.x
composer require --dev jane-php/open-api-3-1
composer require jane-php/open-api-runtime
```

Check [Compatibility](../guides/compatibility.md) for version support details.

With Symfony ecosystem, we created a recipe to make it easier to use Jane. You just have to allow contrib recipes before
installing our packages:

```bash
composer config extra.symfony.allow-contrib true
```

Then when installing `jane-php/open-api-*`, it will add all the required files:

- `bin/jane-open-api-generate`: a binary file to run JSON Schema generation based on `config/jane/open-api.php`
  configuration;
- `config/jane/open-api.php`: your Jane configuration (see "Configuration file");
- `config/packages/open-api.yaml`: Symfony Serializer configured to be optimized for Jane.

By default, generated code is not formatted, to make it compliant to PSR2 standard and others coding style formats, you
can add the [PHP CS Fixer](http://cs.sensiolabs.org/) library to your dev dependencies (and it makes it easier to
debug!):

```bash
composer require --dev friendsofphp/php-cs-fixer
```

## Generating a Client

This library provides a PHP console application to generate the Model. You can use it by executing the following command
at the root of your project:

```bash
php vendor/bin/jane-openapi generate
```

This command will try to read a config file named `.jane-openapi` located on the current working directory. However,
you can name it as you like and use the `--config-file` option to specify its location and name:

```bash
php vendor/bin/jane-openapi generate --config-file=jane-openapi-configuration.php
```

> [!NOTE]
> If you are using Symfony recipe, this command is embbeded in the `bin/jane-open-api-generate` binary file, you only
> have to run it to make it work 🎉

> [!NOTE]
> No others options can be passed to the command. Having a config file ensure that a team working on the project
> always use the same set of parameters and, when it changes, give vision of the new option(s) used to generate the
> code.

> [!TIP]
> If you have a really big specification and want to optimize your generation time, you can disable garbage collector
> during generation, you can read more about it on
> [Scrutinizer blog post](https://scrutinizer-ci.com/blog/composer-gc-performance-who-is-affected-too). To do that,
> use Jane as following: `php -d zend.enable_gc=0 vendor/bin/jane-openapi generate`.

### Configuration file

The configuration file consists of a simple PHP script returning an array:

```php
return [
  'openapi-file' => __DIR__ . '/open-api.json',
  'namespace' => 'Vendor\Library\Generated',
  'directory' => __DIR__ . '/generated',
];
```

This example shows the minimum configuration required to generate a client:

* `openapi-file`: Specify the location of your OpenApi file, it can be a local file or a remote one
 `https://my.domain.com/my-api.json`. It can also be a `yaml` file.
* `namespace`: Root namespace of all of your generated code
* `directory`: Directory where the code will be generated

Given this configuration, you will need to add the following configuration to composer, in order to load the generated
files:

```json
"autoload": {
  "psr-4": {
    "Vendor\\Library\\Generated\\": "generated/"
  }
}
```

### Several specifications

Instead of `openapi-file`, `namespace` and `directory`, a `mapping` key generates several specifications, each in
its own namespace and directory:

```php
return [
  'mapping' => [
    __DIR__ . '/billing.yaml' => [
      'namespace' => 'Vendor\Library\Billing',
      'directory' => __DIR__ . '/generated/Billing',
    ],
    __DIR__ . '/catalog.yaml' => [
      'namespace' => 'Vendor\Library\Catalog',
      'directory' => __DIR__ . '/generated/Catalog',
      'whitelisted-paths' => ['^/products'],
    ],
  ],
  'reference' => true,
];
```

Besides its `namespace` and `directory`, an entry may set `whitelisted-paths`, `throw-unexpected-status-code`,
`generate-error-exceptions`, `pagination` and `custom-query-resolver`; an entry that leaves them out takes the value
set at the root of the configuration. Every other option applies to all the specifications, and has to be set at the
root: an entry setting it is rejected with an error.

### Options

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
 format. This option allows you to specify which format you want. By default it will take `date-format`
 configuration.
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
  uninitialized. Enable `validation` to reject payloads missing required properties. By default it is disabled
- `validation`: Whether and where to run validation following the JSON Schema validation specification. By default it
  is disabled. Accepted values:
  - `false` (default): no validation at all.
  - `ValidationOption::NormalizeOnly`: the validator runs in the generated `normalize()` only (recommended for API
    clients, which validate what they send).
  - `ValidationOption::DenormalizeOnly`: the validator runs in the generated `denormalize()` only.
  - `ValidationOption::Both`: both directions, the historical behavior of the boolean `true`.

  The boolean `true` (deprecated, behaves as `ValidationOption::Both`) and an explicit `null` (deprecated, behaves as
  `false`) still work in this major but will be removed in the next one. Any other value is rejected with an
  `\InvalidArgumentException`. You can read more about it on the dedicated guide: [Validation guide](../guides/validation.md).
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
  `null` (default) keeps each component's own behavior: closed models for OpenAPI 2, open models (unknown keys
  captured) for OpenAPI 3 / 3.1. `true` treats unspecified `additionalProperties` as open in every component;
  `false` treats it as closed in every component — the recommended setting when migrating from older Jane versions
  where unspecified meant closed. An explicit `additionalProperties` value in the specification always wins over
  this option. The generated Symfony validation `Collection` constraint (`allowExtraFields`) follows the same
  resolution: while the option is unset it keeps its previous behavior (extra fields allowed), and once the option is
  set — or the specification sets `additionalProperties: false` — it matches the generated model.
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
  file inside its own directory, so split layouts like this one fail to generate:

  ```
  doc/
  ├── api/
  │   └── openapi.yaml      <- $ref: '../schema/institution.yaml#/Institution'
  └── schema/
      └── institution.yaml
  ```

  Declaring a common parent directory as an allowed root unlocks it:

```php
return [
  // your usual configuration ...
  'allowed-local-ref-roots' => [
    __DIR__ . '/doc',
  ],
];
```

  Roots are normalized with `realpath()`: if your layout involves symlinks, declare the real target path.

  A local reference is a plain path or a `file://localhost/path` URI: a `file://` URI naming another host is
  rejected. A relative path is resolved against the working directory, like the specification path itself. A
  document fetched over HTTP(S) has no directory on your machine, so a local reference found in it is only
  accepted inside one of these roots.
- `whitelisted-paths`: This option allows you to generate only needed endpoints and related models. Be carefull,
  that option will filter models used by whitelisted endpoints and generate model & normalizer only for them.
  Models that are not reachable from any whitelisted endpoint are skipped entirely: an invalid schema referenced
  only by non-whitelisted endpoints will not make the generation fail (errors in models used by whitelisted
  endpoints are still reported). Here is
  some examples about how to use it:

```php
return [
  // your usual configuration ...
  'whitelisted-paths' => [
    '\/foo$',
    ['\/foo\/(bar|baz)'],
    ['\/foo$', 'GET'],
    ['\/foo$', ['POST']],
    ['\/foo$', ['POST', 'PUT']]
  ],
];
```
There is many ways to use it, first you atleast need a regex defining which endpoint is whitelisted. This endpoint
can be either a string or in an array. If you don't provide any HTTP method, we will just accept any methods, but
you can provide either a string or array as second argument to specify which method you accept, in any case
(`'get'` or `'GET'`). When several entries match a path, the methods of all of them are generated. The regex is
written without delimiters, and a `#` in it needs no escaping; a regex that does not compile is rejected with an
error before the generation starts.
- `endpoint-generator`: Generator which can specify custom endpoint interface & corresponding trait. It accepts either
 a class name or a ready-made instance implementing `\Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface`,
 so you can build it yourself with the dependencies of your choice. A class name is built with the constructor of the
 endpoint generator of the OpenAPI version being generated, so the class extends the one of that version:
 `\Jane\Component\OpenApi2\Generator\EndpointGenerator` (OpenAPI 2.0), `\Jane\Component\OpenApi3\Generator\EndpointGenerator`
 (OpenAPI 3.0) or `\Jane\Component\OpenApi31\Generator\EndpointGenerator` (OpenAPI 3.1 and 3.2). A class built for
 another version is rejected with an error.
- `operation-namings`: An array of `\Jane\Component\OpenApiCommon\Naming\OperationNamingInterface` instances used to
  generate client method names and endpoint classes. Instances are consulted in order and must return `''` to defer to
  the next one. Defaults to `operationId`-based naming with URL-based fallback. See the
  [Custom operation naming](#custom-operation-naming) section for more details.
- `custom-query-resolver`: This option allows you to customize the query parameter normalizer for each of the API
 endpoint with a userland callback. Here is all possible combinations::
```php
use App\BoolCustomQueryResolver;
use App\IntCustomQueryResolver;
use App\BarCustomQueryResolver;
use App\BazCustomQueryResolver;

return [
  // your usual configuration ...
  'custom-query-resolver' => [
    '__type' => [
      'bool' => BoolCustomQueryResolver::class,
      'int' => IntCustomQueryResolver::class,
    ],
    '/foo' => [
      'get' => [
        'bar' => BarCustomQueryResolver::class,
        'baz' => BazCustomQueryResolver::class,
      ],
      'post' => [
        'bar' => BarCustomQueryResolver::class,
      ],
    ],
  ],
];
```
There are many ways to use it. You can either use the `__type` key to specify a custom query normalizer for a
 given type (`bool`, `int`, `string`, ...) and give it your class that contains the custom normalizer by
 extending the generated runtime `CustomQueryResolver` class. You can also filter the usage of your custom
 normalizer by giving the exact path, method and parameter name where you want to apply it.
- `pagination`: Generates a `<operation>Paginated()` sibling method for the configured GET operations. It returns a
 `\Generator` that requests the pages one after the other and yields their items. Disabled by default. See the
 [Paginated operations](#paginated-operations) section for more details.
- `generate-error-exceptions`: Will generate a dedicated exception class for every declared error response (status >= 400)
 and throw it with the deserialized typed error model. An error response without a model gives its body through
 `getBody()` instead: the decoded JSON, or the raw body of another content type (`text/plain`, XML...). The `default`
 response only covers the statuses no other response declares: a 2xx one returns its value, and any other one throws
 `<Operation>DefaultException`, which extends the generated `DefaultException` (an `ApiException`, neither a
 `ClientException` nor a `ServerException`) and gives the status through `getStatusCode()`. When disabled, declared
 error responses are denormalized into their typed model and returned like any other response, and a non-2xx status
 reaching `default` is an unmatched response. Undeclared statuses remain governed by `throw-unexpected-status-code`.
 A malformed JSON body always throws a `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException`. By
 default, it's enabled.
- `throw-unexpected-status-code`: Will throw a `BadResponseException` if nothing has been matched during
 the transformation of the Endpoint body (including described exceptions). This exception extends
 `UnexpectedStatusCodeException` and exposes the original response through its `getResponse()` method.
 By default, it's enabled (since 8.0; it was disabled before). When disabled, an unmatched response makes the
 endpoint return `null` explicitly.
- `custom-string-format-mapping`: This option allows you to specify in which class a string property will be
 deserialized according to it's format option. It can be used to customize a date-time field, or to add non supported
formats. More details in the dedicated section.

## Query parameter serialization (OpenAPI 3.x)

For `query` parameters, Jane reads the OpenAPI [`style`](https://spec.openapis.org/oas/v3.0.3#style-values) and
`explode` fields and generates a `getQueryStyles()` method in each affected Endpoint class. The runtime then
serializes values accordingly:

| Style | `explode: true` | `explode: false` |
|-------|-----------------|------------------|
| `form` (default) | objects: each property becomes a top level pair (`?name=john&country=SE`); arrays repeat the parameter name (`?param=a&param=b`) | values joined with `,` (`?color=blue,black`; objects interleave keys and values: `?color=R,100,G,200`) |
| `spaceDelimited` | like `form` exploded | values joined with a space (`?color=blue%20black`) |
| `pipeDelimited` | like `form` exploded | values joined with `\|` (`?color=blue\|black`) |
| `deepObject` | bracket notation at every level (`?filter[from]=a&filter[range][to]=b`) | not applicable |

When neither `style` nor `explode` is set, OpenAPI defaults apply (`form` for query parameters, `explode: true`
when style is `form`). These defaults are only materialized for parameters whose schema is an `object` or an
`array`: scalar parameters keep their historical encoding.

Additional rules:

- Nesting beyond the first level uses PHP bracket notation with explicit indices, e.g.
  `?search[address][city]=NY` or `?tags[0]=a&tags[1]=b`. The OpenAPI specification does not define deeper
  nesting, so this is Jane's convention.
- `spaceDelimited`, `pipeDelimited` and non-exploded `form` only support flat values; providing nested
  arrays/objects throws an `\InvalidArgumentException` when building the query string.
- Parameters declaring a `content` field are serialized from their content and ignore `style` / `explode`,
  as specified by OpenAPI.

## Request bodies (OpenAPI 3.x)

The `getBody()` method of an endpoint sends its body with the first media type of `requestBody.content` the
value matches. Media types are matched without their parameters and case-insensitively:
`application/json; charset=utf-8` and `Application/JSON` are JSON, and the declared media type, parameters included,
is the `Content-Type` sent.

| Media type | Body sent |
|------------|-----------|
| `application/json`, any `+json` | JSON. A list is a JSON array whatever its keys, an empty list included (`[]`). A `date` or `date-time` body is a JSON string in the `full-date-format` or `date-format` format. A required body whose schema allows `null` sends `null` |
| `application/xml`, `text/xml`, any `+xml` | encoded with the `xml` format of the serializer. The serializer built by `Client::create()` has no XML encoder: create the client with a serializer that has Symfony's `XmlEncoder` (`new Client($httpClient, $serializer)`), or the request throws a `\LogicException`. A string or a resource is sent as is |
| `application/x-www-form-urlencoded` | form encoded. A property with an `encoding` `style`, `explode` or `allowReserved` is serialized like a query parameter with that style (`tags=a&tags=b` for an exploded `form`), a property with a JSON `encoding.contentType` as its JSON. The other properties keep the PHP bracket notation (`tags[0]=a`) |
| `multipart/form-data` | one part per property. A list of strings, numbers, booleans or files gives one part per item, under the name of the property; an object or a list of objects one JSON part (`Content-Type: application/json`); a number its string and a boolean `true` or `false`. A file part without a known extension is `application/octet-stream`. A part takes the first concrete type of its `encoding.contentType`, and the `encoding.headers` whose schema has a `const` or a `default` |
| any other type (`text/plain`, `application/octet-stream`) | as is: a string or a resource, a number or a boolean as its string, an array or an object as its JSON |
| a range (`*/*`, `text/*`, `application/*`) | as is, with a concrete type: `text/plain` for `text/*`, `application/json` for an array or an object, `application/octet-stream` for a string or a resource. `application/*+json` is sent as `application/json` |

A binary body (`format: binary`, or a 3.1 `contentMediaType` without `contentEncoding`) accepts a string, a
resource or a PSR-7 `StreamInterface`.

When `requestBody.content` declares several media types, the endpoint constructor and the client method take a last
`?string $contentType = null` argument to choose one:

```php
$client->createPet($pet);                                        // the first media type the body matches
$client->createPet($pet, 'application/x-www-form-urlencoded');   // form encoded
```

The type is matched without its parameters and case-insensitively. A type the operation does not declare throws an
`\InvalidArgumentException`, and so does a body that does not match the schema of the chosen type.

## Namespacing generated code with `x-namespace`

By default, Jane generates every Endpoint in `Endpoint\`, every Model in `Model\`, ... With the OpenAPI
[Specification Extensions](https://spec.openapis.org/oas/v3.1.0#specification-extensions) mechanism, you can opt-in
to a sub-namespace per artifact by declaring an `x-namespace` attribute:

- on an **operation**: its Endpoint class (and the Models generated for its inline request bodies / responses, see
  below) moves to `Endpoint\<x-namespace>\`
- on a **schema** (`components.schemas` entry in OpenAPI 3.x, `definitions` entry in OpenAPI 2): its Model,
  Normalizer and Validator classes move to `Model\<x-namespace>\`, `Normalizer\<x-namespace>\`, ...

```yaml
paths:
  /users:
    get:
      operationId: getUsers
      x-namespace: Admin\Reports
      responses:
        '200':
          description: OK
          content:
            application/json:
              schema:
                $ref: '#/components/schemas/User'
components:
  schemas:
    User:
      x-namespace: Directory
      type: object
```

With this specification:

- `Endpoint\Admin\Reports\GetUsers` is generated instead of `Endpoint\GetUsers`
- `Model\Directory\User` (+ its normalizer / validator) is generated instead of `Model\User`

Rules:

- The value may contain several segments separated by `\` or `/`, e.g. `"Admin\Reports"` or `"Directory/Users"`.
  Each segment is sanitized like class names (invalid characters removed, reserved words prefixed with `_`,
  e.g. `"list"` becomes `_List`).
- Artifacts without the attribute keep the flat layout: adding `x-namespace` only affects annotated artifacts.
- Inline request body / response models of a namespaced operation inherit the operation's namespace, so they stay
  next to their endpoint. A schema referenced by that operation which declares its own `x-namespace` always wins:
  explicit attributes are never overridden.
- Renaming or removing an `x-namespace` attribute after generation changes the FQCNs of the affected classes and is
  therefore a BC break for consumers of your generated library.

## `anyOf`, `oneOf` and union types

A property whose schema is a `oneOf` or an `anyOf` becomes a union of its branches: `int|string` for primitive
branches, `TypeOne|TypeTwo` for `$ref` branches. The same applies when the union is declared on a component schema:
every property referencing that component gets the union.

```yaml
components:
  schemas:
    Identifier:
      type: object # optional: a `type: object` schema only carrying a oneOf is a union too
      oneOf:
        - type: integer
        - type: string
    Holder:
      type: object
      properties:
        id:
          $ref: '#/components/schemas/Identifier' # int|string
        payload:
          oneOf:
            - $ref: '#/components/schemas/TypeOne'
            - $ref: '#/components/schemas/TypeTwo' # TypeOne|TypeTwo
```

### Inline object branches

Each inline object branch (a `type: object` schema with `properties`) of an OpenAPI 3.0 / 3.1 `anyOf` or `oneOf` gets
its own model, named by its position: `…AnyOf0`, `…AnyOf1`, `…OneOf0`. A `$ref` branch keeps the model of the schema
it references. With `enums-as-objects`, each branch gets its own enums (`…AnyOf0Error`, `…AnyOf1Error`). Scalar and
nullable unions (`anyOf: [{type: string}, {type: 'null'}]`) are unchanged.

> **Changed in 8.x (GH#1187):** the inline branches of an OpenAPI 3.0 `anyOf` used to share one `…AnyOf` model, and an
> OpenAPI 3.1 `anyOf` or a `oneOf` of inline objects got no model. Regenerating changes these class names
> (`…AnyOf` becomes `…AnyOf0`, `…AnyOf1`, …) and the types of the properties, responses and exceptions using them.

### How a branch is picked

When several branches are objects, the normalizer picks the model of the branch the data belongs to:

1. the `discriminator`, when the union declares one;
2. else the property that the branches narrow to their own value, through `const` or a one-value `enum`
   (`{"error": "invalid_grant"}`);
3. else the properties that only one branch declares: the data has one of them, and none that only another branch
   declares (a key no branch declares does not count). A branch declaring only properties that others declare too
   takes the data that has no property of another branch.

Data that no branch matches keeps its decoded value instead of losing its fields to the first branch: declare a
`discriminator` or a narrowed property to make every value land in a model.

Several list branches (`oneOf: [{type: array, items: {$ref: Cat}}, {type: array, items: {type: integer}}]`) are told
apart by their items: a list goes to the branch whose item type every item matches. A list of a union is documented
`list<A|B>`, as its items are read one by one.

### Discriminator values

A `discriminator` `mapping` entry may be a pointer (`#/components/schemas/Cat`), the same pointer without its `#`
(`components/schemas/Cat`), or a bare schema name (`Cat`). A branch that the `mapping` leaves out, or every branch of
a `discriminator` without a `mapping`, is told by its schema name (`Cat`), as the specification says. An inline branch
is told by the value its `const` or one-value `enum` gives the discriminator property.

In OpenAPI 2.0, a definition with a `discriminator` (the name of the property) is the parent of every definition that
composes it with `allOf: [{$ref: '#/definitions/Pet'}, …]`. Such a child is told by its definition name, or by its
`x-discriminator-value` extension when it has one, and its class extends the parent class. The undocumented form, an
`enum` of child definition names on the parent, is still read.

### Nested `$defs`, `$id`, `$anchor` and `$dynamicRef` (OpenAPI 3.1)

The `$defs` of an OpenAPI 3.1 schema generate their models, named after their key, and a `$ref` to them
(`#/components/schemas/Foo/$defs/Bar`) is typed with that model. The component schemas are named first: a nested
definition sharing the name of a component is the one renamed (`Pet2`).

A `$ref` resolves against the `$id` of its schema, and reaches an `$id`, an `$anchor` (`#pet`) or, statically, the
`$dynamicAnchor` of a `$dynamicRef`, as described for [JSON Schema](../json_schema/component.md).

### A single `$ref` in `allOf`

A schema nested in another one (a property, an item, a union branch) that only wraps one `$ref` in `allOf`, to add
annotations such as `description`, `readOnly`, `default` or, in OpenAPI 3.0, `nullable: true`, is typed with the
referenced model: no copy of the model is generated for it. A component, a request body or a response written this
way keeps a class of its own, as operations and other schemas name it.

### Responses

A response whose schema is a `oneOf` or an `anyOf` of models returns the model of its branch, picked by the
`discriminator`, else by the property every branch narrows to its own value. For example, with OAuth errors:

```yaml
'400':
  content:
    application/json:
      schema:
        anyOf:
          - type: object
            properties:
              error: { type: string, const: invalid_code }
          - type: object
            properties:
              error: { type: string, const: invalid_grant }
```

a body `{"error": "invalid_grant"}` throws the exception with a `…AnyOf1` model. The constructor parameter and the
getter of the exception are typed with the union of the branch models and named without the position
(`getTokenPostResponse400AnyOf()`), or `getModel()` when the branch models have unrelated names; the union is nullable
when another content type of the response has no model. For an error, a value that names no branch, or a union
without such a property, uses the first branch model. A success response returns the model of the matching branch
(each item of an array response too), and the client method documents the union of the branch models; a value that
names no branch, or a union without such a property, returns the decoded JSON.

Limits:

- No base class is generated for a `oneOf` schema. In OpenAPI 3.x, use a `discriminator` with a `mapping` (or an
  `enum` of child names) on the parent schema to generate a parent class with its children: the children that
  compose the parent with `allOf` are not looked up as they are in OpenAPI 2.0.
- In OpenAPI 3.0, a `type: object` schema with its own `properties`, or whose `oneOf` has inline object branches, keeps
  being generated as before for a property (a model, or a map of values). Move the branches to `components.schemas`
  and reference them to get a union.

## Using a generated client

Generating a client will produce same classes as the [JSON Schema](../json_schema/component.md) library:

- Model files in the `Model` namespace
- Normalizer files in the `Normalizer` namespace
- A `JaneObjectNormalizer` class in the `Normalizer` namespace

Furthermore, it generates:

- Endpoints files in the `Endpoint` namespace, each API Endpoint will generate a class containing all the logic to
 go from Object to Request, and from Response to Object with the generated Normalizer
- `Client` file in the root namespace containing all API endpoints

## Creating the API Client

Generated `Client` class have a static method `create` which act like a factory to create your Client:

```php
$apiClient = Vendor\Library\Generated\Client::create();
```

> [!NOTE]
> If you are using Symfony recipe, the client will be autowired. So you can use it anywhere by using your Client class

> [!NOTE]
> Optionally, you can pass a custom HTTP client implementing
> `Symfony\Contracts\HttpClient\HttpClientInterface`. If you wish to use the constructor to reuse existing
> instances, sections below describe the 2 services used by it and how to create them.

### Creating the Http Client

The main dependency of the `Client` class is an HTTP client implementing
[`Symfony\Contracts\HttpClient\HttpClientInterface`](https://symfony.com/doc/current/components/http_client.html).
Jane's runtime never throws on 3XX/4XX/5XX responses: responses are consumed with the no-throw variants of the
Symfony HttpClient read methods, and the generated code maps status codes to models / exceptions itself (as it
historically did on top of PSR-18).

The recommended way of creating the client is Symfony's factory:

```php
$httpClient = \Symfony\Component\HttpClient\HttpClient::create();
```

This is exactly what the static `create` method does when you do not provide one. You can pass any decorator-built
client, for example one configured with a base URI, proxy settings or a custom timeout.

> [!TIP]
> If you migrate from Jane 7.x: PSR-18 / PSR-7 clients are no longer accepted. Wrap your previous setup into a
> `Symfony\Contracts\HttpClient\HttpClientInterface` implementation instead (or switch to `HttpClient::create()`).

### Creating the Serializer

Like in [JSON Schema component](../json_schema/component.md), creating a serializer is done by using the
`JaneObjectNormalizer` class:

```php
$normalizers = [
  new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(),
  new \Vendor\Library\Generated\Normalizer\JaneObjectNormalizer(),
];

$serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder()]);
$serializer->deserialize('{...}');
```

With Symfony ecosystem, you just have to use the recipe and all the configuration will be added automatically.
This serializer will be able to encode and decode every data respecting your OpenAPI specification thanks to autowiring
of the generated normalizers.

## Using the API Client

Generated code has complete [PHPDoc](https://www.phpdoc.org/) comment on each method, which should correctly describe
the endpoint. Method names for each endpoint depends on the `operationId` property of the OpenAPI specification. And if
not present it will be generated from the endpoint path:

```php
$apiClient = Vendor\Library\Generated\Client::create();
// Operation id being listFoo
$foos = $apiClient->listFoo();
```

Also depending on the parameters of the endpoint, it may have 2 to more arguments.

Historically, each generated method accepted a trailing `$fetch` argument (`FETCH_OBJECT` / `FETCH_RESPONSE`). This
parameter was removed in 8.0. For a raw response, use `executeRawEndpoint`:

```php
$apiClient = Vendor\Library\Generated\Client::create();
$response = $apiClient->executeRawEndpoint(new Vendor\Library\Generated\Endpoint\ListFoo());

// $response is a Symfony\Contracts\HttpClient\ResponseInterface:
// reading it with the default $throw = true throws on 4xx/5xx, pass false to handle the status yourself
$statusCode = $response->getStatusCode();
$body = $response->getContent(false);
```

This allows custom work when the API does not return a standard JSON body. See [Fetch modes](#fetch-modes) below for
the new, per-operation ways of controlling when requests are sent and parsed.

## Paginated operations

List endpoints usually return one page at a time. The `pagination` option generates a `<operation>Paginated()` method
next to the client method of each configured GET operation. It takes the same arguments and returns a `\Generator`
that yields the items of every page:

```php
$apiClient = Vendor\Library\Generated\Client::create();

foreach ($apiClient->listItemsPaginated(['limit' => 50]) as $item) {
    // $item is a Vendor\Library\Generated\Model\Item, whatever page it comes from
}
```

The generator is lazy: a page is only requested once the previous one has been consumed, so breaking out of the loop
stops the requests. Pages are requested and parsed eagerly, with `executeRawEndpoint()` and `parseResponse()`:
[fetch modes](#fetch-modes) do not apply to paginated methods. Documented error responses throw their exceptions while
iterating.

Each entry of the option is `[path regex, method, config]`. The path regex and the method follow the
`whitelisted-paths` semantics; only `GET` operations can be paginated, and the method can be omitted
(`[path regex, config]`). The `strategy` key of the config tells how the next page is requested:

```php
return [
  // your usual configuration ...
  'pagination' => [
    // ?cursor=… comes from the "meta.nextCursor" property of the body, stops when it is null or empty
    ['^/items$', 'GET', ['strategy' => 'cursor', 'param' => 'cursor', 'next-cursor' => 'meta.nextCursor', 'items' => 'data']],
    // ?page=… is incremented from its default in the specification (1 otherwise), stops on the first empty page
    ['^/repos$', 'GET', ['strategy' => 'page', 'param' => 'page']],
    // follows the RFC 8288 `Link: <…>; rel="next"` response header, stops when there is none
    ['^/repos/\{owner\}/issues$', 'GET', ['strategy' => 'link-header']],
    // follows the full next page URL read from the body, stops when it is missing, null or empty
    ['^/users$', 'GET', ['strategy' => 'next-link', 'next' => '@odata.nextLink', 'items' => 'value']],
  ],
];
```

| Key | Description |
|-----|-------------|
| `strategy` | `cursor`, `page`, `link-header` or `next-link`. Required. |
| `items` | Path of the items array in the response model, such as `data` or `results.list`. Required by `cursor` and `next-link`. When omitted, the response itself must be a JSON array of items. |
| `param` | The query parameter sent with the cursor (`cursor`) or the page number (`page`). It must be declared on the operation. |
| `next-cursor` | `cursor` only: path of the next cursor in the response model. |
| `next` | `next-link` only: path of the next page URL in the response model. |
| `yield` | `items` (default) yields every item. `pages` yields every page instead, for example to read an OData `@odata.deltaLink` on the last page. |
| `max-pages` | Stops after this many pages. |

Paths are JSON property names, separated by dots. A property name containing a dot, such as `@odata.nextLink`, is
matched as a whole.

The configuration is checked against the specification before anything is written: an unknown strategy, a missing
key, an undeclared `param`, a path that does not resolve on the response model, or an entry matching no operation make
the generation fail, with every problem listed.

Some limits apply:

- The `link-header` and `next-link` strategies merge the query string of the next page URL over the query parameters
  of the call. Every query parameter of that URL must be declared on the operation, otherwise the endpoint throws an
  `UndefinedOptionsException`. Values of `integer`, `number` and `boolean` parameters are cast back to their type.
  Like any PHP query string parsing, dots and spaces in parameter names become underscores.
- A next page URL pointing at another path than the operation throws an `\UnexpectedValueException`: only the query
  string of the URL is followed, on the same endpoint.
- To avoid endless loops, the iteration stops when a server sends the same cursor again, or a next page URL that does
  not change the query. A `page` endpoint that never returns an empty page needs `max-pages`.
- With `throw-unexpected-status-code` disabled, an undeclared status stops the iteration.

## Fetch modes

Jane 8.0 introduces a per-operation fetch strategy for **GET and HEAD** operations, controlled by the `x-fetch-mode`
OpenAPI extension and the `default-fetch-mode` generation option (ADR 0011). Every other verb (POST, PUT, PATCH,
DELETE, OPTIONS, ...) is **always eager** and must not declare the attribute: generation fails with a clean,
complete error listing every violation and its JSON pointer.

### Values

| Mode | Behavior |
|---|---|
| `lazy` (default) | Nothing is sent when the method is called: it returns a **lazy ghost proxy** of the endpoint's model class. The request (including body serialization and authentication) and its parsing happen on the first access of the proxy. |
| `eager` | The historical behavior: a blocking request is sent and parsed at call time, returning the parsed model directly. Documented exceptions are thrown at call time. |
| `preload` | The request is registered immediately and the method returns a lazy ghost proxy of the endpoint's model class. All in-flight requests of a client progress **concurrently** as soon as any of them is consumed; parsing happens on the first access of the proxy. |

```yaml
paths:
  /pets:
    get:
      operationId: listPets
      x-fetch-mode: preload   # lazy | eager | preload
      responses:
        '200':
          description: OK
```

Resolution precedence for GET/HEAD operations: the operation's own `x-fetch-mode`, then the `default-fetch-mode`
generation option, then `lazy`:

```php
return [
    // ...
    'default-fetch-mode' => 'eager', // applies to GET/HEAD operations without an explicit x-fetch-mode only
];
```

A value other than `lazy`, `eager` or `preload` is rejected with an error.

### Ghost proxies

`lazy` and `preload` methods return a **lazy ghost proxy** — an actual instance of the endpoint's generated model
class whose properties are uninitialized until first access. Reading any property (method, `foreach`, `instanceof`,
cloning, serializing: everything works as on a plain model) performs the request + parse and copies every property
of the parsed model onto the proxy, its additional properties included:

```php
$pet = $apiClient->getPet('pet-1'); // x-fetch-mode: lazy

// nothing has been sent yet:
$pet->name; // sends the request, parses the response — then returns "Rex"
```

Status-code mapping is fully preserved: on a 4xx/5xx response, the documented exception is thrown when the proxy
is first accessed instead of at call time. Dropping an unconsumed lazy proxy aborts its transfer too
(GC = drop-to-cancel), and an unconsumed proxy registers nothing (lazy) or an abortable transfer (preload).

The class of a proxy is fixed before the request is sent, so it can never become another class nor `null`. When
the response parses to anything else than an object of exactly that class, the first access throws a
`Jane\Component\OpenApiRuntime\Client\Exception\LazyResponseMismatchException`, whose `getValue()` gives the parsed
value. Regenerated clients never get there: such endpoints run eagerly (see below). The exception protects clients
generated before: use the `eager` fetch mode on the endpoint, or regenerate the client.

Ghosting relies on PHP native lazy objects, available since **PHP 8.4**: on older PHP versions deferred methods
fall back to the eager behavior at runtime. State introspection:

```php
$reflector = new \ReflectionClass($pet::class);
$reflector->isUninitializedLazyObject($pet);  // has the request been parsed yet?
$reflector->initializeLazyObject($pet);       // force send + parse now
```

### When modes cannot apply (non-ghost responses)

Endpoints whose success response denormalizes to anything else than a single generated model have no target class
(they emit `getTargetClass() = null`): their configured mode — even `lazy` or `preload` — **degrades to the eager
behavior**: a blocking request is sent and parsed at call time, and documented exceptions are thrown at call time.
The non-ghostable shapes are:

- JSON **arrays** (`list<...>` and homogeneous `items` arrays): `$pets = $apiClient->listPets(); // list<Pet>, parsed eagerly`;
- JSON **maps** and additional-properties objects (the runtime `JsonObject` / map value objects);
- scalar bodies (`type: string`, `integer`, `number`, `boolean`, enums...);
- no-content responses (`204`, `HEAD`...);
- endpoints returning **several distinct model classes** across statuses, or several content types per status;
- endpoints whose response can be **`null`**: a declared status without a schema (a `304`, a `404` without
  `generate-error-exceptions`...), or any undeclared status with `throw-unexpected-status-code: false`;
- **enums** (`enums-as-objects`), whose denormalizer gives an enum case;
- models with a **discriminator** whose denormalizer can give a subclass, and **unions** (`oneOf` / `anyOf`) whose
  response picks the model of its branch or falls back to the decoded JSON.

The runtime `Client::stream()` batching keeps working on raw responses only: batch them with
`executeRawEndpoint()` and parse each response yourself afterwards. Or use `preload` with `eager`-like non-ghostable
endpoints, which gives you the same call-time semantics.

```php
$raw = [$apiClient->executeRawEndpoint(new ListPets()), $apiClient->executeRawEndpoint(new ListOwners())];

// drive every in-flight response concurrently:
foreach ($apiClient->stream($raw) as $response => $chunk) {
    if ($chunk->isLast()) {
        // $response->getStatusCode() ...
    }
}
```

> [!WARNING]
> Responses are buffered by default: peak memory grows with payload size × parallelism. You can pass
> `'buffer' => false` through a decorator's `withOptions()` to stream bodies instead, but then responses must be
> consumed in order.

### Exception timing

| Mode | When the request is sent | When status exceptions are thrown |
|---|---|---|
| `eager` | At call time | At call time |
| `preload` | At call time (registered; sent on the first tick) | On first access of the ghost proxy |
| `lazy` | On first access | On first access, through the same mapping as eager |
| non-ghost endpoint | At call time | At call time |

`default-fetch-mode: eager` is the migration escape hatch if you rely on call-time exceptions from GET/HEAD endpoints
(see the [compatibility guide](../guides/compatibility.md)).

### Host, basePath and servers support

Jane OpenAPI never generates the complete URL with the host and the base path for an endpoint. Instead, it only
performs requests on the specified path.

When the specification declares a server URL (OpenAPI 3 `servers`, OpenAPI 2 `host` / `basePath`), the generated
static `create` method wraps the HTTP client with
`Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient`, a decorator rewriting request URLs to that
server URL (scheme, host, port and base path prepended). Jane OpenAPI will always try to use `https` if present in the
scheme (or if there is no scheme), and the first scheme present otherwise.

> [!NOTE]
> The base path is prepended explicitly (like the old HTTPlug `AddPathPlugin`): Symfony's `base_uri` request option
> cannot be used for this, as its RFC 3986 resolution drops the base URI path for the absolute-path URLs every
> generated endpoint uses.

This decorator is also applied when you provide your own HTTP client to the static `create` method. If you do not want
the server URL of the specification to be applied around your client (for example because it is already fully
configured with the correct base URL, or you manage the URL yourself through your own decorators), pass `false` as
fourth argument:

```php
$apiClient = Vendor\Library\Generated\Client::create($myHttpClient, [], [], false);
```

The parameter only exists on generated clients whose specification declares a server URL (OpenAPI 3 `servers`, OpenAPI 2
`host` / `basePath`).

For OpenAPI 3, the first server of the document is used:

- each `{variable}` of its URL is replaced by the `default` of the variable. A variable without a `default` makes the
  generation ignore the server, with a warning;
- a relative URL (`/v1`) is resolved against the location of the document when it was loaded from an http(s) URL.
  Otherwise, no server URL decorator is generated: the path of the server prefixes the URI of each endpoint
  (`/v1/pets`), and the host comes from the `base_uri` of the HTTP client you give to `create`:

```php
$apiClient = Vendor\Library\Generated\Client::create(HttpClient::create(['base_uri' => 'https://api.example.com']));
```

The `servers` of a path item or an operation are used too: the URI of such an endpoint is absolute
(`https://uploads.example.com/files`) and is sent as is, so it goes neither through the server URL of the document nor
through the `base_uri` of your HTTP client.

### Having custom decorators

The historical HTTPlug plugin system is replaced by plain **HTTP client decorator factories**. The second argument of
the static `create` method accepts any list of `callable(HttpClientInterface): HttpClientInterface` — classes with an
`__invoke` like the shipped decorators, or simple closures:

```php
$apiClient = Vendor\Library\Generated\Client::create(null, [
    // add default headers to every request
    static fn (HttpClientInterface $httpClient): HttpClientInterface => $httpClient->withOptions([
        'headers' => ['Accept-Language' => 'fr-FR'],
    ]),
]);
```

Decorators are applied left-to-right around the client, after the server URL decorator: they observe already rewritten
URLs. An exception thrown inside a decorator surfaces at call time for eager operations, and at the first access of
the ghost proxy for lazy ones.

### Authentication

We do generate a plugin for each authentication method declared in your scheme. It does support:

- `apiKey` in header & query for both OpenAPI v2 and v3.x, and in cookie for OpenAPI v3.x
- HTTP Basic for both OpenAPI v2 (`type: basic`) and v3.x, and HTTP Bearer for OpenAPI v3.x

Other schemes (`oauth2`, `openIdConnect`, `mutualTLS`) generate no class, and other HTTP schemes (`digest`, ...) a class
that sends no credentials: the generation prints a warning for each of them. Authenticate those requests with your own
decorator, given in the second argument of the static `create` method.

Quick example of how your authentication definition could look (OpenAPI v3):

```yaml
components:
  securitySchemes:
    BasicAuth:
      type: http
      scheme: basic
    BearerAuth:
      type: http
      scheme: bearer
    ApiKeyAuth:
      type: apiKey
      in: header
      name: X-API-Key
```

When your OpenAPI definition contains it, Jane will generate an Authentication namespace that contains all
authentication classes you need for your API. Each generated class implements
`Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin`: its `decorate(string $method, string $url, array &$options): void`
method receives the Symfony HttpClient request options by reference — header based authentication adds data to the
`headers` option, query parameter based authentication to the `query` option, and cookie based authentication adds its
`name=value` pair to the `Cookie` header, after the cookie parameters of the endpoint.

Then you give all your authentication classes to
`Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry` (a decorator factory), and pass it through the
second argument of the static `create` method.

An example Authentification directory:

![Authentication ](../images/authentication.png)

This `AuthenticationRegistry` class is used to match security scopes in your API, if an Endpoint require a certain
authentication method, then it will use it. You need to have `security` fields correctly made in your scheme in order
to use this class. If they're not set, you can simply pass the authentication plugin to your Jane Client.

Here is how you can use it:

```php
$authenticationRegistry = new AuthenticationRegistry([new ApiKeyAuthentication($this->apiKey)]);
$client = Client::create(null, [$authenticationRegistry]);
$foo = $client->foo();
```

You can replace `Client::create` first argument with your custom HttpClient if needed as usual.

## Custom operation naming

Client method names and endpoint class names are generated by implementations of
`\Jane\Component\OpenApiCommon\Naming\OperationNamingInterface`. By default, Jane uses the operation `operationId`
when available and falls back to URL-based naming. You can provide your own naming strategies with the
`operation-namings` option:

```php
return [
  // your usual configuration ...
  'operation-namings' => [
    new \App\Jane\PrefixedOperationNaming('api'),
  ],
];
```

A single instance can also be provided directly instead of an array. Instances are consulted in order: when one
returns `''`, the next naming of the chain is used. If every naming returns `''`, generation fails, so you generally
want to end your chain with the built-in namings (`\Jane\Component\OpenApiCommon\Naming\OperationIdNaming`,
`\Jane\Component\OpenApiCommon\Naming\OperationUrlNaming`) which provide the default behavior as fallback.

Here is an example implementation prefixing every non-GET operation:

```php
namespace App\Jane;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Naming\OperationNamingInterface;

class PrefixedOperationNaming implements OperationNamingInterface
{
  public function __construct(
    private readonly string $prefix,
    private readonly Naming $naming = new Naming(),
  ) {
  }

  public function getFunctionName(OperationGuess $operation): string
  {
    if ('GET' === $operation->getMethod()) {
      return ''; // defer GET operations to the next naming of the chain
    }

    return lcfirst(str_replace(' ', '', ucwords($this->prefix . ' ' . str_replace('/', ' ', $operation->getPath()))));
  }

  public function getEndpointName(OperationGuess $operation): string
  {
    if ('GET' === $operation->getMethod()) {
      return '';
    }

    $className = str_replace(' ', '', ucwords($this->prefix . ' ' . str_replace('/', ' ', $operation->getPath())));

    // make sure we do not generate a class named after a PHP reserved word
    return $this->naming->fixReservedClassName($className);
  }
}
```

When writing your own naming strategy, keep the following contract in mind:

- be deterministic and pure: called twice with the same operation, a naming must return identical results;
- be stateless: a naming instance may be reused for every operation of a specification (and even for several
  specifications);
- return valid PHP identifiers for method and class names, and try to keep them unique across the generated client
  (Jane additionally deduplicates colliding names with an incrementing suffix, but relying on it makes names depend
  on operation order);
- namings are OpenAPI version agnostic: when you need version specific data, detect the version through `instanceof`
  checks on `$operation->getOperation()`.

> [!WARNING]
> Providing this option replaces the whole default naming chain: built-in fallbacks and guards (such as the
> `operationId` fallback or PHP reserved word handling) only apply if you add the corresponding built-in namings at
> the end of your chain.

## Extending the Client

Some endpoints need sometimes custom implementation that were not possible to generate through the OpenAPI
specification. Jane OpenAPI try to be nice with this and each specific behavior of an API call has been seprated into
different methods which are public or protected.

As an exemple you may want to encode in base64 a specific query parameter of an Endpoint. First step is to create your
own Endpoint extending the generated one:

```php
namespace Vendor\Library\Generated\Endpoint;

use Vendor\Library\Generated\Endpoint\FooEndpoint as BaseEndpoint;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FooEndpoint extends BaseEndpoint
{
  protected function getQueryOptionsResolver(): OptionsResolver
  {
    $optionsResolver = parent::getQueryOptionsResolver();
    $optionsResolver->setNormalizer('bar', function (Options $options, $value) {
      return base64_encode($value);
    });

    return $optionsResolver;
  }
}
```

Once this endpoint is generated, you need to tell your Client to use yours endpoint instead of the Generated one. For
that you can extends the generated client and override the method that use this endpoint:

```php
namespace Vendor\Library\Generated;

use Vendor\Library\Generated\Client as BaseClient;
use Vendor\Library\Generated\Endpoint\FooEndpoint;

class Client extends BaseClient
{
  public function getFoo(array $queryParameters = [])
  {
    return $this->executeEndpoint(new FooEndpoint($queryParameters));
  }
}
```

Then you will need to use your own client instead of the generated one. To extends other parts of the endpoint you can
look at the generated code.

The constructor of the generated client is `final` (`create()` instantiates `new static(...)` and relies on its
signature): a subclass adds methods but cannot change how the client is constructed — wire dependencies through
`create()`'s `$additionalPlugins` / `$additionalNormalizers`, or build the `HttpClientInterface` and the serializer
yourself and pass them to the constructor.

## Custom string formats

Jane support some strings format, but it can't support all of them because it's an open keyword.
You may want to serialize a property to an UUID, or have a specific datetime format for a field (a datetime format that
is not the same as the one configured with `date-format` or `full-date-format`.

To do so, you need to provide:

- while generating the client: an associative array for the key `custom-string-format-mapping`
- at runtime: one or more Normalizer (which implement `Symfony\Component\Serializer\Normalizer\NormalizerInterface`)


### Example

Configuration file:

```php
return [
  'json-schema-file' => __DIR__ . '/json-schema.json',
  'root-class' => 'MyModel',
  'namespace' => 'Vendor\Library\Generated',
  'directory' => __DIR__ . '/generated',
  'custom-string-format-mapping' => [
    'uuid' => \Symfony\Component\Uid\UuidV4::class
  ]
];
```

Your OpenAPI schema:

```yaml
openapi: "3.0.0"
info:
  version: 1.0.0
  title: Example
paths:
  /some-path:
   get:
     summary: Get something
     operationId: getSomething
     responses:
       '200':
          description: Expected response to a valid request
          content:
            application/json:
              schema:
                $ref: "#/components/schemas/Something"
components:
  schemas:
    Something:
      type: object
      required:
        - id
        - uuid
      properties:
        id:
          type: 'integer'
        uuid:
          type: 'string'
          # the following keyword is important
          format: 'uuid'
```

Usage of the generated client:

```php
$client = \Vendor\Library\Generated\Client::create(
  $httpClient,
  [], // additional http client plugins
  // additional normalizers
  [
    new \Symfony\Component\Serializer\Normalizer\UidNormalizer()
  ]
);
```
