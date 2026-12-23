# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [8.2.1] - 2026-12-23
### Fixed
- [JsonSchema] [OpenApi] [GH#1214](https://github.com/janephp/janephp/issues/1214) **Changes generated code: regenerate to benefit.** With `validation`, a branch of a union (`oneOf`, `anyOf`) and the child of a model with a `discriminator` are validated again when the model that holds them is a property of another model. Since 8.2.0, a model gets the `skip_validation` context from the model that holds it, and it passed that context on to such a value, which its own constraint does not cover. So the value was only validated one level deep: below that, an invalid value went out on normalization and was accepted on denormalization. A generated normalizer now keeps what the caller asked for under the `caller_skip_validation` context key and gives it back to these values, at any depth. `skip_validation => true` on a call still skips every validation
- [OpenApi] **Changes generated code: regenerate to benefit.** Fix a `discriminator` not mapping correctly when several `mapping` values point to the same schema: only the first value gave the model. OpenAPI 3.0 and 3.1

## [8.2.0] - 2026-12-14
### Added
- [JsonSchema] Document JSON Schema draft-04, draft-06 and draft-07 as supported for generation, next to 2019-09 and 2020-12, with the behaviour that differs between drafts (`definitions`/`$defs`, tuples, `$id`/`id`, `$recursiveRef`/`$dynamicRef`, boolean `exclusiveMinimum`/`exclusiveMaximum`, `dependencies`). Documentation only, no code change
- [JsonSchema] [OpenApi] Symfony 8.2 support: the CI now tests Symfony 8.1 and 8.2 (PHP 8.4 and 8.5). The existing `^8.0` constraints already allow it, so nothing changes for installs
- [OpenApi] [GH#1176](https://github.com/janephp/janephp/issues/1176) An array response whose `items` schema is a `oneOf` or `anyOf` of object schemas with a `discriminator` now returns an array with, for each item, the model that the discriminator value names, through the `mapping` or the schema name. The client method documents the models, for example `(\App\Model\Accepted|\App\Model\ProblemDetails)[]`. Before, such a response came back as decoded JSON with `@return array`. An integer value such as `202` matches the mapping key `"202"`. An item whose value names no branch stays the decoded JSON, and an array whose items have no `discriminator` is unchanged
- [JsonSchema] [OpenApi] Generation warnings: the generation now reports what it ignores or cannot do instead of staying silent. The console prints each warning, and programmatic callers can listen to the new experimental `GenerationWarningEvent` (see ADR 0013) or read `Registry::getWarnings()`. OpenAPI documents get warnings for an unsupported security scheme (OpenAPI 2 `oauth2`, OpenAPI 3 `oauth2`, `openIdConnect`, `mutualTLS`, and HTTP schemes other than `bearer` and `basic`, whose authentication class sends no credentials), a server variable without a `default`, and an OpenAPI 3.2 document

### Changed
- [JsonSchema] [OpenApi] **Changes generated code.** A non-required property still holding its schema `default` is no longer sent on normalize, as the server assumes that value when the key is missing: before, its declared default made it always look set, so a model sent every default it declares. Required properties are always sent. **May need user code changes:** a property explicitly set to its default value is not sent either; to always send it, mark the property `required` in the schema
- [JsonSchema] [OpenApi] [GH#1187](https://github.com/janephp/janephp/issues/1187) **Changes generated code.** Each inline object branch of an `anyOf` or `oneOf` now gets its own model, named by its position (`…AnyOf0`, `…AnyOf1`, `…OneOf0`), and its own enums with `enums-as-objects`; a `$ref` branch keeps its model. Regenerating a client changes it as follows: the inline `anyOf` branches of OpenAPI 3.0 and JSON Schema, which shared one `…AnyOf` model and lost their `enum`s, become `…AnyOf0`, `…AnyOf1`, … (a single inline branch next to `null` is renamed `…AnyOf0` too); the branches of a JSON Schema `type: object` schema's `oneOf`, which shared one `…Sub` model, become `…OneOf0`, `…OneOf1`; an OpenAPI 3.1 `anyOf` or a `oneOf` of inline objects, which got no model, is now typed with the union of the branch models. A response that is such a union now returns the model of its branch, picked by the `discriminator`, else by the property each branch narrows with `const` or a one-value `enum` (`{"error": "invalid_grant"}`): a success response returns that model (for each item of an array response too) instead of the decoded JSON, and an error response throws its exception with that model, the exception taking the union of the branch models (nullable when another content type has no model) through a getter named without the position (`getTokenPostResponse400AnyOf()`), or `getModel()` for branch models with unrelated names (an error union with a `discriminator`)
- [JsonSchema] [OpenApi] [#1184](https://github.com/janephp/janephp/pull/1184) **Changes generated code: regenerate to benefit.** With `validation`, a generated normalizer builds the constraint of its model once and reuses it on later `validate()` calls, through the new `getValidationConstraint()` method of the generated `Runtime\Normalizer\ValidatorTrait`, instead of building a new constraint on every call. Constraints, `ValidationException` and violations are unchanged
- [OpenApi] **Changes generated code.** OpenAPI 3.0 and 3.1: when a request body declares several media types, the endpoint constructor and the client method take a last `?string $contentType = null` argument to choose the one the body is sent with (`$client->createPet($pet, 'application/x-www-form-urlencoded')`). `null` keeps the current behavior, the first media type the body matches. A media type the operation does not declare throws an `\InvalidArgumentException`, and so does a body that does not match the schema of the chosen one. **May need user code changes:** a subclass overriding such an endpoint constructor sees the new signature. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.0 and 3.1 `multipart/form-data`: a list of strings, numbers, booleans or files is sent as one part per item, under the name of the property, as the specification describes, instead of one JSON part. An object, a map or a list of objects stays one JSON part, now with `Content-Type: application/json`, and a file part whose name has no known extension gets `Content-Type: application/octet-stream`. **May need user code changes:** a server that parsed the JSON part of a list must read the repeated parts. Regenerate clients to benefit
- [OpenApi] An OpenAPI 3.2 document is generated as OpenAPI 3.1 (3.2 is a backward-compatible minor version) with a warning that its 3.2 features are ignored, and an OpenAPI 4.0 or later document is rejected with an explicit `OpenAPI 4.0.0 is not supported` error. Before, both were generated as 3.1 without a word. No regeneration needed
- [JsonSchema] [OpenApi] **Config previously accepted is now rejected.** A `mapping` entry only sets the options of its own document: `root-class` (JSON Schema), `namespace` and `directory`, plus, in OpenAPI, `whitelisted-paths`, `throw-unexpected-status-code`, `generate-error-exceptions`, `pagination` and `custom-query-resolver`. Any other option in an entry (`reference`, `strict`, `validation`, `enums-as-objects`, `date-format`…) was accepted and ignored, as the root options apply to every document; it is now rejected with `Option "X" in the "mapping" entry "<file>" is not supported per entry: set it at the root of the configuration.` An unknown key in an entry is rejected too. No regeneration needed
- [JsonSchema] [OpenApi] **Config previously accepted is now rejected.** An invalid `namespace` (`\Foo`, `Foo\`, `''`, a segment that is not a PHP identifier), at the root or in a `mapping` entry, is rejected before the generation, instead of generating code that does not compile
- [JsonSchema] [OpenApi] **Config previously accepted is now rejected.** An option of the wrong type (`'reference' => 'yes'`, `'whitelisted-paths' => '^/pets'`…) is rejected with an error naming the option and the expected type, from the console configuration and from `Jane::build()` / `JaneOpenApi::build()`. It was a PHP `TypeError` or was silently ignored. `null` still stands for the default of an option. These errors, like `enums-unknown-value` and `validation` ones, are `InvalidOptionException`s (an `\InvalidArgumentException` and a `JaneExceptionInterface`)
- [OpenApi] **Config previously accepted is now rejected.** A `default-fetch-mode` other than `lazy`, `eager` or `preload` is rejected; it silently fell back to `lazy`
- [JsonSchema] **Config previously accepted is now rejected.** The `custom-string-format-mapping` and `default-fetch-mode` options, which nothing in the JSON Schema generation reads, are rejected by the JSON Schema console as unknown options instead of being ignored. They are OpenAPI options
- [OpenApi] **Config previously accepted is now rejected.** A `whitelisted-paths` regex that does not compile, or a malformed entry, is rejected before the generation with the reason (`Compilation failed: missing closing parenthesis…`). Before, `preg_match()` warned and returned `false`, so the path was skipped without a word
- [OpenApi] **Config previously accepted is now rejected.** An `endpoint-generator` class built for another OpenAPI version (extending the `EndpointGenerator` of OpenAPI 3.0 for a 2.0 document, for instance) is rejected with an error telling which class to extend, instead of a `TypeError` from its constructor
- [JsonSchema] [OpenApi] The console prints `[OK] Done` once the files of a registry are written and fixed, through the new `GenerationProgressSubscriber::printSuccess()` (experimental, see ADR 0013), instead of when the generation ends. The generation and printer set-up of the `generate` commands moved to the `createGenerator()` and `createPrinter()` hooks: the OpenAPI command no longer overrides `executeGeneration()`

### Deprecated
- [OpenApi] `OperationGuess::getSecurityScopes()` is deprecated in favor of `getSecurityRequirements()`, which returns the alternative security requirements of an operation as a list of requirements

### Fixed
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0: a list or map whose items are written `{allOf: [$ref: Model], nullable: true}` is denormalized as the referenced model again, in a request or response body (it was the decoded JSON, with `\stdClass` objects) and in a model property, where a `null` item stays `null` and is documented `Model|null` (it became an empty model, which then failed to normalize). Regression from #1200
- [OpenApi] **Changes generated code: regenerate to benefit.** The `default` response of an operation only covers the statuses no other response declares, as the specification says. A 2xx status reaching it returns its value, as before. Any other status (1xx, 3xx, 4xx, 5xx) now throws the new `<Operation>DefaultException`, with the model of the `default` response (`null` for another content type), or with the body (`getBody()`) when the `default` response has no model or no content. These exceptions extend the new generated `DefaultException`, which implements `ApiException` and `WithResponseInterface` (not `ClientException` nor `ServerException`, as the status can be any) and gives the status through `getStatusCode()`. With `generate-error-exceptions: false`, such a status throws the `BadResponseException` (or returns `null` with `throw-unexpected-status-code: false`). OpenAPI 2.0, 3.0 and 3.1. **May need user code changes:** a non-2xx status reaching `default` returned its model (or `null` for a `default` without content, the case of many documents that only declare `default`); it now throws
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0 and 3.1: an error response with a content type the generator does not deserialize (`text/plain`, `application/xml`, `text/html`…) throws its exception, instead of returning `null` or throwing the `BadResponseException`. The exception gets the raw body (`getBody()`), or a `null` model when another content type of the response has a model. A 2xx status reaching a `default` response of such a content type returns the raw body. **May need user code changes:** these calls now throw the exception of their status
- [OpenApi] **Changes generated code: regenerate to benefit.** The exception of an error response without a model but with a body (a JSON scalar, array or object without a model, a JSON content type without a schema, a raw content type, or an OpenAPI 2.0 `type: file` error) now takes that body as its first argument and gives it through `getBody()`: the decoded JSON, or the raw body. Before, the value was lost. OpenAPI 2.0, 3.0 and 3.1. **May need user code changes:** the constructor of these exceptions is `(mixed $body, ResponseInterface $response)` instead of `(?ResponseInterface $response = null)`, and their `getResponse()` is no longer nullable
- [OpenApi] **Changes generated code: regenerate to benefit.** A malformed JSON body read into a model (a success, an error, a list) throws the `MalformedJsonException` (a `JaneExceptionInterface` and a `\RuntimeException`) that a body decoded by the generated code already threw, instead of the serializer's `NotEncodableValueException`. The generated `Runtime\Client\BaseEndpoint` gains a `deserializeResponse()` method, so this needs a regeneration, not a runtime update. OpenAPI 2.0, 3.0 and 3.1. **May need user code changes:** code catching `Symfony\Component\Serializer\Exception\NotEncodableValueException` around a client call must catch `MalformedJsonException`
- [OpenApi] **Changes generated code: regenerate to benefit.** A JSON response without a schema (OpenAPI 3.x `application/json: {}`), or with a schema the generator has no type for (`{}`, OpenAPI 2.0 `schema: {}`), returns the decoded JSON documented as `mixed`. Before, OpenAPI 3.x returned `null` and the others were documented `@return null`. OpenAPI 2.0, 3.0 and 3.1
- [OpenApi] **Changes generated code: regenerate to benefit.** A map of models (`type: object` with an `additionalProperties` model and no `properties`) returns an array of models that keeps the keys, documented `array<string, Model>`, a list of lists of models returns the models, documented `Model[][]`, and a map of scalars returns an array, documented `array<string, T>`. Before, they returned the decoded JSON, with `\stdClass` objects. OpenAPI 2.0, 3.0 and 3.1. **May need user code changes:** code reading these responses as objects (`$map->key`) must read them as arrays (`$map['key']`)
- [OpenApi] **Changes generated code: regenerate to benefit.** The `@return` of a response decoded without a model tells its type: a `number` is `float|int` (`json_decode()` gives an int for `2`; it was `int`, or `float` with a format or a float bound), a schema that allows `null` (OpenAPI 3.1 `null` type, 3.0 `nullable: true`, 2.0 `x-nullable: true`) adds `|null`, an OpenAPI 3.1 type list gives each type, and an object without a model is `\stdClass` (it was `@return null`). The model of a list error response is documented `Error[]`, not `Error[][]`. OpenAPI 2.0, 3.0 and 3.1
- [OpenApi] **Changes generated code: regenerate to benefit.** An operation that only produces `text/html` sends `Accept: text/html`, instead of an empty `Accept`, which refused every content type. `text/html` is still left out next to other types. OpenAPI 2.0, 3.0 and 3.1
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0 and 3.1 request bodies are sent with the serializer their media type needs. Before, these bodies went out as the model object itself, with a wrong `Content-Type`, without a body, or crashed:
  - a media type is matched without its parameters and case-insensitively: `application/json; charset=utf-8` and `Application/JSON` bodies are typed and sent as JSON, any `+json` type too, and `application/*+json` is sent as `application/json`
  - an `application/xml`, `text/xml` or `+xml` body is encoded with the `xml` format of the serializer; without an XML encoder (the serializer of `Client::create()` has none) the request throws a `\LogicException` naming Symfony's `XmlEncoder`, instead of sending the model object
  - a `text/plain`, `application/octet-stream` or other body is sent as a string: a number or a boolean as its string, an array or an object as its JSON. A media type range (`*/*`, `text/*`, `application/*`) is sent with a concrete `Content-Type`
  - `application/x-www-form-urlencoded`: the `encoding` of a property is applied: its `style`, `explode` and `allowReserved` (`tags=a&tags=b`, `ids=1|2`, `filter[color]=red`), and a JSON `contentType`. Properties without `encoding` keep the PHP bracket notation. In OpenAPI 3.1, whose model sets `style: form` when the document leaves it out, a `form` property needs an explicit `explode` (or `allowReserved`) to be styled
  - `multipart/form-data`: a float part no longer crashes the request, an OpenAPI 3.1 boolean part is sent as `true` or `false`, a part takes the first concrete type of a comma-separated `encoding.contentType` (`image/*, image/png` gives `image/png`) and the `encoding.headers` whose schema has a `const` or a `default`, and a list of files gets the default filename of each part
  - an empty array of models is sent as `[]` instead of no body, and a JSON list of scalars whose keys are not `0, 1, 2…` (after `array_filter()`) is sent as a JSON array instead of an object
  - a required body whose schema allows `null` (OpenAPI 3.0 `nullable: true`, OpenAPI 3.1 `type: [..., "null"]`) is a nullable argument and sends a JSON `null`. An OpenAPI 3.1 body with a type list (`type: [string, integer]`) is typed with each of them instead of `mixed`
  - a `date-time` or `date` body is a `\DateTimeInterface` argument, sent formatted with the `date-format` or `full-date-format` option
  - a `oneOf` or `anyOf` body whose branches are all models is typed with their union (plus `array`, accepted as before) and sent as JSON
  - a binary body (`format: binary`, or an OpenAPI 3.1 `contentMediaType` without `contentEncoding`) accepts a PSR-7 `StreamInterface`, as the binary properties of models already advertised: such a stream is sent as its resource or contents, also as a multipart part. It used to be dropped or crash the request
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** A property `default` that does not fit the PHP type of the property no longer makes the model class fatal (PHP checks property defaults when it compiles the class, and never coerces them). With `enums-as-objects`, an enum default becomes the enum case (`= \App\Model\Status::Active`), or stays the raw value with `enums-unknown-value: scalar` when it is not one of the enum values. A `date` or `date-time` default, a non-numeric or non-integral default on an integer, a default that is not a boolean, `"true"`, `"false"`, `"1"`, `"0"`, `1` or `0` on a boolean, and an enum default that is not one of its values are dropped. A boolean default of `"false"` or `"0"` now declares `false`: it declared `true`
- [OpenApi] **Changes generated code: regenerate only.** A required query or header parameter with a `default` is now sent with its default when not passed. Before, it was neither required from the caller nor filled in, so it was never sent
- [OpenApi] **Changes generated code.** An optional path parameter without a `default` (`required: false`, which the OpenAPI specification forbids but some documents use) is now an explicitly nullable argument (`?string $version = null`), placed after the required path parameters, so PHP 8.4 no longer reports an implicitly nullable parameter. **May need user code changes:** a call passing the path parameters by position must follow the new order; regenerating is enough otherwise
- [OpenApi] **Changes generated code.** OpenAPI 2: a request body follows `consumes`, and the global `consumes` applies to an operation that declares none (it was ignored). A body goes out as JSON when the operation consumes a JSON type (`application/vnd.api+json`, any `+json`) or declares none, with that type as `Content-Type`. It is form encoded for `application/x-www-form-urlencoded`, and sent as is with the first consumed type otherwise (`text/plain`, `application/octet-stream`). A model, object or array body still goes out as JSON. An integer, number, boolean, array, map or untyped body (`schema: {}`) is JSON encoded: an integer or map body used to crash the request. formData is sent as `multipart/form-data` when the operation consumes it, not only when a parameter is a `type: file`. **May need user code changes:** the `Content-Type` of these requests changes. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: `Accept` lists every type the operation produces but `text/html`, instead of only `application/json`. An operation's `produces` replaces the global one instead of being merged with it, and `produces: []` sends no `Accept`. **May need user code changes:** a server that negotiates on `Accept` may answer with another type. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: an explicit `collectionFormat` is applied to array query, path, header and formData parameters: `csv` gives `a=x,y`, `ssv` `a=x%20y`, `tsv` `a=x%09y`, `pipes` `a=x|y` and `multi` `a=x&a=y`. An array parameter without `collectionFormat` keeps the PHP bracket notation (`a[0]=x&a[1]=y`). A parameter named with `[]` (`tags[]`) is sent under that name (`tags[]=x&tags[]=y`) instead of `tags[0]=x`. The runtime gains a `tabDelimited` style, an optional `name` in a style declaration, and `getFormStyles()` and `getHeaderStyles()` hooks, empty by default, so OpenAPI 3 clients send the same requests. **May need user code changes:** the query string of these parameters changes. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: a `multipart/form-data` value is sent as a string: an integer as its digits, a boolean as `true` or `false`, an array or object as JSON, as in OpenAPI 3. Such values crashed the request. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2 responses: a `type: file` response, and a `type: string` response of an operation that produces no JSON (`text/plain`), return the raw body instead of failing to decode it as JSON. A string response of an operation that produces JSON and another type decodes a JSON body and returns any other body as is. A `default` response declared before the status codes no longer hides them: it is checked last. An `x-` key in `responses` no longer crashes the generation. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: an error response with a model, of an operation that produces a type other than JSON, throws its declared exception for a body that is not JSON or is empty, with a `null` model. It used to throw a serializer exception. **May need user code changes:** the model argument of these exceptions and their getter are now nullable. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: a body parameter without `required: true` is optional, as the specification says: its argument is nullable and defaults to `null` (when no required argument follows it), and a `null` body sends no body instead of the string `null`. **May need user code changes:** a subclass or a strict caller of these methods sees the new signature. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2 server URL: a document with a `basePath` and no `host` prefixes the `basePath` to the URI of each endpoint, where it was lost. With several `schemes`, `https` is used when listed and the first scheme otherwise, instead of always `https`. A `host` that holds a scheme (`http://api.example.com`) gives that scheme instead of `https://http://…`. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 2: the `custom-string-format-mapping` option is applied, as in OpenAPI 3. Regenerate clients to benefit
- [OpenApi] An unquoted `swagger: 2.0` in a YAML document, which YAML reads as a number, is accepted instead of being rejected as not being OpenAPI v2, v3 nor v3.1
- [JsonSchema] [OpenApi] **Changes generated code.** With `validation`, the generated validators follow the specification more closely. The new runtime constraints (`ReferenceConstraint`, `PropertiesConstraint`, `OnlyForType` and their validators, and `JsonEqualTo`) are copied into the generated `Runtime\Normalizer` namespace, so no runtime package needs upgrading: regenerate to benefit. See the "What is validated" section of the validation guide.
- [OpenApi] [GH#1178](https://github.com/janephp/janephp/issues/1178) An endpoint that produces more than one content type sends its default `Accept` header as one comma-separated line, such as `application/json, application/octet-stream`. Before, `getExtraHeaders()` returned an array, which Symfony HttpClient sends as one `Accept` line per content type, and proxies that keep only the first line, such as AWS CloudFront, dropped the others
  - **Regenerate only.** These cases crashed, refused valid data or reported confusing violations:
    - a model that references itself, directly or through other models, no longer runs out of memory on the first `denormalize()`: the constraint of a referenced model is built on first use
    - a violation inside a referenced model, an array of models or the additional properties keeps the path of its parents (`[shops][1][name]`), on input and on output: the parent validates them, and their own (de)normalizer no longer validates them a second time under its own root. A model with a `discriminator` and the branches of a union keep their own validation
    - a property holding a model no longer reports each violation of that model twice (`null` gave two identical "This value should not be null." violations)
    - a `number` accepts an integer in arrays and multi-types
    - with a `date-input-format` different from `date-format`, a `date-time` value may be in either format, so the normalizer no longer refuses every model it writes
    - a required `readOnly` or `writeOnly` property is not required in either direction (the normalizer never writes a `readOnly` property)
    - a `pattern` may hold a `#`, matches characters instead of bytes, and accepts `""` when it matches it
    - an object `const` or `enum` member keeps its keys
    - OpenAPI 3.1 and JSON Schema: `additionalProperties: false` no longer refuses the keys matching `patternProperties`
    - a `hostname` needs no top-level domain (`localhost`), and a `uuid` may be the nil UUID or any version
    - a `format`, `pattern`, `minLength` or `maxLength` only applies to strings: with `type: [string, integer]`, an integer is no longer checked as an email
  - **May need user code changes.** These checks are stricter, so data that passed before may now be refused with a `ValidationException`:
    - an `enum` or a `const` of integers, booleans, objects or arrays is checked; a `const` is compared strictly (`"5"` no longer equals `5`)
    - `multipleOf` below 1 (`0.5`) is checked
    - OpenAPI 2.0 and 3.0: the boolean `exclusiveMinimum` / `exclusiveMaximum` make `minimum` / `maximum` exclusive
    - the values of `patternProperties` and of an `additionalProperties` schema are validated, also on a model that declares no property
    - a payload that is `null` or a scalar where a model is expected is refused (unless the model accepts `null`), instead of becoming an empty model
    - the validation runs before the integer casts of the denormalizer: an integer sent for a `boolean` (`5`, `1`) is refused instead of being cast to `true`
    - an empty string is not a valid `uuid`
- [JsonSchema] [OpenApi] **Changes generated code.** Names built from the specification no longer produce PHP that does not parse or load, nor two things sharing one name. A name that worked keeps it. When two names collide, the first in document order keeps the name and the later ones get a numeric suffix (`2`, `3`…). Two schemas that describe the same model, such as one schema reached through two paths, still share one class.
  - **Regenerate only.** These cases used to emit invalid code or crash the generation; regenerating is enough:
    - path parameters: `{this}` gives `$this2`, and `{1st}` gives `$_1st`. A path parameter named like a property or variable of the endpoint (`queryParameters`, `formParameters`, `headerParameters`, `body`, `requestBody`, `accept`) gets a suffix where it clashes. Two parameters that clean to the same variable (`{user_id}` and `{userId}`) give `$userId` and `$userId2`
    - OpenAPI 2: a body parameter named like a path parameter or like `$queryParameters` gets a suffix, and the path parameter keeps its name
    - operations without an `operationId`: a path template whose parameter holds a `-`, a space, a `.` or a regex (`/items/{item-id}`, `/cluster/{id:.+}`) gives `getItemByItemId()` instead of a name with braces in it. Names that were valid are unchanged
    - an `operationId` that starts with a digit (`123start`) gives the method `_123start()`
    - with `enums-as-objects`, the enum value `class` gives the case `ValueClass`
    - a schema or property name with no Latin letter or digit (`Ελληνικά`) gives the class `Model` or the property `$property` instead of an empty name, which crashed the generation. Several such names are numbered. OpenAPI 3.0 still drops a component whose key does not match `^[a-zA-Z0-9.\-_]+$`, as the OpenAPI 3.0 specification restricts these keys
  - **May need user code changes.** These cases generated code that loaded, but called the wrong thing or lost a class:
    - client methods named like a method of the generated client get a suffix: an operation `create` gives `create2()` (it redeclared the static `create()` factory), and `executeEndpoint`, `executeRawEndpoint` and `stream` give `executeEndpoint2()`, `executeRawEndpoint2()` and `stream2()` (they overrode the runtime methods). The endpoint classes keep their names
    - classes whose names clean to the same name (`Foo-Bar`, `Foo_Bar`, `foo.bar`; a `nest.inner` property and a `nestInner` one; a definition named like `root-class`) each get their own class: `FooBar`, `FooBar2`, `FooBar3`. Before, the last one overwrote the file of the others, so `FooBar` held the last schema while every property typed `FooBar` expected the first. `FooBar` now holds the first schema, and the root class keeps the `root-class` name
    - security schemes whose names clean to the same class name (`api-key`, `api_key`) give `ApiKeyAuthentication` and `ApiKeyAuthentication2`. The second used to overwrite the first, so one scheme could not be configured
    - with `enums-as-objects`, cases are numbered from their base name: `AB`, `AB2`, `AB3`, `AB4` instead of `AB`, `AB2`, `AB22`, `AB222`
    - in a `mapping` of several documents, a class reached through a `$ref` from another mapped document is named after its own document (`Foo`), whatever the order of the entries. Before, when the referring document came first in the `mapping`, the class was named after the referring property (`TestFoo`)
- [OpenApi] A request body of `0` or `"0"` is no longer dropped
- [JsonSchema] [OpenApi] [GH#1187](https://github.com/janephp/janephp/issues/1187) A property that is a union of several models no longer hydrates the first one whatever the data: each object branch was tested with the same `is_array()`, so the first branch took the data of every branch, dropped the properties it does not declare and, with `enums-as-objects`, threw a `ValueError` for an enum value of another branch. The normalizer now picks the branch through the property the branches narrow with `const` or a one-value `enum`, else through the properties that only one branch declares; data that no branch matches keeps its decoded value
- [OpenApi] Generating a non-body parameter whose schema has no single `type` no longer triggers PHP 8.5's `Using null as an array offset is deprecated` notice
- [OpenApi] [GH#1181](https://github.com/janephp/janephp/issues/1181) A request body that is an array of models now goes out as a JSON array, whatever the keys of the PHP array are. Before, an array without the key `0`, such as one that `array_filter()` returns, went out without a body and without a `Content-Type`, and an array with other keys went out as a JSON object
- [OpenApi] [GH#1179](https://github.com/janephp/janephp/issues/1179) An error response with a model for one content type and none for another throws its exception for each content type. The content type without a model threw a `TypeError`. The model argument of the exception and its getter are now nullable, and the content type without a model passes `null`
- [JsonSchema] [OpenApi] Generation no longer runs out of memory on two documents whose `$ref`s point at each other: each referenced target is walked once per build. Such schemas, which used to crash, now generate
- [JsonSchema] [OpenApi] Generation no longer runs out of memory on a recursive schema without a model of its own, such as an "any JSON value" `oneOf` whose array and object branches reference it again: the recursion is typed `mixed`. Such schemas, which used to crash, now generate
- [JsonSchema] **Changes generated code.** A JSON Schema whose root is a `$ref` next to `$defs` or `definitions` now generates the models of its definitions; it generated nothing, without an error
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** A `$ref` to a schema `$id`, absolute or relative to the enclosing `$id`, in the same document or another mapped one, or to an `$anchor` or a draft-07 `$id: "#name"` (`#pet`, `other.json#pet`), now reaches the model of its target; it failed to resolve (`Unable to resolve pointer`) or read the wrong file. A `$ref` inside a nested `$id` (`#/$defs/Bar`, `$recursiveRef: "#"`) resolves against that `$id`. A relative `$ref` matching no known `$id` still resolves against the file, and the draft-04 `id` stays unsupported. No user code change, the generated code needs no newer runtime
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** A `$dynamicRef` is resolved to its `$dynamicAnchor` like a `$recursiveRef` (the usual recursive schema, a tree whose `children` are `Node[]`); it was typed `mixed`. The dynamic scope (an anchor overridden by a referencing schema) is not followed. No user code change
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.1: the `$defs` nested in a component schema generate their models, and the `$ref`s to them (`#/components/schemas/Foo/$defs/Bar`) are typed with these models; they were typed `object`, without a model. A nested definition sharing the name of a component is the one renamed (`Pet2`). No user code change
- [JsonSchema] [OpenApi] **Changes generated code.** A `$ref` whose JSON pointer escapes `/` or `~` (`#/definitions/a~1b`, `#/definitions/c~0d`) now reaches the model of its definition instead of being typed `object`
- [JsonSchema] [OpenApi] **Changes generated code.** A chain of references, such as an alias (`Animal: {$ref: '#/definitions/Pet'}`) or a `$ref` to a `$ref`, now reaches the model at the end of the chain, for schemas, request bodies and OpenAPI 3 parameters; it was typed `object` or `\stdClass`, and a chained parameter was dropped. Parameter references that point at each other leave the parameter out instead of never ending the generation
- [JsonSchema] [OpenApi] **Changes generated code.** A `$ref` inside an external file to another definition of that file (`#/definitions/Bar`) now gets its model; it was typed `object`
- [JsonSchema] [OpenApi] **Changes generated code.** The `oneOf` branches given as a `$ref` to another file now get their models (named by position, `…OneOf0`); the property was typed `object`
- [OpenApi] **Changes generated code.** A path item given as a `$ref`, to another file or, in OpenAPI 3.1, to `components.pathItems`, now generates its endpoints; it was skipped
- [OpenApi] **Changes generated code.** An OpenAPI 3 security scheme given as a `$ref` now generates its authentication plugin, under the name of the referencing entry; it was skipped
- [JsonSchema] **Changes generated code.** A JSON Schema `$ref` with sibling keywords (`{"$ref": "#/$defs/Pet", "type": ["object", "null"]}`) is now typed with the referenced model, nullable when the siblings allow `null`; it was typed `mixed`
- [OpenApi] **Changes generated code.** An OpenAPI 2 body or `formData` parameter given as a `$ref` (`#/parameters/…`) is now sent: a body parameter got its typed method argument but no body went out, and a `file` parameter did not make the request multipart. An OpenAPI 2 inline body next to `parameters` of the path item now gets its model and is sent; the model was looked up under a shifted parameter index
- [JsonSchema] [OpenApi] **Changes generated code.** With the `reference` option, a `$ref` key in runtime data, such as a MongoDB DBRef (`{"$ref": "users", "$id": 1}`), is denormalized as data: the generated normalizers read it as a JSON Reference only when a `document-origin` is in the context, and crashed with a `TypeError` otherwise
- [OpenApi] **Fixed by updating `jane-php/open-api-runtime`, without regenerating.** A lazy (`lazy` / `preload`) response keeps the additional properties of its model: the proxy only copied the public properties of the parsed model, and additional properties live in a private one. A proxy whose response parses to anything else than an object of exactly its class (a subclass, another branch of a union, `null`, a scalar) now throws a `Jane\Component\OpenApiRuntime\Client\Exception\LazyResponseMismatchException` on first access, with the parsed value in `getValue()`. Before, it silently stayed an empty model, or a proxy whose properties threw when read. `GhostFactory::supports()` tells whether a class can be proxied
- [OpenApi] **Changes generated code: regenerate clients to benefit.** A `lazy` / `preload` GET or HEAD runs eagerly when its response cannot be a proxy of one model class: a response that can be `null` (a `304`, a status without a schema, an undeclared status with `throw-unexpected-status-code: false`) now returns `null`, an enum response (`enums-as-objects`) returns its case instead of failing with `Cannot instantiate enum`, a model with a discriminator returns the subclass the discriminator names instead of the parent class, and a union response returns the model of its branch or the decoded JSON instead of an empty model. The runtime `Client` also runs an endpoint eagerly when its target class cannot be proxied (`GhostFactory::supports()`)
- [OpenApi] **Changes generated code: regenerate clients to benefit.** `Client::create()` registers Symfony's `BackedEnumNormalizer` and the new `Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer`, so an enum request body and a free-form object body (`type: object` without a model, a `$ref` to such a schema, a map with `additionalProperties`) are sent instead of failing with `Could not normalize object of type "stdClass"` (OpenAPI 2.0 and 3.x). A free-form object body goes out through `JsonPayload::encode()`, so an empty one is sent as `{}`, and a nested empty object stays `{}`. Requires `jane-php/json-schema-runtime` with this release
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** A `JaneObjectNormalizer` registered in a second `Serializer` now wires its model normalizers with that serializer: the generated `setNormalizer()` / `setDenormalizer()` drop the normalizers it had already wired with the first one
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** Normalizing a model whose required property was never set throws a `Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException` (a `\LogicException` and a `JaneExceptionInterface`) naming the class and the property, instead of PHP's `Error: must not be accessed before initialization`. Only for a property with a native type: one without is `null` when never set. Requires `jane-php/json-schema-runtime` with this release
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** A `date-time` with the default `date-format` keeps its fractional seconds when normalized: `2024-01-01T10:00:00.123456+00:00` is no longer sent as `2024-01-01T10:00:00+00:00`. A date without fractional seconds is sent as before, and a custom `date-format` is unchanged. A `date-time` with a lowercase `t` separator or `z` designator (`2024-01-01t10:00:00z`, allowed by RFC 3339 §5.6) is now read, and accepted by the generated validators, instead of throwing `InvalidDateException` or failing validation
- [JsonSchema] [OpenApi] **Changes generated code: regenerate to benefit.** Schemas and operations named after a PHP type (`object`, `mixed`, `null`, `string`, `int`, `float`, `bool`, `iterable`, `void`, `never`, `true`, `false`) or after the keywords `finally`, `fn`, `match`, `readonly` and `yield` no longer generate class names PHP refuses (`class Object` is a fatal error): they are prefixed like other reserved words (`_Object`, `_Match`). Only these classes change, and their old names could not be loaded
- [JsonSchema] [OpenApi] **Changes generated code.** With `validation`, `null` is accepted wherever the schema allows it, also when nullability is not written in a `type` list: a schema without `type` (`{}`), a `oneOf` or `anyOf` with a `null` branch (`[$ref, {type: null}]`) and an `enum` holding `null` (JSON Schema, OpenAPI 3.0 and 3.1). A schema without `type` still refuses `null` when its `enum` has no `null`, its `const` is not `null`, or every `oneOf` / `anyOf` branch refuses it. OpenAPI 2.0: `x-nullable: true` accepts `null`; the check was inverted, so an `x-nullable` property refused `null` while every other property accepted it. **May need user code changes:** in OpenAPI 2.0, a typed property without `x-nullable: true` now refuses `null`, as in OpenAPI 3.0. Regenerate to benefit
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** With `skip-required-fields`, a required nullable property set to `null` is sent as `null`, whatever `skip-null-values` says. It was left out, and the output validation then refused the model for missing a required key. A required property never set is still left out
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** A `null` stays `null` where the schema allows it, instead of becoming an empty model or crashing. A nullable model (`nullable: true`, `x-nullable: true`, or `null` in its `type`) gives `null` for a `null` response body, array item or map value. A `lazy` / `preload` GET whose response is such a model runs eagerly, so it can return `null`. A nullable list, date or enum held in an array or a map stays `null` instead of being iterated or parsed (`foreach()` on `null`, `Enum::from(null)`), and its docblock says so (`list<list<string>|null>`). With `strict: false`, a required `date` or `date-time` holding `null` is normalized as `null` instead of crashing on `format()`. A model that does not accept `null` still gives an empty model for `null`, which the validation reports
- [JsonSchema] [OpenApi] **Changes generated code.** A scalar where a model whose `type` is `object` is expected throws a Symfony `NotNormalizableValueException` instead of giving an empty model, whose required properties stayed uninitialized and crashed when read or normalized. **May need user code changes:** catch the exception where such payloads are expected. Regenerate to benefit
- [JsonSchema] [OpenApi] **Changes generated code.** JSON Schema and OpenAPI 3.1: a nullable enum (`type: [string, 'null']` or `[integer, 'null']` with an `enum`) gets its enum class with `enums-as-objects`, typed `?Status`, as in OpenAPI 3.0. A `null` in the `enum` list is no longer read as a case. **May need user code changes:** the property type changes from `?string` to the enum class. Regenerate to benefit
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** A map (`additionalProperties`) inside a union, such as a nullable map (`type: [object, 'null']`), is denormalized into a `JsonObject`: its branch only matched an object with numeric keys, so a map with string keys stayed the decoded array and was sent back as a list when empty
- [JsonSchema] [OpenApi] **Changes generated code.** JSON Schema and OpenAPI 3.1: a bare `type: object` (no `properties`, `patternProperties`, `additionalProperties`, `allOf`, `anyOf` nor `oneOf`) is a free-form object, as in OpenAPI 3.0: it is typed `iterable` and held in a `JsonObject`, so an empty object `{}` is sent back as `{}` instead of `[]`. Set `default-additional-properties` to `false` to keep it untyped. A value whose schema does not say it is an object (`{}`, the values of a free-form object) still comes back as `[]` when empty, as decoded JSON cannot tell `{}` from `[]`. **May need user code changes:** the property type changes from untyped to `iterable`, and the value is a `JsonObject` instead of an array. Regenerate to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.x: `in: cookie` parameters are sent, in a `Cookie` header (`session=abc; ids=1,2`), instead of being dropped. Values are percent-encoded, a list or an object is joined with `,` (`a,b`, `k1,v1,k2,v2`) and a `null` value is not sent. Endpoint constructors and client methods get an `array $cookieParameters = []` argument, after `$headerParameters`. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** A `type: number` parameter is typed `float` (its option accepts `int|float`) in OpenAPI 2.0 and 3.x. It was typed `int` unless its `format`, `default`, bounds or `enum` looked fractional, so `1.5` was refused. **May need user code changes:** a subclass of an endpoint or client sees the new signature
- [OpenApi] **Changes generated code.** OpenAPI 3.x: a parameter with a `content` instead of a `schema` is encoded with its media type, as JSON for `application/json` and `+json` types: `?filter={"a":1}` percent-encoded in the query, path and cookie, raw in a header. It was sent in bracket notation (`filter[a]=1`), and its argument is now typed from the schema of the media type. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.x: an array or object header parameter is sent with the `simple` style: `a,b` for a list, `k1,v1,k2,v2` for an object, `k1=v1,k2=v2` with `explode: true`. It was handed to the HTTP client as a PHP array. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.x: a `matrix` path parameter holding an object with `explode: true` is sent as `;R=100;G=200`, as the specification shows, instead of `;color=R=100;color=G=200`. Fixed in the generated `Runtime\Client\BaseEndpoint`: regenerate to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.x: a `spaceDelimited` or `pipeDelimited` query parameter with `explode: true` repeats its name (`a=x&a=y`), as the specification says, instead of joining its values. Fixed in the generated `Runtime\Client\BaseEndpoint`: regenerate to benefit. OpenAPI 2.0 `collectionFormat` is unchanged
- [OpenApi] **Changes generated code.** OpenAPI 3.x: a query parameter named with `[]` (`tags[]`) is sent under that name (`tags[]=a&tags[]=b`, percent-encoded), also when it declares no style, instead of `tags=a&tags=b`. The option key stays `tags`, and its documented key in the `$queryParameters` shape is now `tags` too. **May need user code changes:** the query string of these parameters changes. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.1: `allowReserved` is honoured; it was ignored. In OpenAPI 3.x, a value with `allowReserved` keeps the RFC 3986 reserved characters `:/?@!$'()*,;=` and the percent-encoded triples as they are, but `&`, `#`, `+`, `[`, `]`, `%` outside a triple, spaces and non-ASCII characters are encoded: `a/b&c#d` is sent as `a/b%26c%23d`. They were sent raw and broke the query string. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.1: a map query parameter (`type: object` with `additionalProperties`) takes an array and is sent with its style (`color=red&size=XL` by default). It was typed `string`, so an array was refused. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** `x-jane-skip-validation` on a query or header parameter accepts any value: the option is defined without a type check, default or normalizer, and documented `mixed`. Before, OpenAPI 2.0 and 3.0 removed the option, so passing it threw an `UndefinedOptionsException`, and OpenAPI 3.1 ignored the extension; its `Parameter` model now keeps the `x-*` extensions. Regenerate clients to benefit
- [OpenApi] OpenAPI 3.x: a parameter whose `style` its location does not allow (`matrix` in the query, `form` in a header…) stops the generation with every offending parameter and its location, instead of failing at runtime or being sent unstyled
- [OpenApi] **Changes generated code.** OpenAPI 3.x: header parameters named `Accept`, `Content-Type` or `Authorization` (any case) are ignored, as the specification says: the response content types, the request body and the security schemes set these headers. **May need user code changes:** they leave `$headerParameters`, which may disappear from a constructor or client method; configure authentication through the generated authentication plugins. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** An operation parameter overrides the path item parameter with the same `name` and `in` (OpenAPI 2.0 and 3.x), and takes its place. Both were kept: a path parameter got two arguments, and an option added up the types and `required` of both. **May need user code changes:** the arguments and option types of these operations can change. Regenerate clients to benefit
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0 and 3.1: a query, header, path or cookie parameter with a `content` whose schema is a model (`$ref`) or a list of models is typed with the model class (`Filter`, `Filter[]`), and encoded with the serializer of the client (JSON for `application/json` and `+json` types). An empty model is sent as `{}`. Before, the parameter was typed `array`, and a model was sent with `json_encode()`, which skips the normalizer (JSON property names, dates, nested models). The generated `Runtime\Client\BaseEndpoint` implements Symfony's `SerializerAwareInterface` (`setSerializer()`), and the generated `Runtime\Client\Client` calls it before building the request. The `Endpoint` interface and the `getQueryString()`, `getHeaders()` and `getUri()` signatures do not change. Regenerate the endpoints, `BaseEndpoint` and `Client` together: no runtime package update is needed. A model in a `content` parameter of another media type (`text/plain`) throws an `\InvalidArgumentException`. An endpoint used without the `Client` throws a `\LogicException` for a model until `setSerializer()` is called. Values that hold no model are sent as before. With `whitelisted-paths`, a model referenced only by a `content` parameter is kept. **May need user code changes:** these arguments and options are typed with the model class instead of `array`, so an array is refused
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** `allOf` composition keeps its data:
  - the properties of an `allOf` member that declares `properties` without `type: object` are part of the model; they were dropped
  - a property required by any schema of the composition (the wrapper, or another member than the one declaring it) is required in the model and its normalizer, as the class already was: such a property missing on normalize throws `UninitializedPropertyException` instead of being left out
  - **May need user code changes:** a schema nested in another one (a property, an item, a union branch) that only wraps a single `$ref` in `allOf`, next to annotations such as `description`, `nullable` (OpenAPI 3.0), `readOnly` or `default`, is now typed with the referenced model instead of a copy of it (`Owner::$pet` is a `Pet`, no more `OwnerPet`; `IssueAssignee` and the like disappear from a GitHub client). A definition, a request body or a response written this way keeps its own class
- [JsonSchema] [OpenApi] **Changes generated code: regenerate only.** Unions:
  - of several lists (`oneOf: [list of Cat, list of int]`) pick the list whose items all match, so the second list is reached; the first list took every list
  - OpenAPI 3.1: an `anyOf` of scalar branches (`[{type: string}, {type: integer}]`) and an `anyOf` whose `$ref` follows its `null` branch are typed (`string|int`, `?Cat`); they were `mixed`
  - **May need user code changes (docblocks only):** a list of a union is documented `list<A|B>` instead of `list<A>|list<B>`, as a list can mix the branches
- [OpenApi] **Changes generated code: regenerate only.** Discriminators:
  - a union `discriminator` without a `mapping` tells a branch by its schema name (`Cat`), as the specification says; it compared the value with `#/components/schemas/Cat`. A `mapping` entry written as a bare name (`Cat`) or a pointer without `#` (`components/schemas/Cat`) is understood, and an inline branch is told by the value its `const` or one-value `enum` gives the discriminator property. OpenAPI 3.0: a `discriminator` without a `mapping` no longer stops the generation with "must not be accessed before initialization"
  - normalizing a parent model whose discriminator property names a child no longer recurses until the stack overflows: only an instance of the child goes to the child normalizer
  - **May need user code changes:** OpenAPI 2.0: the standard discriminator is supported: a definition composing a definition with a `discriminator` through `allOf` is its child, told by its definition name or its `x-discriminator-value`, so `Cat extends Pet`, a `Pet` response gives a `Cat` for a cat, and a `lazy` response of the parent runs eagerly. Before, only the undocumented form with an `enum` of child names on the parent was read; it still is
- [JsonSchema] **Changes generated code: regenerate only.** JSON Schema keywords that were dropped:
  - a property whose schema is `true` is a `mixed` property (`false` still forbids it)
  - the properties declared under `then`, `else` and `dependentSchemas` are optional properties of the model, not validated as their presence depends on the data
  - `unevaluatedProperties: true` or a schema keeps the undeclared properties as additional properties when `additionalProperties` is not set
  - **May need user code changes:** a tuple, `prefixItems` (2020-12) or an `items` list (up to 2019-09), is typed by position (`array{0?: string, 1?: Cat, ...<int, int>}`) and each item is (de)normalized with the type of its position, the items after them with `items` or `additionalItems`; the whole list was read with the type of the first position. `type: [array, object]` keeps an object with keys as an object; an empty object stays an empty list, as a decoded JSON `{}` cannot be told from `[]`
  - no runtime package needs upgrading for these four entries (`allOf`, unions, discriminators, JSON Schema keywords): the new conditions are inline generated code
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0 and 3.1 servers:
  - the port of the server URL is kept (`http://127.0.0.1:8000/` lost its `:8000`)
  - each `{variable}` of the server URL is replaced by its `default` (`{scheme}://api.example.com:{port}/{version}`). A variable without a `default` gives a warning, and the server is ignored. A `port` variable without a `{port}` placeholder is still appended to the host
  - a relative server URL (`/v1`) no longer makes `Client::create()` throw. When the document was loaded from an http(s) URL, the server URL is resolved against it. Otherwise the path of the server prefixes the URI of each endpoint (`/v1/pets`), and the host comes from the `base_uri` of your HTTP client
  - the `servers` of a path item or an operation are used: such an endpoint returns an absolute URI (`https://uploads.example.com/files`), sent as is, so it does not go through the `base_uri` of your HTTP client or the document server. A relative one is resolved against the document location, or the document server when the document is a file
- [OpenApi] **Changes generated code: regenerate to benefit.** OpenAPI 3.0 and 3.1 `trace` operations get an endpoint and a client method. They were dropped without a word. A `whitelisted-paths` entry without methods includes them, and `TRACE` can be listed in one
- [OpenApi] **Changes generated code: regenerate to benefit.** The `summary` of an operation is the first line of the documentation of its client method and endpoint constructor, followed by its `description` (unless it repeats the summary). A `deprecated` operation gets `@deprecated` on its client method (and its paginated method) and on its endpoint class. The description of an operation without parameters is no longer lost from its client method
- [OpenApi] **Changes generated code: regenerate to benefit.** Authentication: an OpenAPI 2 `basic` security definition generates a `…Authentication` class taking a username and a password, sent as an `Authorization: Basic` header, as OpenAPI 3 `http` `basic` does. It generated nothing. An OpenAPI 3 `apiKey` sent `in: cookie` adds `name=value` to the `Cookie` header, after the cookie parameters of the endpoint. Its class sent nothing
- [OpenApi] In `mapping` mode, the root `whitelisted-paths`, `throw-unexpected-status-code`, `generate-error-exceptions`, `pagination` and `custom-query-resolver` apply to the entries that do not set them. They were ignored, so a root whitelist generated every operation. No regeneration needed, unless you relied on it
- [OpenApi] Two `mapping` entries that only differ by their `custom-query-resolver` get their own registry: the resolver of the first one was applied to both
- [OpenApi] `whitelisted-paths`: when several entries match a path, the methods of all of them are generated, instead of those of the first one only. Methods are matched in any case (`'get'`). A `#` in a regex no longer breaks it, in `whitelisted-paths` and `pagination`. OpenAPI 2.0, 3.0 and 3.1
- [OpenApi] **Changes generated code: regenerate to benefit.** With `whitelisted-paths` and `enums-as-objects`, the enums of the models a whitelisted operation needs are generated. They were pruned while the models kept using them, which did not compile. Clients without a whitelist are unchanged
- [OpenApi] An `endpoint-generator` instance, as the documentation describes it, is accepted. It was a `TypeError`, as the option only took a class name
- [JsonSchema] [OpenApi] The console no longer prints `[OK] Done` before writing the files: when writing them or running php-cs-fixer fails, it prints the error (`Could not write the generated files: …`) and exits with 1, instead of a success followed by a stack trace
- [JsonSchema] [OpenApi] The console prints its errors on the error output, also with `--quiet`, which hid them. An invalid configuration (an unknown or missing option) is printed as an error instead of a stack trace
- [JsonSchema] A schema that is not valid JSON fails with `Could not parse JSON Schema "<file>": <error>` (with the line, when `seld/jsonlint` is installed), instead of `Syntax error`, and a schema that cannot be read with its path
- [OpenApi] A document that is not valid JSON, nor YAML, fails with `Could not parse schema "<file>" as JSON: <error>`, reported once, instead of an error per OpenAPI version, or the generic `Only OpenApi v2 / v3 / v3.1 specifications are supported`. The `JSON nor YAML` error names the file too
- [JsonSchema] [OpenApi] An exception thrown by a `PropertyGuessedEvent` listener is wrapped in the new `GenerationListenerException` (a `JaneExceptionInterface`), naming the class and the property. In OpenAPI with `whitelisted-paths`, a `\RuntimeException` thrown by a listener was taken for a guessing failure: deferred, then swallowed when the whitelist pruned the class
- Documentation: the event subscriber examples declare `getSubscribedEvents()` as `static` (it was fatal), `include-null-value` and `use-cacheable-supports-method` tell what they do, the multi schemas guide gives the right namespace and name of a document that is not mapped (`Vendor\Library\Bar\Model\BarFoo`) and the options a `mapping` entry accepts, the OpenAPI `mapping` and the base class of an `endpoint-generator` are documented, and a "Generation warnings" section lists the warnings and `GenerationWarningEvent`

### Security
- [OpenApi] **Changes generated code.** A string request body is always sent as is. Before, a string body that named an existing local file was replaced by the contents of that file, so a caller passing user-supplied text as a raw body could leak local files to the API server. To upload a file, pass it as a resource (`fopen($path, 'rb')`) or pass its contents. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** Alternative security requirements (`security: [{a: []}, {b: []}]`) now apply a single requirement instead of sending every configured credential: the first one whose schemes all have a registered authentication plugin, else none when an empty requirement (`{}`) allows anonymous access, else the registered plugins of the first requirement that has some. The schemes of one requirement (`[{a: [], b: []}]`) are still applied together. `getAuthenticationScopes()` now returns a list of requirements (`[['a'], ['b']]`) and `OperationGuess::getSecurityScopes()` is deprecated in favor of `getSecurityRequirements()`. The runtime still reads the flat list of clients generated before, as a single requirement: upgrade `jane-php/open-api-runtime` and regenerate clients to benefit
- [OpenApi] **Changes generated code.** A path parameter value that makes a `.` or `..` path segment (`..`, `.`, or `.` in the `label` style) now throws an `\InvalidArgumentException` before the request is sent. Percent encoding leaves dots as is, and the HTTP client resolves such segments, so the request went to another path than the operation's. Other values with dots (`a..b`, `...`, `.json`) are sent unchanged. Regenerate clients to benefit
- [OpenApi] **Changes generated code.** OpenAPI 3.0 and 3.1: an `apiKey` security scheme `in: cookie` percent encodes the bytes a cookie value cannot hold (`;`, `,`, spaces, quotes, `\`, control and non-ASCII bytes) before adding the key to the `Cookie` header, so the key is always sent as a single cookie. Other bytes, such as the `=`, `+` and `/` of a base64 key, are sent unchanged. Regenerate clients to benefit

## [8.1.3] - 2026-11-20
### Security
- [JsonSchema] [GHSA-g9m6-r3rx-75h3](https://github.com/janephp/janephp/security/advisories/GHSA-g9m6-r3rx-75h3) Pattern property expressions are emitted as string literals in generated normalizers
- [OpenApi] The variable name generated for an OpenAPI 2 body parameter is normalized like the other parameter names
- [JsonSchema] [OpenApi] [GHSA-v937-cj22-v527](https://github.com/janephp/janephp/security/advisories/GHSA-v937-cj22-v527) [GHSA-wvjc-3xv7-jr55](https://github.com/janephp/janephp/security/advisories/GHSA-wvjc-3xv7-jr55) Local `$ref` resolution reads the exact path that was checked against the allowed directories. A `file://` reference may only name the local machine (`file://localhost/path`), a relative path is resolved against the working directory, and a document fetched over HTTP(S) no longer lends its path as a local base directory: use `allowed-local-ref-roots`
- [JsonSchema] [OpenApi] [GHSA-wffx-g49c-3x8r](https://github.com/janephp/janephp/security/advisories/GHSA-wffx-g49c-3x8r) YAML documents are parsed as plain data: a `!php/object` tag is now a parse error

### Fixed
- [OpenApi] [GH#1162](https://github.com/janephp/janephp/issues/1162) A request body declared on an OpenAPI 3.1 webhook operation now generates its model, like the same body on a path does. Webhook entries were kept as raw maps, so the guesser skipped them; they are now denormalized to `PathItem` and `$ref` entries are resolved
- [OpenApi] [GH#1163](https://github.com/janephp/janephp/issues/1163) The entries of a discriminator `mapping` are resolved against their own schema instead of the reference of the parent. A mapping declared on an inline schema (for example a request body) now finds its children, and the pointer without its leading `#` (`components/schemas/Foo`) and the bare schema name (`Foo`) are accepted. Entries pointing at an external document are skipped
- [OpenApi] [GH#1166](https://github.com/janephp/janephp/issues/1166) An OpenAPI 3.1 parameter whose `type` is a list keeps every non-`null` type instead of only the first one: the generated parameter is documented and validated with all of them, and a union-typed path value is URL-encoded as-is
- [OpenApi] [GH#1165](https://github.com/janephp/janephp/issues/1165) Path parameters are serialized following the OpenAPI style examples: the `style` (`simple`, `label`, `matrix`) and `explode` declared on a path parameter are honored through the generated `getPathStyles()` declaration and the runtime `encodePathStyledValue()` of the endpoint, and the OpenAPI defaults (`simple`, not exploded) apply when nothing is declared. Delimiters (`,`, `.`, `;`, `=`) stay literal while values are percent encoded, so `["1", "2", "3"]` now serializes `1,2,3` in the path instead of `1%2C2%2C3`. Collection-shaped schemas (`type` list, `anyOf`/`oneOf`) and untyped schemas are also handled: such a parameter no longer fails with a `TypeError` from `rawurlencode()` or with the literal `Array` from a string cast, and objects serialize as key/value pairs. OpenAPI 2 output is unchanged.
- [OpenApi] [GH#1164](https://github.com/janephp/janephp/issues/1164) A query parameter whose schema is an array or an object only through an `anyOf`/`oneOf` branch (inline or `$ref`) or a `type` list gets the OpenAPI `form`/exploded style instead of the legacy bracket notation, so `[1, 2]` serializes `status=1&status=2` instead of `status[0]=1&status[1]=2`. OpenAPI 3.0 generation no longer fails on a query parameter declared with an `anyOf` schema only

## [8.1.2] - 2026-11-10
### Added
- [OpenApi] [GH#1156](https://github.com/janephp/janephp/issues/1156) A response whose schema is a `oneOf` or `anyOf` of object schemas with a `discriminator` now returns the model that the discriminator value names, through the `mapping` or the schema name, and the client method documents the union of the models. Before, such a response came back as decoded JSON with `@return null`. A value that names no branch still gives the decoded JSON
- [JsonSchema] [OpenApi] [GH#1147](https://github.com/janephp/janephp/issues/1147) The `validation` generation option now accepts `false` or a `ValidationOption` enum case instead of `true`: `false` (the default) generates no validation at all, `ValidationOption::NormalizeOnly` emits the generated `$this->validate()` call only in the generated `normalize()` (recommended for API clients, which validate the request bodies they send), `ValidationOption::DenormalizeOnly` only in the generated `denormalize()`, and `ValidationOption::Both` in both directions — the historical behavior of `true`. Validators and their constraints are generated with every other value than `false`. Any other configuration value than `false`, a `ValidationOption` case, `true` (converted to `ValidationOption::Both`) or `null` (converted to `false`) is rejected with an `\InvalidArgumentException`

### Changed
- [Docs] [#1137](https://github.com/janephp/janephp/pull/1137) The documentation is built with Zensical instead of MkDocs
- [JsonSchema] [OpenApi] [GH#1142](https://github.com/janephp/janephp/issues/1142) With `validation`, the generated normalizers no longer build a new Symfony validator on every `validate()` call. All the normalizers of a generated namespace (one client) share one validator, held by the new `Runtime\Normalizer\ValidatorRegistry` runtime class and built once per process. `ValidatorRegistry::set()` swaps in another validator, such as the one of the Symfony container. Constraints, `ValidationException` and violations are unchanged

### Fixed
- [OpenApi] [GH#1157](https://github.com/janephp/janephp/issues/1157) A child of a discriminated parent that narrows a property of the parent with a `const`, such as the discriminator value, keeps the type of the parent. The generated normalizer assigned the enum of the `const` to the `string` property of the parent, so reading the document threw a `TypeError`
- [JsonSchema] [GH#1146](https://github.com/janephp/janephp/issues/1146) With `enums-as-objects`, a schema with `type: string|integer` and a single-value `const` now generates the same backed enum class, property type and (de)normalization code as the equivalent `enum` keyword, per JSON Schema 2020-12 §6.1.3 (`const` is functionally equivalent to an `enum` with a single value). Before, it generated a plain `string` / `int` property. The `enum` keyword still takes precedence when both are present, and OpenAPI 2 / 3.0 schemas are unchanged (they have no `const` keyword)
- [JsonSchema] [GH#1148](https://github.com/janephp/janephp/issues/1148) The normalizer of a nullable array property no longer iterates over `null`. A list that holds `null`, such as one the API sent as `null`, goes out as `null` instead of a PHP warning and `[]`
- [OpenApi] [GH#1138](https://github.com/janephp/janephp/issues/1138) An error response with a different model per content type throws its exception for each content type. The exception accepted only the model of the last content type, so the other content types threw a `TypeError`. The constructor parameter and the getter are now typed with the union of the models, and keep their names
- [JsonSchema] [GH#1140](https://github.com/janephp/janephp/issues/1140) With `include-null-value: false`, an optional property without a native type (for example an `anyOf` of two strings, or `type: [string, integer]`) is no longer normalized as `null` when it was never set. PHP initializes such a property to `null`, so the presence check always found it. The normalizer now also skips its `null` when the schema does not allow `null`
- [OpenApi] [GH#1143](https://github.com/janephp/janephp/issues/1143) A success (2xx) or `default` response with a binary content type (for example `application/pdf`) returns the raw body as a `string` instead of falling through to `BadResponseException`, and the endpoint and client methods document the `string` return type
- [OpenApi] [GH#1149](https://github.com/janephp/janephp/issues/1149) A success (2xx) response with a content type that is not JSON or form data returns the raw body as a `string`. This covers a concrete type such as `application/pdf` or `text/csv`, a wildcard such as `application/*` (matched on the part before `/*`) and `*/*`. Such a response used to return `null`, or throw `BadResponseException` with `throw-unexpected-status-code`. The JSON content types of the same response keep their model, and the return types of the endpoint and client methods now include `string`. An endpoint that can return a string no longer has a lazy proxy target class (`getTargetClass()` returns `null`), so deferred fetch modes run eagerly for it. Builds on [#1144](https://github.com/janephp/janephp/pull/1144), which returned the raw body for binary success responses
- [JsonSchema] [GH#1145](https://github.com/janephp/janephp/issues/1145) A schema with its own `type` and an `allOf` keeps its own type. `allOf` members without a `type` only add constraints, and the schema's own type wins over a conflicting member type

### Deprecated
- [JsonSchema] [OpenApi] [GH#1147](https://github.com/janephp/janephp/issues/1147) Passing `true` to the `validation` option is deprecated, use `ValidationOption::Both` instead; passing `null` is deprecated, use `false` instead. Both keep working with a deprecation notice (`trigger_deprecation()`, `symfony/deprecation-contracts` is now a direct dependency of `jane-php/json-schema`) in this major and are removed in the next one, which accepts only `false` or a `ValidationOption` case

## [8.1.1] - 2026-10-26
### Fixed
- [OpenApi] [GH#1132](https://github.com/janephp/janephp/issues/1132) A request body with a `+json` content type that has parameters (for example `application/vnd.foo+json;version=2`) is serialized as JSON. `getBody()` returned the model object itself, which the HTTP client rejects
- [OpenAPI] A `$ref` to a string format listed in `custom-string-format-mapping`, which is used as a branch of an `anyOf`, is now denormalized into the mapped class instead of failing with a `TypeError` on the typed property.
- [JsonSchema] [GH#1134](https://github.com/janephp/janephp/issues/1134) With `validation`, the validator of an array of inline objects whose properties reference another object no longer contains the constraint of that object without a namespace (`new \ProductConstraint()`), which failed with `Class "ProductConstraint" not found`. Regressed in 8.1.0 by #1129

## [8.1.0] - 2026-10-23
### Added
- [Jane] Installable agent skills under `skills/`, for Claude Code, OpenCode, Codex, Cursor and other agents (`npx skills add janephp/janephp --skill <name>`): `jane-openapi-sdk` generates and uses a PHP client from an OpenAPI specification, `jane-json-schema-models` generates PHP models from a JSON Schema, and `jane-upgrade` upgrades a Jane 7.x project to 8.x. The skills link to the online documentation, and the new `castor qa:skills` task (run in CI) checks their frontmatter, their links and anchors into `docs/`, and their README entries
- [JsonSchema] [OpenApi] [GH#1113](https://github.com/janephp/janephp/issues/1113) With `enums-as-objects`, enum case names come from the `x-enum-varnames` vendor extension, matched by position (for example `case Foo = 1;` instead of `case Value1 = 1;`). Values without a usable name keep their name derived from the value. Specs without the extension generate the same output as before
- [JsonSchema] [GH#1114](https://github.com/janephp/janephp/issues/1114) New `enums-unknown-value` option to choose how `enums-as-objects` code reads a value outside the enum: `throw` (default, unchanged `EnumClass::from()`), `null` (`EnumClass::tryFrom()`, nullable property) or `scalar` (keeps the raw value, property typed `EnumClass|string` / `EnumClass|int`)
- [OpenApi] [GH#324](https://github.com/janephp/janephp/issues/324) New opt-in `pagination` option. For each configured GET operation, the generated client gets a `<operation>Paginated()` method that returns a `\Generator`. It requests the pages one after the other and yields their items, or the pages themselves with `'yield' => 'pages'`. Four strategies are available: `cursor`, `page`, `link-header` (RFC 8288 `Link: rel="next"`) and `next-link` (a next page URL in the body, such as OData `@odata.nextLink`). Generation fails with every problem listed when the configuration does not fit the specification. A new `Pagination` runtime helper is generated only for the `link-header` and `next-link` strategies. Specs without the option generate the same output as before
### Changed
- [Tests] The dev dependency `phpunit/phpunit` is upgraded from `^9.0` to `^11.5.50`, the newest PHPUnit release line installable while Symfony 7.0 / 7.1 stay supported (PHPUnit 12 requires `sebastian/diff ^7`, which every php-cs-fixer release accepting it (≥ 3.69.0) pairs with `symfony/process ^7.2`, unsatisfiable under the Symfony 7.0 / 7.1 requirement; the chosen floor also carries the CVE-2026-24765 fix). The doc-comment test metadata deprecated since PHPUnit 10 and removed in PHPUnit 12 is migrated to attributes: the 46 `@dataProvider` docblocks of 29 test files become `#[DataProvider]` attributes, the 19 data providers they reference become `public static`, and the three `@group prism` annotations become `#[Group('prism')]` in `JaneOpenApiResourceTest` of OpenApi 2 / 3 / 3.1. `phpunit.xml` is rewritten for the PHPUnit 11 schema (11.0 XSD, top-level `<source>` element, `.phpunit.cache` replacing `.phpunit.result.cache`); the umbrella `Jane Unit Test Suite` entry is dropped — the nine per-component suites already cover the whole tree, so both the CI's suite-less run and `vendor/bin/phpunit --testsuite <Component>` behave exactly as before.
### Fixed
- [JsonSchema] [GH#1080](https://github.com/janephp/janephp/issues/1080) A union of `null` and an untyped schema (for example `type: [object, null]` without properties) denormalizes its non-null branch in an `else` instead of an always-true `isset()`
- [JsonSchema] [GH#1080](https://github.com/janephp/janephp/issues/1080) A validator whose properties include an integer-like name (`-1`, which PHP turns into an int array key) declares the expected Mago `possibly-invalid-argument` finding on its `Collection` constraint
- [OpenApi] [GH#1080](https://github.com/janephp/janephp/issues/1080) `getBody()` emits the `isset($this->body)` branch of untyped content types after the typed (`instanceof`, `is_string`, ...) branches and only once, so no branch is unreachable; a multipart body only emits the default-filename guard when a part has one
- [OpenApi] [GH#1080](https://github.com/janephp/janephp/issues/1080) An operation producing only `text/html` no longer reads an undeclared `$accept` property in `getExtraHeaders()`
- [Tests] [GH#1080](https://github.com/janephp/janephp/issues/1080) The corpus smoke job reads the declared version of specs with a deeper indent or a single-quoted value
- [OpenApi] [GH#1112](https://github.com/janephp/janephp/issues/1112) An operation-level `security` now replaces the top-level `security`, as the OpenAPI specification requires. An operation with `security: []` gets no authentication scopes. An empty requirement (`{}`) makes security optional and adds no scopes. An operation with its own requirements gets only those. The generated `getAuthenticationScopes()` changes for such operations.
- [OpenApi] [GH#683](https://github.com/janephp/janephp/issues/683) A `oneOf` written next to `type: object` now generates a union type. Before, OpenAPI 3.0 generated a map (`iterable`) and lost the branches. This applies when the schema has no `properties` of its own and every branch is a `$ref` or a non-object inline schema (for example `int|string`, `TypeOne|TypeTwo`). With OpenAPI 3.1, a `oneOf` of inline primitive branches now generates a union instead of `mixed`. The generated models and normalizers change for such schemas. Schemas with inline object branches generate the same output as before
- [OpenApi] [GH#1119](https://github.com/janephp/janephp/issues/1119) OpenAPI 3.1 query parameters now honour their declared `style` and `explode`. Before, every object or array query parameter was sent as `form` with `explode: true`, so a `deepObject` parameter such as `filter[trail]` was sent as `climb=major` instead of `filter[trail][climb]=major`. The OpenAPI 3.1 meta-schema used by Jane declared `style`, `explode`, `allowReserved` and `allowEmptyValue` only under `dependentSchemas` / `if`-`then`, which Jane does not read, so the parsed `Parameter` (and `Header`) model dropped them. They are now also declared as regular properties. The generated `getQueryStyles()` changes for parameters that declare a `style` or `explode`.
- [OpenApi] [GH#1126](https://github.com/janephp/janephp/issues/1126) With `validation: true`, the generated validator of a class built with `allOf` now marks as `Required` every key required by one of its allOf members (a referenced parent schema, discriminated or not, or an inline member's own `required` list), not only the keys of its top-level `required`. A payload missing such a key now fails validation with the generated `ValidationException`. Before, it passed validation and then failed later with `Error: Typed property ... must not be accessed before initialization`.
- [JsonSchema] With `validation: true`, the generated validator of a class now checks its object properties against their own constraint even when the schema file sits in a directory whose path contains `properties`. Before, the file path was mistaken for a property reference and these sub-object constraints were silently left out

## [8.0.1] - 2026-10-06
### Fixed
- [OpenApi] `integer`, `number` and `boolean` path parameters no longer make the generated `getUri()` throw `rawurlencode(): Argument #1 ($string) must be of type string` at runtime: the typed `int` / `float` / `bool` endpoint property is now cast (`rawurlencode((string) $this->id)`), consistently for OpenAPI 2 / 3 / 3.1 (OpenAPI 2 path parameters now also reuse the array `implode` handling and the scalar cast previously reserved to OpenAPI 3 / 3.1). Booleans are coerced through `(string) (int)` to the `"1"` / `"0"` wire representation.

## [8.0.0] - 2026-10-01
### Added
- [Tests] Nightly, non-blocking **corpus smoke job** (`castor qa:corpus`, `.github/workflows/corpus-smoke.yml`): generates a client for each vendor-published real-world spec pinned in `corpus/specs.json` (Kubernetes, Docker, Slack, Netlify, GitHub 3.0 / 3.1, Stripe, Plaid, Box, Twilio, Discord, OpenAI) and asserts that generation does not crash and the output parses, with a report-only Mago summary — no committed output or baselines ([#1041](https://github.com/janephp/janephp/issues/1041) point 3). The fixture tests' php-parser syntax gate moved into the reusable `PhpSyntaxGate`
- [JsonSchema] [OpenApi] Console `generate` commands now print generation progress: a header per schema (`Generating for schema …` / `Output: …`), timed `➜ Guessing… done (Xs)` / `➜ Generating… done (Xs)` phase lines, a `➜ N files written` total, the grouped file counts (models, enums, normalizers, validators, runtime, auth, client, endpoints, exceptions) and `Done in Xs`. Silent at `--quiet` ([#252](https://github.com/janephp/janephp/issues/252), [ADR 0013](docs/contributing/adrs/0013-generation-events.md))
- [JsonSchema] [OpenApi] New **experimental** generation events system ([#859](https://github.com/janephp/janephp/issues/859), [ADR 0013](docs/contributing/adrs/0013-generation-events.md)), built on `symfony/event-dispatcher` (new require of `jane-php/json-schema` and `jane-php/open-api-common`). Subscribers implement `Symfony\Component\EventDispatcher\EventSubscriberInterface`; `Jane::build()` / `JaneOpenApi::build()` accept an optional second `Symfony\Contracts\EventDispatcher\EventDispatcherInterface` argument — when omitted, a listener-less dispatcher is used. Lifecycle events (`GenerationStarted/EndedEvent`, `SchemaStarted/EndedEvent`, `GuessingStarted/EndedEvent`, `GeneratingStarted/EndedEvent`, `FileGeneratedEvent`) carry readonly payloads; mutation events carry **live mutable references**: `PropertyGuessedEvent` lets listeners replace a guessed property type (`Property::setType()`) so models and normalizers stay consistent, and `PropertyGeneratedEvent` / `ClassGeneratedEvent` expose the model's PhpParser AST (`Stmt\Property` / `Stmt\Class_`) for docblock types, psalm tags, custom methods, traits or extends. Event constructors are frozen; the event set may grow. Throwing listeners abort generation through the existing `GenerationFailedException` wrapping
- [OpenApi] New `x-fetch-mode` OpenAPI extension on **GET and HEAD** operations (values `lazy` — the default, `eager`, `preload`), plus the `default-fetch-mode` generation option (mirrors `default-additional-properties` plumbing, GET/HEAD only). `lazy` returns a lazy ghost proxy deferring the send to first access; `eager` is the historical blocking behavior; `preload` registers the request immediately. Every other verb is always eager, and misuses (`x-fetch-mode` on a non-GET/HEAD operation, invalid values) fail generation with clean, complete `[ERROR]` blocks through a new `FetchModeValidator` plugged into each component's `SchemaParser::validateSchema()` ([ADR 0002](docs/contributing/adrs/0002-pre-generation-schema-validation.md), [ADR 0012](docs/contributing/adrs/0012-symfony-httpclient-migration-x-fetch-mode.md))
- [OpenApi] `lazy` / `preload` operations return a **lazy ghost proxy** of the endpoint's generated model class built on PHP native lazy objects (PHP >= 8.4; earlier versions degrade to the eager behavior at runtime). Reading any property of the proxy sends the request, parses the response through the endpoint's own status-code mapping and copies the parsed model's properties onto the proxy (`instanceof`, cloning and serialization behave like a plain model); documented 4xx/5xx exceptions are thrown on first access. Generated endpoints expose `getTargetClass(): ?string`; responses that are not a single generated model (JSON arrays and maps, scalar bodies, no-content responses, several models / content types) are not ghostable and their configured deferred mode degrades to eager (see [ADR 0014](docs/contributing/adrs/0014-fetch-mode-ghost-proxies.md)). New runtime helper `Jane\Component\OpenApiRuntime\Client\GhostFactory` (availability check, ghost creation, forced initialization)
- [OpenApi] New `Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient` decorator replacing `AddHostPlugin` + `AddPathPlugin`: request URLs are explicitly rewritten to the specification's server URL (scheme, host, port, base path). `base_uri` cannot be used for this: RFC 3986 resolution drops the base URI path for absolute-path request URLs (verified against symfony/http-client)
- [JsonSchemaRuntime] The reference resolution exception hierarchy now distinguishes failure causes. Beyond `ReferenceResolveException` (the fetch / decode base), `ReferenceFetchException`, `ReferenceDecodeException`, `ReferencePointerException` and `InvalidReferenceException` are thrown for the matching failure mode, all still extending `\RuntimeException` (and implementing `JaneExceptionInterface`). Foreign exceptions from `league/uri`, `Rs\Json\Pointer` and `symfony/yaml` are wrapped with the failing reference / pointer in the message and their original exception chained as `getPrevious()`
- [JsonSchemaRuntime] `Reference::resolve()` no longer allocates an identity closure when no deserialize callback is passed, and the `league/uri` v6-vs-v7 capability sniff is cached per-process instead of running `method_exists()` on every `Reference` construction
- [OpenApi] The shipped `CustomQueryResolver` interface types its `$value` parameter as `mixed` (narrowing nothing); `Endpoint::getBody()`, the `BaseEndpoint` abstract declaration and `getMultipartBody()` accept an optional `?Psr\Http\Message\StreamFactoryInterface` instead of an untyped `$streamFactory`; `transformResponseBody` carries a shared `@return mixed` docblock on both its declarations
### Removed
- **BC-breaking** [OpenApi] Remove the `Jane\Component\OpenApiRuntime\Client\Result` wrapper and its surface (`toObject()`, `toArray()`, `getStatusCode()`, `isInitialized()`, `await()`, `cancel()`): `lazy` / `preload` operations return a lazy ghost proxy of the model class instead (see the Added entries and [ADR 0014](docs/contributing/adrs/0014-fetch-mode-ghost-proxies.md)); state introspection uses the reflection API (`ReflectionClass::isUninitializedLazyObject()` / `initializeLazyObject()`), batching uses `executeRawEndpoint()` + `stream()` on raw responses, and custom `Endpoint` implementations must add the new `getTargetClass(): ?string`
- **BC-breaking** [JsonSchemaRuntime] Remove the global static state from `Jane\Component\JsonSchemaRuntime\Reference` (`allowExternalRefs()`, `setAllowedExternalHosts()`, `setAllowedLocalRefRoots()`, `setFollowRedirects()`, `resetConfig()` and the process-wide caches). Reference configuration now lives on a `ReferenceResolver` instance threaded through the generation pipeline; generated code keeps resolving references through a shared `ReferenceResolver::default()` ([ADR 0008](docs/contributing/adrs/0008-instance-owned-reference-resolution.md))
- **BC-breaking** [JsonSchema] Remove the deprecated `Jane\Component\JsonSchema\Exception\JaneExceptionInterface` alias; the JsonSchema and OpenAPI exceptions now implement `Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface` directly
- **BC-breaking** [OpenApi] Remove the deprecated `$fetch = 'response'` mode and the `FETCH_RESPONSE` constant from the generated client: `executeEndpoint()` always parses the response body, and `executeRawEndpoint()` remains the explicit raw-response escape hatch. The `trigger_deprecation` bridge is gone
- **BC-breaking** [OpenApi] Rename the mis-spelled anyOf/oneOf reference guessers (`AnyOfReferencefGuesser`, `OneOfReferencefGuesser`) to `AnyOfReferenceGuesser` / `OneOfReferenceGuesser`; the shared logic now lives in `OpenApiCommon\Guesser\OpenApiSchema\AbstractXOfReferenceGuesser`
- **BC-breaking** [OpenApi] Remove PSR-7, PSR-17, PSR-18 and HTTPlug from the OpenAPI runtime and generated clients: the runtime and generated code are now built on `Symfony\Contracts\HttpClient\HttpClientInterface` / `Symfony\Contracts\HttpClient\ResponseInterface` and native `string|resource|array` bodies. `jane-php/open-api-runtime` requires `symfony/http-client ^6.4 || ^7.0 || ^8.0` and no longer depends on `psr/*`, `php-http/*` or `nyholm/psr7`. The HTTPlug `PluginClient` / `AddHostPlugin` / `AddPathPlugin` stack is replaced by `HttpClientInterface` decorators (see the Added / Changed entries and [ADR 0012](docs/contributing/adrs/0012-symfony-httpclient-migration-x-fetch-mode.md))
- **BC-breaking** [OpenApi] Remove the legacy `$fetch` / `FETCH_OBJECT` mechanism: generated operation methods lost their trailing `string $fetch` parameter, `Client::FETCH_OBJECT` and the vestigial `$fetchMode` argument of `parseResponse()` are gone, and the dead `Jane\Component\OpenApiRuntime\Client\Exception\InvalidFetchModeException` is deleted. Raw responses: `executeRawEndpoint()`; per-operation fetch strategies: `x-fetch-mode` (below)
- **BC-breaking** [OpenApi] Remove `Client::create()` dependencies on the PSR-17 factories: the generated signature is now `create(?Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [][, bool $applyServerPlugins = true])` and the constructor is `__construct(HttpClientInterface $httpClient, SerializerInterface $serializer)`

### Changed
- **BC-breaking** [OpenApi] The constructor of the generated runtime `Client` (and therefore of the generated `Client` extending it) is now `final`: `Client::create()` ends in `new static($httpClient, $serializer)`, which is only safe when no subclass can change the constructor's signature. Subclasses still add or override operation methods; construction is wired through `create()` (`$additionalPlugins`, `$additionalNormalizers`) or by calling the constructor with your own `HttpClientInterface` and `SerializerInterface` ([#1066](https://github.com/janephp/janephp/issues/1066), `unsafe-instantiation`)
- **BC-breaking** [OpenApi] `throw-unexpected-status-code` is now enabled by default: a response status (or content type) the specification does not declare makes the generated endpoint throw `BadResponseException` (an `UnexpectedStatusCodeException` carrying the response) instead of returning `null` from `transformResponseBody()` — the behaviour announced in [#377](https://github.com/janephp/janephp/issues/377) and asked for again in [#815](https://github.com/janephp/janephp/issues/815). Set `'throw-unexpected-status-code' => false` to keep the old outcome; the generated method then ends in an explicit `return null;` instead of falling through. `@return` no longer lists `null` when the option is on ([#1066](https://github.com/janephp/janephp/issues/1066), `missing-return-statement`)
- **BC-breaking** [OpenApi] Generated endpoint constructors and client operation methods no longer default `$queryParameters`, `$formParameters` and `$headerParameters` to `[]` when the specification requires one of their keys: the options resolver rejected the empty array at request time anyway, which with the lazy default fetch mode only surfaced on first access of the `Result`. The signature now matches the documented `array{...}` shape and a missing array fails at the call site (`ArgumentCountError`) instead of later (`MissingOptionsException`). An optional request body declared before such an array loses its `= null` default as well, as PHP already treated it as required ([#1066](https://github.com/janephp/janephp/issues/1066), `invalid-parameter-default-value`)
- **BC-breaking** [JsonSchema] [OpenApi] Generation options are consolidated into a single frozen `Jane\Component\JsonSchema\Generator\Options` value object as the canonical source of defaults. Programmatic callers that previously had to pass a required `reference` key to `JsonSchema\Jane::build()` no longer do (it now defaults to `false`); `reference` defaults to `false` uniformly. The console keeps its historical `reference => true` default. ([ADR 0009](docs/contributing/adrs/0009-generation-options-value-object.md))
- **BC-breaking** [OpenApi3] [OpenApi31] Generated status-level exception classes now use constructor property promotion (`private readonly`) instead of a property block plus constructor assignments
- [JsonSchema] [OpenApi] Reference resolution, the validator factory and the schema parser no longer use process-global static state; each build owns its instance ([ADR 0008](docs/contributing/adrs/0008-instance-owned-reference-resolution.md))
- [OpenApi3] [OpenApi31] Consolidate 100%-identical generator code (request-body content generators, `GetTransformResponseBodyTrait`, `GetGetExtraHeadersTrait`) into `OpenApiCommon` behind version hooks ([ADR 0010](docs/contributing/adrs/0010-openapi-3-31-generator-consolidation.md))
- [JsonSchema] [OpenApi] Console commands now declare their name and description through the `#[AsCommand]` attribute (command names unchanged), the `--config-file` option value is validated before reaching the typed loaders, and `Application::VERSION` now derives from Composer's installed versions instead of a stale constant
- [JsonSchemaBundle] [OpenApiBundle] Bundle commands are fully DI-managed (autowired loaders, `#[AsCommand]`, delegation through the component command lifecycle with real exit codes) and resolve their default configuration from `%kernel.project_dir%`: the documented `config/jane/json-schema.php` / `config/jane/open-api.php` paths are now honored first, with the legacy underscored variants as fallback. Configuration under `jane_json_schema:` / `jane_open_api:` is validated: empty config is accepted, unknown keys now fail loudly instead of being silently ignored. Both bundles now require `symfony/config`, `symfony/console`, `symfony/dependency-injection` and `symfony/http-kernel`, and the PHP floor is `^8.1`
- [JsonSchema] `php-cs-fixer` run during generation no longer swallows its output and exit code: fixer output is forwarded at `-v` verbosity and a failing fixer run now triggers a warning and an exception
- **BC-breaking** [OpenApi] HTTP client decorators replace HTTPlug plugins: `$additionalPlugins` in the generated `Client::create()` now accepts **decorator factories** (`callable(HttpClientInterface): HttpClientInterface`, applied left-to-right after the server URL decorator). `Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry` is now such a decorator factory reading authentication scopes from the request `extra` option bag (`AuthenticationRegistry::SCOPES_OPTION`, the historical `X-Jane-Authentication` header is gone), and generated authentication classes implement `decorate(string $method, string $url, array &$options): void` + `getScope(): string` instead of `authentication(RequestInterface): RequestInterface` (header based authentication writes to `$options['headers']`, query based to `$options['query']`)
- **BC-breaking** [OpenApi] Multipart request bodies are built by a new internal `Jane\Component\OpenApiRuntime\Client\MultipartStreamBuilder` (raw string body) replacing the PSR-7 based `php-http/multipart-stream-builder`, keeping the GH#1036 part semantics (filename fallback to the property name, per-part `Content-Type` from `encoding`). Binary request bodies are typed `string|resource` (PSR-7 `StreamInterface` is no longer accepted); `BaseEndpoint` no longer depends on a `StreamFactoryInterface`
- **BC-breaking** [OpenApi] No-throw parity with PSR-18 is now implemented through Symfony's per-method `$throw` flags: the runtime consumes responses with `getHeaders(false)` / `getContent(false)` so status-code mapping stays in the generated code. The historical `'throw' => false` request option is not used (it no longer exists in symfony/http-client 8.x); raw responses returned by `executeRawEndpoint()` keep Symfony's default `$throw = true` semantics on explicit reads
- [OpenApi] Redirects keep Symfony's default (`max_redirects: 20`), matching the historical HTTPlug behavior
- **BC-breaking** [JsonSchema] [OpenApi] Generated models now expose **public, natively typed properties** instead of protected properties with `getXxx()` / `setXxx()` accessors. Optional / nullable properties are typed `?type`, non-nullable ones `type`; a non-nullable property with no schema default is *uninitialized* until assigned, so reading it before denormalization (e.g. on a hand-built `new Model()`) throws an `Error` — normalization treats it as absent. The `$initialized` bookkeeping array and the public `isInitialized()` method are gone: normalizers derive presence from `get_object_vars()`, preserving the distinction between a property never set and one explicitly set to `null`. The `AdditionalAndPatternProperties` runtime trait is now property-based (`definedProperties(): [php name => wire name]`) and merges additional properties with a key-preserving `+` (fixing numeric map keys such as HTTP status codes that `array_merge` previously renumbered). **Migration:** replace `$model->getFoo()` with `$model->foo`, `$model->setFoo($v)` with `$model->foo = $v`, and `$model->isInitialized('foo')` with `array_key_exists('foo', get_object_vars($model))`; extension containers keep `foreach`, `ArrayAccess`, `count()`, `toArray()`, `getArrayCopy()` and `json_encode()` unchanged
- **BC-breaking** [OpenApi] The emitted runtime `Client::executeEndpoint()` now declares a `: mixed` return type, and the emitted `Runtime\Client\Client` constructor promotes its injected services into `protected readonly` properties: userland code overriding `executeEndpoint()` without a return type now gets a PHP error instead of silently proceeding
- [JsonSchema] [OpenApi] Emitted runtime templates modernized: the `CheckArray` filter callback is an arrow function, `BaseEndpoint` drops a redundant parenthesis pair in its multipart boundary, the authentication-scope copy loop in `Client` is collapsed into a guard on the scopes array itself, and the OpenAPI 3 / 3.1 `transformResponseBody` generator emits `$contentType !== null` instead of `is_null($contentType) === false`
- [OpenApi] Documented the by-design query-string behavior in `BaseEndpoint::getQueryString()`: resolved `null` options are sent as empty values (`?foo=`) rather than being dropped, keeping the emitted query string stable whether or not an optional parameter was provided. Parameters declaring an OpenAPI serialization style are unaffected (nulls are skipped there per the OpenAPI spec)
- [JsonSchemaRuntime] `@realpath()` error suppression removed from `Reference`; local-path containment now guards with `is_dir()` / `file_exists()` before resolving, keeping warnings off and behavior identical

### Fixed
- [JsonSchema] [OpenApi] Generated denormalizers for `format: date-time` (and inline oneOf/anyOf union branches) no longer reject valid RFC 3339 values that the strict `\DateTimeInterface::RFC3339` format cannot parse: a `Z` designator instead of a numeric offset, and optional fractional seconds (`2026-08-31T15:39:33.601Z` threw `InvalidDateException`). When the input format is the default, the strict parse failure is retried with a bare `new \DateTime(...)` gated by a strict RFC 3339 shape regex, and the union condition routes matching values to the date branch so relative date strings (`tomorrow`) can never reach the fallback; values outside the shape keep the same clean `InvalidDateException`, and a custom `date-input-format` keeps the fully strict behavior. The validation generator emits a Symfony `Regex` constraint with the same RFC 3339 shape for default-format `date-time` properties instead of the strict `DateTime(format)` constraint, so validators and denormalizers accept and reject the same values (well-shaped but impossible values such as `2026-02-30T25:61:61Z` are rolled over by `new \DateTime` without exception on both sides). (ported from 7.x, [GH#1102](https://github.com/janephp/janephp/issues/1102), shipped in v7.14.4)
- [OpenApi] The runtime `BaseEndpoint` no longer percent-encodes nested query parameter keys twice. `encodeArrayValue()`, `encodeFormStyle()` and `flattenBracketPairs()` pre-encoded each sub-key before appending it to the bracketed key, which `encodeStringValue()` / `encodeIntValue()` then encoded again: a sub-key containing a reserved character was emitted as `queryParam%5Bunit%253Amm%5D=width` instead of `queryParam%5Bunit%3Amm%5D=width`, so after the server's own URL-decoding the sub-key arrived as the literal string `unit%3Amm` rather than `unit:mm`. Sub-keys are now appended raw and encoded once, by the single `rawurlencode()` of the assembled key, matching `http_build_query(..., PHP_QUERY_RFC3986)`. Regressed in 7.14.0 for `style` / `explode` / `deepObject` parameters and in 7.10.4 ([GH#907](https://github.com/janephp/janephp/pull/907), [GH#908](https://github.com/janephp/janephp/pull/908)) for bracketed arrays; keys made only of unreserved characters are unaffected (ported from 7.x, [#1077](https://github.com/janephp/janephp/pull/1077), shipped in v7.14.3)
- [JsonSchema] [OpenApi] `whitelisted-paths` no longer prunes models that are referenced only through a `oneOf` / `anyOf` union, a nested array, a map, or `additionalProperties` / `patternProperties`: the model relations that drive the pruning now follow every generated class a property type can reach, so the normalizers of a whitelisted operation stop targeting classes that were never generated (`NotNormalizableValueException: … no supporting normalizer found` on a valid response). `ConstraintReferencesTest` is retired: the Mago gate reports every dangling class reference ([#1066](https://github.com/janephp/janephp/issues/1066), `non-existent-class-like`)
- [OpenApi3] [OpenApi31] `whitelisted-paths` no longer prunes the request body model of a `multipart/form-data` operation: the relations of a whitelisted operation followed `application/json`, `*+json` and `application/x-www-form-urlencoded` bodies only, so an upload endpoint degraded to `\stdClass $requestBody` and its body could not be normalized by the generated `JaneObjectNormalizer` (`NotNormalizableValueException` on every upload unless a Symfony `ObjectNormalizer` was registered as an additional normalizer)
- [OpenApi2] [OpenApi3] [OpenApi31] Generated endpoint constructors and client methods now document their `$queryParameters` / `$headerParameters` / `$formParameters` arrays with a PHPDoc array shape that parses: OpenAPI 2 output used the phpDocumentor 2 `@param array $queryParameters { @var int $keep-storage ... }` inline-tag form, and multi-line parameter descriptions in OpenAPI 3 / 3.1 output continued outside the `//` comment. Either one makes PHPStan, Mago and IDEs drop the whole docblock (`@throws` and `@return` included). All three components now share one emitter: `@param array{ "keep-storage"?: int, //description ... } $queryParameters`, with every further description line on its own `//` line
- [OpenApi] The runtime `Client::stream()` now streams a single `ResponseInterface` argument instead of iterating over it as an object, which streamed nothing
- [OpenApi] A specification without operations no longer generates a runtime `Client` referencing an `Endpoint` interface that is never generated: the Client template declares the dependency
- [OpenApi] Generated clients are cleaner for static analysers: `Client::create()` documents `$additionalPlugins` as `list<callable(HttpClientInterface): HttpClientInterface>` and `$additionalNormalizers` as normalizer instances, and the runtime `FormEncoder` initialises the `parse_str()` output variable (the runtime-template family of the Mago baseline, #1066)
- [OpenApi31] `multipart/form-data` file parts declared the OpenAPI 3.1 way are recognized again. OpenAPI 3.1 (JSON Schema 2020-12) dropped `format: binary` and spells a binary payload `type: string` + `contentMediaType: <media type>`, but the multipart generator only detected the 3.0 spelling: such a property produced no `$partOptions` entry at all, so the part went on the wire without a `filename` in its `Content-Disposition` header — the filename-less part servers like FastAPI or Spring reject as "not a file" ([GH#1036](https://github.com/janephp/janephp/issues/1036)). A `type: string` property carrying a `contentMediaType` now gets the property-name `filename` fallback exactly like a `format: binary` one, and composes with the per-part `Content-Type` emitted from the media type's `encoding` object (that path was already independent of the binary detection and is unchanged). A `contentEncoding` is deliberately not required: JSON Schema 2020-12 defines `contentMediaType` without it as the string already being the raw content of that media type. Specifications using `format: binary` — including 3.1 documents converted from 3.0 — generate byte-identical code, and the guessed model property type is untouched
- [JsonSchema] [OpenApi] Generating with `validation` enabled no longer aborts with `TypeError: PhpParser\Node\ArrayItem::__construct(): Argument #1 ($value) must be of type PhpParser\Node\Expr, null given` when an array-valued constraint argument holds a `null` member, as `enum: [a, b, null]` does: `ValidatorGenerator` now emits that member as an explicit `null` choice, so a value the specification allows stays valid instead of the whole generation crashing. A constraint argument that is itself `null` keeps its meaning of "unset" and is still left out, so the constraint keeps its own default
- [OpenApi2] Generating from a Swagger 2.0 specification whose response schema declares neither `type` nor `enum` — or a `number` without a `format` and without bounds — no longer fatals with `Typed property Jane\Component\OpenApi2\JsonSchema\Model\Schema::$enum must not be accessed before initialization`. Deriving the scalar return type of an endpoint now reads `type`, `enum`, `format`, `default`, `minimum`, `maximum` and `multipleOf` through the same `?? null` guard as the OpenAPI 3.x counterpart: the schema model only assigns the keywords the document declares, so every other typed property stays uninitialized (surfaced by the corpus smoke job of [#1080](https://github.com/janephp/janephp/issues/1080) on the public Slack Web API 2.0 specification)
- [OpenApi31] Generating from a 3.1 specification whose `anyOf` / `oneOf` union references a schema declaring no `allOf` keyword no longer fatals with `Typed property Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema::$allOf must not be accessed before initialization`. The 3.1 union guessers inspect each resolved branch to decide whether it carries denormalizable content, and read its `allOf` through the same `?? null` guard as the neighbouring `type` / `anyOf` checks: the schema model only assigns the keywords the document declares, so every other typed property stays uninitialized (surfaced by the corpus smoke job of [#1080](https://github.com/janephp/janephp/issues/1080) on the public OpenAI 3.1 specification)
- [OpenApi3] Generated endpoint constructors and client operation methods no longer emit empty doc-comment lines for blank lines of the operation description: symfony/yaml 7.4.20 / 8.1.8 fixed folded-scalar blank-line handling (YAML 1.2 §8.1.3), which made generated phpDoc gain extra blank comment lines depending on the installed symfony/yaml version and broke the `issue-669` fixture comparison. Blank description lines are now skipped when rendering docblocks, making the generated output independent of the installed symfony/yaml version

## [7.14.4] - 2026-09-25
### Fixed
- [JsonSchema][OpenApi] [GH#1102](https://github.com/janephp/janephp/issues/1102) Generated `date-time` denormalizers no longer reject valid RFC 3339 values. Since [GH#764](https://github.com/janephp/janephp/issues/764), properties with `format: date-time` (and their inline `oneOf` / `anyOf` union branches) parsed strictly with `\DateTime::createFromFormat('Y-m-d\TH:i:sP', ...)`, which cannot parse a `Z` designator or fractional seconds — both valid RFC 3339, e.g. `2026-08-31T15:39:33.601Z` threw `InvalidDateException`. When the input format is the default `date-format` (`\DateTimeInterface::RFC3339`), the generated denormalizer now retries the strict parse with a bare `new \DateTime(...)` guarded by a strict RFC 3339 shape check, and the union condition routes matching values to the date branch, so the fallback can never be reached with relative date strings (`tomorrow`). Values outside that shape keep the same clean `InvalidDateException` as before, and a custom `date-input-format` keeps the fully strict behavior. Note that well-shaped but impossible values (`2026-02-30T25:61:61Z`) are rolled over by PHP's `new \DateTime` without exception — the generated validator uses the same RFC 3339 shape check (`Symfony\Component\Validator\Constraints\Regex`) instead of a strict `DateTime(format)` constraint for the default format, so both sides accept and reject the same values; a follow-up could restore calendar validation if strictness is required.

## [7.14.3] - 2026-09-08
### Fixed
- [OpenApi] The runtime `BaseEndpoint` no longer percent-encodes nested query parameter keys twice. `encodeArrayValue()`, `encodeFormStyle()` and `flattenBracketPairs()` pre-encoded each sub-key before appending it to the bracketed key, which `encodeStringValue()` / `encodeIntValue()` then encoded again: a sub-key containing a reserved character was emitted as `queryParam%5Bunit%253Amm%5D=width` instead of `queryParam%5Bunit%3Amm%5D=width`, so after the server's own URL-decoding the sub-key arrived as the literal string `unit%3Amm` rather than `unit:mm`. Sub-keys are now appended raw and encoded once, by the single `rawurlencode()` of the assembled key, matching `http_build_query(..., PHP_QUERY_RFC3986)`. Regressed in 7.14.0 for `style` / `explode` / `deepObject` parameters and in 7.10.4 ([GH#907](https://github.com/janephp/janephp/pull/907), [GH#908](https://github.com/janephp/janephp/pull/908)) for bracketed arrays; keys made only of unreserved characters are unaffected

## [7.14.2] - 2026-09-08
> **Note:** `7.14.1` was withdrawn and never published on Packagist: it was mistakenly tagged from `next` (8.0 content), breaking BC in `jane-php/open-api-runtime` (missing `AuthenticationRegistry::SCOPES_HEADER`). Its only change (#1069) ships in this release — see [GH-1076](https://github.com/janephp/janephp/issues/1076).
### Fixed
- [JsonSchema] [GH#559](https://github.com/janephp/janephp/issues/559) Guard nested collection loops against `null` entries: a collection (map/array) whose item type is itself a nullable collection generated a nested `foreach` without a null check, crashing with `foreach() argument must be of type array|object, null given` on valid payloads (e.g. a Docker PortMap containing `"9000/tcp": null`). Generated loops now assign `null` for such entries and continue, on both denormalization and normalization, and only when the item schema declares nullability (`x-nullable` / `nullable` / type containing `null`)

## [7.14.0] - 2026-08-31
### Added
- [JsonSchema] [OpenApi] New `default-additional-properties` option: decides how a schema that leaves `additionalProperties` unspecified is treated, across every component. `null` (default) keeps each component's own behavior — closed models for the JsonSchema component and OpenAPI 2, open models (unknown keys captured through the `AdditionalAndPatternProperties` trait) for OpenAPI 3 / 3.1; `true` treats unspecified `additionalProperties` as open everywhere; `false` treats it as closed everywhere, letting users keep closed models without editing their specification when migrating from older Jane versions where unspecified meant closed. An explicit `additionalProperties` value in the specification always wins over the option. The generated Symfony validation `Collection` constraint (`allowExtraFields`) follows the same resolution: while the option is unset it keeps its previous behavior (extra fields allowed for schemas without `additionalProperties` / `patternProperties`), and once the option is set — or the specification sets `additionalProperties: false` — it matches the generated model
- [JsonSchema] [OpenApi] New `external-ref-follow-redirects` option: when enabled, fetching a remote reference follows HTTP redirects instead of aborting on a 3xx response. Disabled by default (an allowlisted host cannot bounce the fetch to an arbitrary host); the redirect target host is not re-checked against `external-ref-allowed-hosts`, so only enable it for remote documents you fully trust. Companion to the `Reference::setFollowRedirects()` runtime switch
- [JsonSchemaRuntime] `ReferenceResolveException` (unfetchable / unparsable reference documents) and the new `MalformedJsonException` (malformed JSON response body in generated endpoints) now join the Jane error taxonomy: they implement the `JaneExceptionInterface` marker, which moved to `Jane\Component\JsonSchemaRuntime\Exception\` so runtime exceptions can be user-facing without inverting the component dependency direction. The historical `Jane\Component\JsonSchema\Exception\JaneExceptionInterface` is kept as a deprecated extending alias, and generation commands render these failures as clean `[ERROR]` blocks per [ADR 0002](docs/contributing/adrs/0002-pre-generation-schema-validation.md)
- [OpenApi3] [OpenApi31] [GH#1036](https://github.com/janephp/janephp/issues/1036) Generated `multipart/form-data` request bodies now send binary (`type: string` + `format: binary`) properties with a `filename` in their `Content-Disposition` part header, and honor a concrete `contentType` declared through the media type's `encoding` object by emitting a `Content-Type` part header (wildcard and comma-separated `contentType` values are match constraints and stay ignored). The filename defaults to the property name and only applies when none can be derived from the value: a stream or resource backed by a real file keeps its actual file name (and the extension based Content-Type guessing) exactly as before, so string and in-memory payloads — which previously produced a filename-less part that servers like FastAPI or Spring reject as "not a file" — are the ones gaining the fallback. Plain scalar form fields are sent unchanged, and endpoints without binary properties or `encoding` entries generate byte-identical code
- [OpenApi31] Support inheritance and polymorphism through the OpenAPI Discriminator Object: schemas are now parsed into a dedicated `Jane\Component\OpenApi31\JsonSchema\Model\Schema` (extending the generic JSON Schema 2020-12 model) that carries `discriminator`. A schema combining `discriminator` + `mapping` with `allOf` children generates a parent/child model hierarchy (`extends`, inherited properties) whose normalizer delegates normalization to the matching child and dispatches denormalization to the mapped child class; `oneOf` / `anyOf` unions with a discriminated property generate value-based denormalization conditions. Mapping-only by design: OAS 3.1 makes `mapping` the canonical way to bind discriminator values, so the OpenApi3 enum-values fallback is intentionally not ported
- [OpenApi] [GH#838](https://github.com/janephp/janephp/issues/838) New `x-namespace` Specification Extension: declaring it on an operation moves its Endpoint (and inline request / response models) to a sub-namespace, declaring it on a schema moves its Model, Normalizer & Validator there. Artifacts without the attribute keep the flat layout
- [OpenApi31] The internal 3.1 models now capture `x-*` specification extensions on the `Operation` object and on schemas, matching what OpenAPI 2.0 / 3.0 already preserved
- [JsonSchema] New `<Namespace>\Runtime\JsonObject` runtime class shipped with every generated library, used to represent objects & maps in normalized payloads
- [Docs] New [Architecture Decision Records](docs/contributing/adrs/index.md) documenting key generator/runtime decisions
- [OpenApi] [GH#832](https://github.com/janephp/janephp/issues/832) New `operation-namings` option to customize client method names and endpoint class names through `Jane\Component\OpenApiCommon\Naming\OperationNamingInterface` instances. Providing an empty array (the default) keeps the built-in chain (`operationId` based naming with URL based fallback). As a side effect, an operation named exactly `'0'` is now consistently treated as a valid name by the naming chain instead of being skipped
- [JsonSchema] [GH#865](https://github.com/janephp/janephp/issues/865) New `enums-as-objects` option to generate native PHP backed enums for schemas with an `enum` keyword (`string` / `integer` types)
- [OpenApi3] [GH#771](https://github.com/janephp/janephp/issues/771) Report clean generation errors for non-body parameters using an unsupported `schema.type` (or no `type`/`enum`) instead of crashing
- [JsonSchema] [GH#752](https://github.com/janephp/janephp/issues/752) Validate `format: date` / `format: date-time` string properties when the `validation` option is enabled (Symfony `Date` / `DateTime` constraints, honoring the `full-date-format`, `date-format` and `date-input-format` options)
- [OpenApi] [GH#844](https://github.com/janephp/janephp/issues/844) The generated `UnexpectedStatusCodeException` now stores the PSR-7 response it was built from (new optional third constructor argument) and exposes it through `getResponse(): ?\Psr\Http\Message\ResponseInterface`; a new generated `WithResponseInterface` marker (single `getResponse(): ?\Psr\Http\Message\ResponseInterface` method) is implemented by every response-carrying generated exception (`UnexpectedStatusCodeException`, status-level & per-operation exceptions), so consumers can check `$e instanceof WithResponseInterface` instead of `method_exists($e, 'getResponse')`. `BadResponseException` now delegates the response storage to its parent
- [JsonSchema] [OpenApi] [GH#588](https://github.com/janephp/janephp/issues/588) New `allowed-local-ref-roots` option: declare additional directory roots that local `$ref`s may resolve into, unlocking split-spec layouts where referenced documents live outside the referencing document's directory (e.g. a specification in `doc/api/openapi.yaml` referencing `../schema/institution.yaml`). Default behavior is unchanged: without the option, a local reference may still only resolve within the referencing document's directory. The rejection message now names the offending path and points to this new option

### Changed
- **BC-breaking** [OpenApi] The OpenAPI 2.0 / 3.0 / 3.1 document models (`src/Component/OpenApi{2,3,31}/JsonSchema/Model/`, e.g. `OpenApi`, `Components`, `Responses`) no longer extend `\ArrayObject`: like the models carrying `additionalProperties` / `patternProperties` ([GH#867](https://github.com/janephp/janephp/issues/867)), they now implement a per-library `<Namespace>\Runtime\AdditionalPropertiesInterface` backed by the `<Namespace>\Runtime\AdditionalAndPatternProperties` trait. Array access, iteration (`foreach`), `count()`, `getArrayCopy()` / `toArray()` and `json_encode()` keep working (empty maps now encode as `{}` instead of breaking); constructing these models with an array argument is gone — populate them through their setters (or `offsetSet()`) instead. Normalizer `normalize()` signatures are unchanged
- **BC-breaking** [JsonSchema] [GH#867](https://github.com/janephp/janephp/issues/867) Models carrying `additionalProperties` / `patternProperties` no longer extend `\ArrayObject`: they now use a per-library `<Namespace>\Runtime\AdditionalAndPatternProperties` trait paired with an `<Namespace>\Runtime\AdditionalPropertiesInterface` interface, so iteration (`foreach`), `count()`, `toArray()`, `getArrayCopy()` and `json_encode` finally expose **every** value — defined properties (through their accessors) as well as additional / pattern-matched ones — instead of silently skipping defined properties. **Migration table:**
  <table>
    <tr><th>Before</th><th>After</th></tr>
    <tr><td><code>$model instanceof \ArrayObject</code></td><td><code>$model instanceof AdditionalPropertiesInterface</code></td></tr>
    <tr><td><code>$model->getArrayCopy()</code> (extras only)</td><td><code>$model->toArray()</code> or keep <code>getArrayCopy()</code> (now complete)</td></tr>
    <tr><td><code>(array) $model</code> / <code>$model->getArrayCopy()</code> for extras</td><td><code>iterator_to_array($model->additionalPropertyEntries())</code></td></tr>
    <tr><td>Type hints against <code>\ArrayObject</code></td><td><code>iterable</code> or <code>AdditionalPropertiesInterface</code></td></tr>
  </table>
  Note the widened output: `json_encode($model)` now encodes the full object (defined + additional values) instead of extras only; empty models encode as `{}`. Pure-map models (no defined properties) are affected by the same type break although their iteration behavior is unchanged
- [OpenApi] [GH#789](https://github.com/janephp/janephp/issues/789) The host / base path plugins built from the specification (`AddHostPlugin`, `AddPathPlugin`) are now also applied around a caller-provided PSR-18 client in the generated `Client::create()`: your client may now be wrapped in a `PluginClient` carrying the specification's server URL, so server URLs containing a path (e.g. `https://server.localhost/api/v3`) work with custom clients. Generated clients whose specification declares a server URL accept a fourth `bool $applyServerPlugins = true` argument to opt out and keep using your client as-is.
- [OpenApi] [GH#752](https://github.com/janephp/janephp/issues/752) Denormalizing an invalid date / date-time value now throws a dedicated `<Namespace>\Runtime\Normalizer\InvalidDateException` with the offending value and expected format, instead of failing with a raw `TypeError` on the model setter. A latent fatal (`setTime()` called on `false`) in multi-typed date properties was fixed at the same time
- [JsonSchema] Fetching a reference document over HTTP(S) no longer follows HTTP redirects: an allowlisted host could previously answer with a 302 and have Jane fetch the target of the redirect from a non allowlisted host. Redirect responses (3xx) now abort the resolution with a `ReferenceResolveException` pointing at the offending document

### Fixed
- [JsonSchema] Building `Jane::build()` with a minimal options array no longer crashes on the missing `strict` key: it now defaults to `true`, matching the documented configuration default
- [JsonSchema] `SimpleTypeGuesser` now actually excludes the configured formats (e.g. `string` + `format: date-time`): the exclusion looked the schema type up as a value of the type => formats map, making the branch dead code (generated output is unchanged since `DateTimeGuesser` claims such schemas earlier in the chain)
- [JsonSchemaRuntime] Resolving a reference over an unreadable document (missing file, network failure) now throws the new `Jane\Component\JsonSchemaRuntime\Exception\ReferenceResolveException` (extends `\RuntimeException`) instead of crashing with a `TypeError`; content that is neither valid JSON nor valid YAML throws the same exception, and valid JSON roots evaluating falsy (`[]`, `0`, `"0"`, `null`) are no longer misrouted through the YAML parser (scalar roots previously crashed on `doResolve()`'s return type as well)
- [OpenApiCommon] Reading the OpenAPI registry options (`whitelistedPaths`, `customQueryResolver`, `throwUnexpectedStatusCode`, `generateErrorExceptions`, `openApiClass`) before the matching setter runs no longer fatals with an uninitialized typed property: they now carry defaults matching the generate command's fallbacks
- [OpenApi2] The shipped `ReferenceNormalizer` implements the current `NormalizerInterface` (`$context` parameter on `supportsNormalization()`, `getSupportedTypes()`): loading it fataled with `symfony/serializer` >= 6.1
- [OpenApi] Path parameter values are now URL-encoded (`rawurlencode`) when substituted into the request URI by the generated `getUri()`: values containing reserved characters (`/`, `?`, `#`, spaces, ...) previously produced invalid or semantically different URLs, consistently for OpenAPI 2 / 3 / 3.1
- [OpenApi] Generated endpoints returning a raw `json_decode()` of the response body no longer silently return `null` on malformed JSON: the decode now uses `JSON_THROW_ON_ERROR` and a `\JsonException` is converted into the new dedicated `Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException` (`Malformed JSON response body.`, chained to the original exception, user-facing error per ADR 0002) instead of a bare `RuntimeException` — which it still extends, so existing `catch (\RuntimeException)` blocks keep working; consistently for OpenAPI 2 / 3 / 3.1
- [OpenApi] Generated endpoints sniff response content types with `stripos()` instead of `mb_strpos()`: the mbstring extension was never required, so generated clients crashed on hosts without it (content types are ASCII, the haystack is lowercased)
- [JsonSchema] [GH#1047](https://github.com/janephp/janephp/issues/1047) Doc blocks for `anyOf` / `oneOf` unions no longer repeat identical type hints (e.g. `@var string|string|string` for a union of single-value string enum branches, the pattern FastAPI emits for `Literal` unions): the branch hints are deduplicated before joining, generating `@var string` (or `string|null`) instead. Purely a doc-block change — native type hints and generated behavior are untouched
- [OpenApi] [GH#1051](https://github.com/janephp/janephp/issues/1051) Path parameters constrained with a regex in the path template (e.g. `/cluster/{id:.+}`) no longer leak the constraint into generated PHP variable names (`string $id:.+` — a syntax error): the variable name is now sanitized (`string $id`) in endpoint constructors, client methods and docblocks, consistently for OpenAPI 2 / 3 / 3.1. URL building still replaces the raw `{id:.+}` placeholder
- [JsonSchema] [GH#1051](https://github.com/janephp/janephp/issues/1051) Schemas named `parent` or `self` no longer generate reserved PHP class names (`class Parent` is a fatal error): they are now prefixed like other reserved words (`_Parent`, `_Self`), consistently wherever class names are derived (models, endpoints, operation naming)
- [JsonSchema] [GH#1038](https://github.com/janephp/janephp/issues/1038) Properties declared as `anyOf` / `oneOf` with a date branch (e.g. `anyOf: [<date-time string>, null]`) no longer pass strings that match no branch raw into the `?\DateTime` typed setter (a `TypeError` at runtime): an empty string resolves to `null` when the union explicitly admits null (a deliberate leniency — an empty string is the common wire encoding of an absent date), and any other non-parsing string is reported with the same `InvalidDateException` the plain date property path throws since [GH#764](https://github.com/janephp/janephp/issues/764)
- [JsonSchema] [GH#1034](https://github.com/janephp/janephp/issues/1034) `toArray()`, `json_encode()`, `count()`, iteration and `offsetExists()` on generated open models no longer throw a `TypeError` when a defined property with a non-nullable getter was never initialized (e.g. denormalized from a payload missing that property): the `AdditionalAndPatternProperties` runtime trait now reads the backing property directly instead of calling the typed getter before the initialization check. Properties carrying a generated default value are still exposed unchanged
- [OpenApi] [GH#823](https://github.com/janephp/janephp/issues/823) Operations resolving to the same generated name no longer produce broken clients (duplicated client methods / endpoint classes): colliding names are disambiguated with an incrementing suffix (`getApiUser`, `getApiUser2`, ...), consistently for client methods and endpoint classes. This notably occurred when a specification contains both a singular and a plural path (e.g. `GET /api/user` and `GET /api/users`) whose response is not an array
- [OpenApi] [GH#833](https://github.com/janephp/janephp/issues/833) A 200 response declaring an empty `content` map (`content: {}`) no longer aborts generation with "Call to a member function getSchema() on null"; it is now treated as a body-less response
- [OpenApi] [GH#763](https://github.com/janephp/janephp/issues/763) Generate models referenced by the `default` response when using `whitelisted-paths` (the default response is not part of the iterated status codes, so its models were filtered out)
- [JsonSchema] [GH#585](https://github.com/janephp/janephp/issues/585) Reference normalizers of models from other mapped schemas (transitively) used by a schema's models in its generated `JaneObjectNormalizer`, so multi-namespace mappings no longer fail at runtime with "no supporting normalizer found"
- [JsonSchema] [GH#700](https://github.com/janephp/janephp/issues/700) [GH#680](https://github.com/janephp/janephp/issues/680) Empty objects and maps (`additionalProperties`, `patternProperties`, nested models) are now serialized as JSON objects (`{}`) instead of arrays (`[]`), and normalization/denormalization are symmetric. **Upgrade note:** map/object values in normalized payloads are now `JsonObject` instances instead of plain arrays or `\ArrayObject`; use `->toArray()` / `(array)` casts when post-processing raw payloads. Nullable properties explicitly set to `null` normalize to `null` (or are omitted with `skip-null-values`) instead of emitting an empty collection
- [OpenApi] [GH#826](https://github.com/janephp/janephp/issues/826) When using `whitelisted-paths`, schemas that cannot be guessed no longer abort generation if they are not needed by any whitelisted operation (they are simply not generated); guessing errors in models used by whitelisted operations still fail generation
- [OpenApi] [GH#680](https://github.com/janephp/janephp/issues/680) Empty object JSON request bodies are now sent on the wire as `{}` instead of `[]`: when an operation's JSON request body resolves to a generated model class, the endpoint serializes it through the new per-library `<Namespace>\Runtime\Client\JsonPayload` helper. Only generated endpoint code changes (mechanical regeneration); direct consumers of normalizers' `normalize()` are not affected
- [OpenApi] [GH#963](https://github.com/janephp/janephp/issues/963) Support JSON content types with parameters (e.g. `application/json;schema=...`) when generating response transformations and operation/model relations
- [OpenApi3] [GH#310](https://github.com/janephp/janephp/issues/310) Respect `nullable: true` declared inside an `allOf` member (the canonical OpenAPI 3.0 pattern for making a `$ref`'d schema nullable), generating null-safe models, normalizers and denormalizers
- [OpenApi] [GH#963](https://github.com/janephp/janephp/issues/963) Generate models for `allOf` schemas whose members omit an explicit `type: object`
- [OpenApi31] [GH#848](https://github.com/janephp/janephp/issues/848) Support nullable dates and datetimes expressed as `type: ["string", "null"]` with a `format: date` / `date-time` (OAS 3.1 style), generating the same null-safe normalization code as OpenAPI 3.0's `nullable: true`
- [OpenApi31] [GH#946](https://github.com/janephp/janephp/issues/946) Generate response models and correct `transformResponseBody` return types for inline response schemas (array responses are typed as `Model[]` again)
- [OpenApi31] [GH#1007](https://github.com/janephp/janephp/issues/1007) A schema without an `additionalProperties` keyword is now treated as open (the JSON Schema 2020-12 default), matching OpenApi3: unknown JSON keys are preserved through denormalize/normalize instead of being silently dropped. **Upgrade note:** generated 3.1 models for such schemas now use the `<Namespace>\Runtime\AdditionalAndPatternProperties` trait with the `<Namespace>\Runtime\AdditionalPropertiesInterface` interface (see [GH#867](https://github.com/janephp/janephp/issues/867)); declare `additionalProperties: false` to keep a closed schema and a plain model class
- [OpenApi31] [GH#1006](https://github.com/janephp/janephp/issues/1006) A property schema using `$ref` with sibling keys (e.g. `type: object` next to the `$ref`, allowed by JSON Schema 2020-12) now resolves to the referenced model again: typed getter/setter and recursive (de)normalization instead of an untyped `mixed` property whose value was passed through raw. Schemas declaring their own `properties` or `allOf` next to a `$ref` keep their inline handling
- [OpenApi31] Keep endpoint names plural for operations returning an array response
- [OpenApi] Support union types (e.g. `type: ["array", "null"]`) when detecting array schemas
- [OpenApi3] [GH#803](https://github.com/janephp/janephp/issues/803) Fix fatal error when a non-required query/header parameter references a schema defining a `default` (the default is now applied to the generated options resolver)
- [Jane] Wrap unexpected generation-phase errors in a clean `GenerationFailedException` instead of letting raw PHP errors reach the console
- [OpenApi] [GH#831](https://github.com/janephp/janephp/issues/831) Take PHP reserved words into account when generating endpoint class names: an operation whose `operationId` is a reserved word (e.g. `list`) now generates a valid `Endpoint\_List` class instead of the unparseable `class List`. Client method names keep the original operationId (reserved words are valid PHP method names)
- [JsonSchema] Object schemas declaring only `patternProperties` (no `properties`) are matched by the `PatternPropertiesGuesser` again: its schema check had gone dead when model getters moved from `\ArrayObject` hints to iterable hints, so such schemas silently fell back to a generic type and generated wrong property docblocks / types for affected JSON-Schema inputs (e.g. `string|mixed` instead of the pattern union like `string|object|null[]`, with no patternProperties handling in the normalizers)

## [7.13.0] - 2026-08-17
### Added
- [JsonSchema] [GH#971](https://github.com/janephp/janephp/pull/971) Allow registering additional validators via configuration
- [OpenApi] [GH#975](https://github.com/janephp/janephp/pull/975) [GH#978](https://github.com/janephp/janephp/pull/978) Make error response exception generation optional (via configuration)

### Fixed
- [Jane] [GH#952](https://github.com/janephp/janephp/pull/952) Fix PHP 8.5 deprecation warnings
- [Jane] [GH#977](https://github.com/janephp/janephp/pull/977) Add `jane-php/open-api-3-1` to composer replace list
- [JsonSchema] [GH#933](https://github.com/janephp/janephp/pull/933) Fix Denormalizers using `$data` before typechecking
- [JsonSchema] [GH#943](https://github.com/janephp/janephp/pull/943) Fix array items validation follow-up
- [JsonSchema] [GH#953](https://github.com/janephp/janephp/pull/953) Skip array items validation for non-object items schemas
- [JsonSchema] [GH#957](https://github.com/janephp/janephp/pull/957) Support nullable required properties
- [JsonSchema] [GH#964](https://github.com/janephp/janephp/pull/964) TypeValidator never supports union types due to misplaced parenthesis
- [JsonSchema] [GH#967](https://github.com/janephp/janephp/pull/967) Match property class by reference segment, not substring
- [JsonSchema] [GH#969](https://github.com/janephp/janephp/pull/969) Always generate the Constraint class so references never dangle
- [JsonSchema] [GH#973](https://github.com/janephp/janephp/pull/973) Emit `(float)` cast instead of deprecated `(double)`
- [OpenApi] [GH#934](https://github.com/janephp/janephp/pull/934) Allow number query parameters to accept int or float
- [OpenApi3] Encode boolean multipart/form-data request values as `'true'`/`'false'` strings in generated endpoints
- [OpenApi3] [GH#935](https://github.com/janephp/janephp/pull/935) Fix invalid PHP generation for path parameters with dashes
- [OpenApi31] [GH#951](https://github.com/janephp/janephp/pull/951) Support allOf-wrapped refs in oneOf/anyOf guessers
- [OpenApi31] [GH#980](https://github.com/janephp/janephp/pull/980) Scope oneOf/anyOf supportObject to allOf-wrapped refs

### Removed
- [Jane] [GH#931](https://github.com/janephp/janephp/pull/931) Remove all `ext-json` from composer.json

## [7.12.0] - 2026-07-09
### Fixed
- [OpenApi] [GHSA-xwcw-j52r-34x4](https://github.com/janephp/janephp/security/advisories/GHSA-xwcw-j52r-34x4) [GHSA-x9xr-53qx-9qcf](https://github.com/janephp/janephp/security/advisories/GHSA-x9xr-53qx-9qcf) [GHSA-q8v2-3j4h-xg2p](https://github.com/janephp/janephp/security/advisories/GHSA-q8v2-3j4h-xg2p) Sanitize `*/` in generated PHPDoc comments to prevent instantiation RCE via PHPDoc breakout
- [Jane] [GHSA-c3cj-3p6p-j822](https://github.com/janephp/janephp/security/advisories/GHSA-c3cj-3p6p-j822) Validate `$ref` resolution to prevent SSRF, LFI, and path traversal at code-generation time. External HTTP/HTTPS references are now disabled by default; enable them via `allow-external-refs` in your Jane configuration.
- [OpenApi] [GH#958](https://github.com/janephp/janephp/pull/958) Fix missing InvalidArgumentException import in generated BaseEndpoint

## [7.11.2] - 2026-04-16
### Added
- [JsonSchema] [GH#920](https://github.com/janephp/janephp/pull/920) Add validation for array items via `All` constraint using `ChainValidator` delegation

### Fixed
- [JsonSchema] [GH#941](https://github.com/janephp/janephp/pull/941) Mark properties nullable when `anyOf` includes `null`
- [OpenApi31] [GH#942](https://github.com/janephp/janephp/pull/942) Handle `oneOf` with `$ref` and `null` for correct model types and denormalization

## [7.11.1] - 2026-03-31
### Fixed
- [OpenApi31] [GH#938](https://github.com/janephp/janephp/pull/938) Wrong path/query parameters matching

## [7.11.0] - 2026-03-30
### Added
- [JsonSchema] [GH#918](https://github.com/janephp/janephp/pull/918) Add JSON Schema 2020-12 schema support
- [OpenApi31] [GH#904](https://github.com/janephp/janephp/pull/904) Add OpenAPI 3.1 component
- [OpenApi] [GH#930](https://github.com/janephp/janephp/pull/930) Add support for `float` in query string parameters
- [Jane] [GH#932](https://github.com/janephp/janephp/pull/932) Handle `.php` files for Jane configuration files

### Fixed
- [OpenApi3] [GH#917](https://github.com/janephp/janephp/pull/917) Multipart/form-data requests failing with non-scalar properties (objects, arrays) by serializing them to JSON
- [OpenApi3] [GH#921](https://github.com/janephp/janephp/pull/921) Fix lowercase class name suffix for inline properties in `allOf` schemas
- [OpenApi] [GH#868](https://github.com/janephp/janephp/pull/868) Fix PHP 8.4 deprecation in generated Exception classes
- [JsonSchema] [GH#929](https://github.com/janephp/janephp/pull/929) Remove deprecated usage of Email validator by generating `Email(mode: 'html5')`

## [7.10.4] - 2026-01-26
### Added
- [OpenApi] [GH#907](https://github.com/janephp/janephp/pull/907) Add support for object type in query parameters
- [Jane] [GH#894](https://github.com/janephp/janephp/pull/894) New documentation with MkDocs & Mike (available at: https://jane.jolicode.com/)

### Changed
- [Jane] [GH#894](https://github.com/janephp/janephp/pull/894) Improved tooling to use [castor](https://castor.jolicode.com/)

### Fixed
- [OpenApi] [GH#908](https://github.com/janephp/janephp/pull/908) Fix arrays as query params
- [OpenApi] [GH#910](https://github.com/janephp/janephp/pull/910) Fix query parameters PHPDoc

## [7.10.3] - 2025-12-24
### Fixed
- [OpenApi] [GH#895](https://github.com/janephp/janephp/pull/895) Cast parameter to string to avoid TypeError in BaseEndpoint class
- [OpenApi3] [GH#897](https://github.com/janephp/janephp/pull/897) Download OpenApi3 "issue-669" schema to avoid frequent changes

## [7.10.2] - 2025-12-15
### Changed
- [OpenApi] [GH#891](https://github.com/janephp/janephp/pull/891) Better generated Client operation method return types

### Fixed
- [OpenApi] [GH#890](https://github.com/janephp/janephp/pull/890) No double encoding for query parameters
- [OpenApi] [GH#892](https://github.com/janephp/janephp/pull/892) Ensure allowReserved works in referenced parameters

## [7.10.1] - 2025-12-08
### Fixed
- [Jane] [GH#886](https://github.com/janephp/janephp/pull/886) Fix version constraint for Symfony 8

## [7.10.0] - 2025-12-04
### Added
- [Jane] [GH#855](https://github.com/janephp/janephp/pull/855) Add PHPStan
- [Jane] [GH#856](https://github.com/janephp/janephp/pull/856) Add bundle tests
- [OpenApi3] [GH#814](https://github.com/janephp/janephp/pull/814) Handle generic `+json` content-types
- [OpenApi3] [GH#876](https://github.com/janephp/janephp/pull/876) Handle allowReserved on queryParameters
- [Jane] [GH#871](https://github.com/janephp/janephp/pull/871) Symfony 8 support

### Changed
- [Jane] [GH#856](https://github.com/janephp/janephp/pull/856) Modernize bundle configuration
- [Jane] [GH#857](https://github.com/janephp/janephp/pull/857) Modernize classes
- [Jane] [GH#827](https://github.com/janephp/janephp/pull/827) Make doctypes with less whitespace and unnecessary new lines
- [OpenApi3] [GH#864](https://github.com/janephp/janephp/pull/864) Use serializer rather than `json_encode` in generated `getBody` for requests
- [OpenApi] [GH#875](https://github.com/janephp/janephp/pull/875) Re-order path parameters to put default ones at the end

### Fixed
- [JsonSchema] [GH#841](https://github.com/janephp/janephp/pull/841) Fix "nullable" property handing in generated normalizers
- [OpenApi3] [GH#787](https://github.com/janephp/janephp/pull/787) Add null safe operator in case $schema is null
- [OpenApi] [GH#866](https://github.com/janephp/janephp/pull/866) Fix trailing */ in comment block for Client endpoints methods
- [OpenApi3] [GH#862](https://github.com/janephp/janephp/pull/862) Fix [GH#828](https://github.com/janephp/janephp/issues/828) with simpler array type check
- [OpenApi3] [GH#874](https://github.com/janephp/janephp/pull/874) Fix error for anyOf in endpoint parameters
- [JsonSchema] [GH#877](https://github.com/janephp/janephp/pull/877) Do no generate a MinLength constraint when value is zero
- [OpenApi3] [GH#878](https://github.com/janephp/janephp/pull/878) Handle any content-type starting with application/json
- [OpenApi2] [GH#879](https://github.com/janephp/janephp/pull/879) Error in BodyParameterGenerator::convertParameterType when generating

## [7.9.0] - 2025-04-17
### Added
- [Jane] [GH#836](https://github.com/janephp/janephp/pull/836) Run test suite with PHP 8.3 & PHP 8.4
- [Jane] [GH#843](https://github.com/janephp/janephp/pull/843) Add PHP 8.4 support
- [Jane] [GH#842](https://github.com/janephp/janephp/pull/842) Add Symfony 7.2 support & remove deprecations

### Changed
- [CI] [GH#852](https://github.com/janephp/janephp/pull/852)  Update PHP-CS-Fixer to v3.75.0
- [OpenAPI] [GH#835](https://github.com/janephp/janephp/pull/835) Add array support in simple style path parameters

### Fixed
- [PHP] [GH#842](https://github.com/janephp/janephp/pull/842) Fix generated files to be compatible with PHP 8.4
- [CI] [GH#850](https://github.com/janephp/janephp/pull/850) Update GH actions/cache to v4
- [OpenApi] [GH#845](https://github.com/janephp/janephp/pull/845) Content */* breaks generated Endpoint PHP class
- [JsonSchema] [GH#846](https://github.com/janephp/janephp/pull/846) Cast integer data to bool for boolean fields when integer is in data

## [7.8.1] - 2024-07-29
### Fixed
- [JsonSchema] [GH#819](https://github.com/janephp/janephp/pull/819) Fix fully qualified name generation in Normalizers
- [JsonSchema] [GH#818](https://github.com/janephp/janephp/pull/818) Add null safe method calls for nullable date and datetime properties for normalizer generation
- [JsonSchema] [GH#821](https://github.com/janephp/janephp/pull/821) JaneObjectNormalizer::getSupportedTypes is now produced multiline

## [7.8.0] - 2024-07-04
### Added
- [Jane] [GH#809](https://github.com/janephp/janephp/pull/809) Add support for PHP Parser v5

### Fixed
- [JsonSchema][OpenApiCommon] [GH#811](https://github.com/janephp/janephp/pull/811) add Symfony command configure() void return, avoid deprecations

## [7.7.0] - 2024-06-27
### Added
- [JsonSchema] [GH#725](https://github.com/janephp/janephp/pull/725) Add discriminator support to anyOf

### Fixed
- [JsonSchema] [GH#807](https://github.com/janephp/janephp/pull/807) Force classmap to be dumped multiline

## [7.6.2] - 2024-05-23
### Fixed
- [JsonSchema] [GH#799](https://github.com/janephp/janephp/pull/799) Do not implement `CacheableSupportsMethodInterface` when generating SF7 normalizers for schema and schema object properties
- [JsonSchema] [GH#798](https://github.com/janephp/janephp/pull/798) Do not implements `CacheableSupportsMethodInterface` when generating SF7 normalizers

## [7.6.1] - 2024-03-12
### Changed
- [Jane] [GH#792](https://github.com/janephp/janephp/pull/792) Improve Normalizer generation by including null values or not

### Fixed
- [Documentation] [GH#791](https://github.com/janephp/janephp/pull/791) OpenAPI binary name

## [7.6.0] - 2024-01-31
### Changed
- [Jane] Add support for Symfony 7

### Removed
- [OpenApi] Remove unused abandoned package "php-http/message-factory"

## [7.5.6] - 2024-01-24
### Changed
- [OpenApiCommon] [GH#775](https://github.com/janephp/janephp/pull/775) Added support for boolean HTTP headers
- [OpenApiCommon] [GH#777](https://github.com/janephp/janephp/pull/777) Add class property formParameters to BaseEndpoint

### Fixed
- [GH#780](https://github.com/janephp/janephp/pull/780) Fix CI

## [7.5.5] - 2023-11-20
### Changed
- [JsonSchema] [GH#698](https://github.com/janephp/janephp/pull/698) Consider nullable property for minLengthValidator

### Fixed
- [JsonSchema] [GH#758](https://github.com/janephp/janephp/pull/758) Fixed subproperty validator overwriting

## [7.5.4] - 2023-10-09
### Changed
- [Jane] [GH#748](https://github.com/janephp/janephp/pull/748) Move PHP CS Fixer to a separate composer.json file
- [JsonSchema] [GH#747](https://github.com/janephp/janephp/pull/747) Allow league/uri v7
- [OpenApiCommon] [GH#750](https://github.com/janephp/janephp/pull/750) Replace 'findUrlFactory' with 'findUriFactory'

### Removed
- Removed the AutoMapper component to let him live in [its own repository](https://github.com/jolicode/automapper)

### Fixed
- [AutoMapper] [GH#753](https://github.com/janephp/janephp/pull/753) Fix: AutoMapper should accept getters with default properties

## [7.5.3] - 2023-08-04
### Changed
- [JsonSchema] [GH#436](https://github.com/janephp/janephp/pull/436) Better PHPDoc for generated Map type properties

### Fixed
- [AutoMapper] [GH#742](https://github.com/janephp/janephp/pull/742) Always require registry during cache warmup
- [AutoMapper] [GH#741](https://github.com/janephp/janephp/pull/741) `#[MapToContext]` should accept virtual properties

## [7.5.2] - 2023-07-10
### Added
- [AutoMapper] [GH#733](https://github.com/janephp/janephp/pull/733) Configure date format with context
- [AutoMapper] [GH#731](https://github.com/janephp/janephp/pull/731) Introduce new attribute `MapToContext`

### Fixed
- [AutoMapper] [GH#734](https://github.com/janephp/janephp/pull/734) Cache warmer should generate mappers for nested classes
- [JsonSchema] [GH#739](https://github.com/janephp/janephp/pull/739) Add getSupportedTypes method to generated Normalizers

## [7.5.1] - 2023-06-13
### Fixed
- [AutoMapper] [GH#729](https://github.com/janephp/janephp/pull/729) Allow to add full objects in `allowed_attribute` context

## [7.5.0] - 2023-04-24
### Changed
- [AutoMapper] [GH#720](https://github.com/janephp/janephp/pull/720) Add mixed return type to generated mappers
- [AutoMapper] [GH#721](https://github.com/janephp/janephp/pull/721) Create mappers on Symfony cache warmup

## [7.4.4] - 2023-04-14
### Added
- [AutoMapper] [GH#710](https://github.com/janephp/janephp/pull/710) Add Enum support in AutoMapper bundle
- [AutoMapper] [GH#711](https://github.com/janephp/janephp/pull/711) Allow nesting properties with `MapperContext::isAllowedAttribute()`
- [AutoMapper] [GH#713](https://github.com/janephp/janephp/pull/713) Use serializer's "ignore" attribute
- [AutoMapper] [GH#714](https://github.com/janephp/janephp/pull/714) Allow custom context in AutomapperNormalizer
- [AutoMapper] [GH#716](https://github.com/janephp/janephp/pull/716) Add readonly properties support
- [AutoMapper] [GH#718](https://github.com/janephp/janephp/pull/718) Disallow readonly target when using object to populate

### Fixed
- [JsonSchema] [GH#717](https://github.com/janephp/janephp/pull/717) Validate all nested classes too

## [7.4.3] - 2023-03-23
### Added
- [AutoMapper] [GH#707](https://github.com/janephp/janephp/pull/707) Add Enum support

## [7.4.2] - 2023-03-09
### Fixed
- [OpenApi3] [GH#690](https://github.com/janephp/janephp/pull/690) Content-Type header typo for multipart/form-data.
- [Jane] [GH#694](https://github.com/janephp/janephp/pull/694) Improve Windows paths support.
- [Jane] [GH#695](https://github.com/janephp/janephp/pull/695) Fix circular reference OOM, fix null pointer exceptions.
- [Jane] [GH#705](https://github.com/janephp/janephp/pull/705) Fixed some Symfony deprecations

## [7.4.1] - 2023-01-16
### Changed
- [JsonSchema] [GH#688](https://github.com/janephp/janephp/pull/688) Allow php-jsonpointer/php-jsonpointer v4
- [OpenAPI] [GH#687](https://github.com/janephp/janephp/pull/687) Default message in 4XX & 5XX exception codes when no description is given.
- [OpenAPI] [GH#687](https://github.com/janephp/janephp/pull/687) Response is passed in exceptions as a property

## [7.4.0] - 2022-11-15
### Added
- [OpenAPI] [GH#665](https://github.com/janephp/janephp/pull/655) Support API Platform and different response content types; application/ld+json application/hal+json application/vnd.api+json, through optional accept headers in Client methods.
- [OpenAPI] [GH#656](https://github.com/janephp/janephp/pull/656) Support anyOf reference or null property in schema
- [JsonSchema] [GH#674](https://github.com/janephp/janephp/pull/674) Skip normalization when property isn't set and not required in a Model

### Changed
- [OpenAPI] [GH#647](https://github.com/janephp/janephp/pull/647) Support inheritance using discriminator with mapping
- [JsonSchema] [GH#640](https://github.com/janephp/janephp/pull/640) [GH#651](https://github.com/janephp/janephp/pull/651) Rework Validation
- [OpenAPI] [GH#667](https://github.com/janephp/janephp/pull/667) Update OpenApi3 schema model

### Fixed
- [OpenAPI] [GH#636](https://github.com/janephp/janephp/pull/636) Fixing issue with http_query_build and QS array variables
- [OpenAPI] [GH#660](https://github.com/janephp/janephp/pull/660) Fix non-guessed OpenApiCommon validators
- [OpenAPI] [GH#664](https://github.com/janephp/janephp/pull/664) Fix Namespace missmatch on SubModel validation
- [JsonSchema] [GH#668](https://github.com/janephp/janephp/pull/668) Validation - Guess SubModel only on classes, not on properties
- [OpenAPI] [GH#670](https://github.com/janephp/janephp/issues/670) Missing models when using whitelisted-paths
- [OpenAPI] [GH#672](https://github.com/janephp/janephp/issues/672) Unwanted models when using whitelisted-paths

## [7.3.1] - 2022-08-22
### Changed
- [JsonSchema] [GH#643](https://github.com/janephp/janephp/pull/643) Correctly handle floats that look like integer
- [JsonSchema] [GH#644](https://github.com/janephp/janephp/pull/644) Since symfony 5, constraint Length with min option allows empty string
- [JsonSchema] [GH#639](https://github.com/janephp/janephp/pull/639) Report the actual validation errors when logging validation error

### Fixed
- [JsonSchema] [GH#645](https://github.com/janephp/janephp/pull/645) Fix nullable incompatibility between JsonSchema/OpenAPI versions

## [7.3.0] - 2022-08-03
### Added
- [JsonSchema] [GH#632](https://github.com/janephp/janephp/pull/632) Validation - Check for nullable field values
- [OpenApi] [GH#634](https://github.com/janephp/janephp/pull/634) Make a new method to get an endpoint raw response

### Deprecated
- [OpenApi] [GH#634](https://github.com/janephp/janephp/pull/634) Using Client::executeEndpoint method with $fetch parameter equals to response is deprecated, use Client::executeRawEndpoint instead.

### Removed
- [OpenApi] [GH#635](https://github.com/janephp/janephp/pull/635) Remove symfony/translation-contracts dependency

### Fixed
- [JsonSchema] [GH#629](https://github.com/janephp/janephp/pull/629) Handle validation when fields has no validation guess
- [OpenApi] [GH#633](https://github.com/janephp/janephp/pull/633) Remove `null` from endpoint `@return` statement if unexpected status code is to be thrown.

## [7.2.5] - 2022-07-01
### Added
- [JsonSchema] [GH#627](https://github.com/janephp/janephp/pull/627) Added a way to skip validation in Normalizer context

## [7.2.4] - 2022-06-15
### Fixed
- [AutoMapper] [GH#624](https://github.com/janephp/janephp/pull/624) AutoMapper directory creation should be out of registry functions

## [7.2.3] - 2022-06-15
### Changed
- [AutoMapper] [GH#623](https://github.com/janephp/janephp/pull/623) We don't need registry when not hot reloading

## [7.2.2] - 2022-03-21
### Fixed
- [AutoMapper] [GH#606](https://github.com/janephp/janephp/pull/606) Lock file when writing in AutoMapper registry

## [7.2.1] - 2022-03-05
### Fixed
- [JsonSchema] [GH#602](https://github.com/janephp/janephp/pull/602) Add defensive code to avoid null object usage
- [JsonSchema] [GH#603](https://github.com/janephp/janephp/pull/603) Add Validation compatibility for OpenApi components

### Documentation
- [AutoMapper] [GH#600](https://github.com/janephp/janephp/pull/600) Fixed link to transformer examples

## [7.2.0] - 2022-02-17
### Added
- [JsonSchema] [GH#405](https://github.com/janephp/janephp/pull/405) Validation

### Fixed
- [JsonSchema] [GH#595](https://github.com/janephp/janephp/pull/595) Fix "oneOf" with nullable

## [7.1.7] - 2022-02-03
### Added
- [OpenApi3] [GH#586](https://github.com/janephp/janephp/pull/586) Ability to customize strings field normalization/denormalization based on format keyword

### Fixed
- [JsonSchema] [GH#587](https://github.com/janephp/janephp/pull/587) Prefix property starting with number with 'n'
- [OpenApi] [GH#593](https://github.com/janephp/janephp/pull/593) Add type hints to exceptions, cleanup parent constructor call
- [OpenApi3] [GH#592](https://github.com/janephp/janephp/pull/592) Fix issue in whitelisting when having referenced schema in referenced responses
- [AutoMapper] [GH#594](https://github.com/janephp/janephp/pull/594) Issue when no targetTypes in BuiltinTransformer

## [7.1.6] - 2022-01-27
### Fixed
- [AutoMapper] [GH#589](https://github.com/janephp/janephp/pull/589) Fix setting properties when using target to populate object

## [7.1.5] - 2021-12-16
### Added
- [JsonSchema] [GH#580](https://github.com/janephp/janephp/pull/580) Add typehint for generated Normalizer & Dernomalizer

## [7.1.4] - 2021-12-16
### Added
- [OpenApi] [GH#577](https://github.com/janephp/janephp/pull/577) Handle application/problem+json error responses

### Changed
- [Jane] [GH#571](https://github.com/janephp/janephp/pull/571) Symfony 6 compatibility

### Fixed
- [AutoMapper] [GH#567](https://github.com/janephp/janephp/pull/567) Fixed MapperContext::withNewContext target_to_populate value

## [7.1.3] - 2021-11-12
### Added
- Run test suite with PHP 8.1

### Changed
- [AutoMapper] [GH#564](https://github.com/janephp/janephp/pull/564) Remove deprecations

### Fixed
- [AutoMapper] [GH#567](https://github.com/janephp/janephp/pull/567) Fix the value of `target_to_populate` on `MapperContext::withNewContext` call

## [7.1.2] - 2021-10-18
### Fixed
- [AutoMapper] [GH#560](https://github.com/janephp/janephp/pull/560) Fix fail on generic object without explicit classname

## [7.1.1] - 2021-10-08
### Fixed
- [Jane] [GH#554](https://github.com/janephp/janephp/pull/554) Relax dependency constraints for 7.1 upgrade
- [AutoMapper] [GH#553](https://github.com/janephp/janephp/pull/553) Fix generated Mappers with adder calls

## [7.1.0] - 2021-06-25
### Added
- [Jane] [GH#537](https://github.com/janephp/janephp/pull/537) Added JsonSchema & OpenApi bundles
- [AutoMapper] [GH#546](https://github.com/janephp/janephp/pull/546) Add stdClass to stdClass transformation support

### Changed
- [AutoMapper] [GH#536](https://github.com/janephp/janephp/pull/536) Update benchmark scripts

### Fixed
- [OpenAPI] [GH#543](https://github.com/janephp/janephp/pull/543) Fix jane-openapi binary file

## [7.0.0] - 2021-05-19
### Added
- [AutoMapper] [GH#462](https://github.com/janephp/janephp/pull/462) Move bundle out of the component
- [AutoMapper] [GH#433](https://github.com/janephp/janephp/pull/433) Handle dictionaries with ArrayTransformer
- [AutoMapper] [GH#432](https://github.com/janephp/janephp/pull/432) Ignore API Platform resources when using AutoMapper normalizer
- [AutoMapper] [GH#495](https://github.com/janephp/janephp/pull/495) Add Symfony Uid transformers #495
- [AutoMapper] [GH#507](https://github.com/janephp/janephp/pull/507) Add `skip_null_values` feature

### Changed
- [Jane] [GH#464](https://github.com/janephp/janephp/pull/464) Update version deps for 7-dev
- [Jane] [GH#457](https://github.com/janephp/janephp/pull/457) **BC-BREAK** Move components into `component` folder and update namespaces
- [AutoMapper] [GH#458](https://github.com/janephp/janephp/pull/458) Add PrioritizedTransformerFactoryInterface and implementation
- [AutoMapper] [GH#459](https://github.com/janephp/janephp/pull/459) Add DependentTransformerInterface and implementation
- [AutoMapper] [GH#460](https://github.com/janephp/janephp/pull/460) Add AssignedByReferenceTransformerInterface and implementation

### Fixed
- [AutoMapper] [GH#461](https://github.com/janephp/janephp/pull/461) Transformer arguments typo
- [AutoMapper] [GH#487](https://github.com/janephp/janephp/pull/487)  Can not call getName when type is adders/removers

## [6.3.9] - 2021-10-08
### Added
- [JsonSchema] [GH#556](https://github.com/janephp/janephp/pull/556) Support for $defs field

### Fixed
- [JsonSchema] [GH#542](https://github.com/janephp/janephp/pull/542) Fix cs fixer >= 3 compatibility

## [6.3.8] - 2021-05-10
### Changed
- [OpenAPI] [GH#528](https://github.com/janephp/janephp/pull/528) Added message to exception UnexpectedStatusCodeException

### Fixed
- [Jane] [GH#530](https://github.com/janephp/janephp/pull/530) Fix usage of PHP-CS-Fixer
- [OpenApi] [GH#531](https://github.com/janephp/janephp/pull/531) Fix file_exists check

## [6.3.7] - 2021-03-26
### Fixed
- [JsonSchema] [GH#521](https://github.com/janephp/janephp/pull/521) Fix normalizer mapping for reserved PHP names in JaneObjectNormalizer

## [6.3.6] - 2021-03-16
### Fixed
- [OpenAPI] [GH#513](https://github.com/janephp/janephp/pull/513) Fix method name in exceptions
- [OpenAPI] [GH#514](https://github.com/janephp/janephp/pull/514) Fix high level exception that can start with number

## [6.3.5] - 2021-03-12
### Fixed
- [OpenAPI] [GH#511](https://github.com/janephp/janephp/pull/511) Fix `is_file` char limit

## [6.3.4] - 2021-03-11
### Changed
- [OpenAPI] [GH#508](https://github.com/janephp/janephp/pull/508) Improve exceptions to have higher-level exceptions

### Fixed
- [Jane] [GH#502](https://github.com/janephp/janephp/pull/502) PHP 8 support
- [OpenAPI] [GH#509](https://github.com/janephp/janephp/pull/509) Fix exception reserved variable keywords

## [6.3.3] - 2021-02-10
### Added
- [OpenAPI] [GH#500](https://github.com/janephp/janephp/pull/500) Bring ability skip query / header check

### Changed
- [AutoMapper] [GH#498](https://github.com/janephp/janephp/pull/498) Improve FileLoader: do not use registry at all when hot reload is disabled.
- [AutoMapper] [GH#498](https://github.com/janephp/janephp/pull/498) When using bundle: automatically disable hot reload when not in debug mode.

### Fixed
- [OpenAPI] [GH#497](https://github.com/janephp/janephp/pull/497) Fixing a whitelisted paths notation in OpenAPI 2 and 3 guessers

## [6.3.2] - 2020-12-23
### Changed
- [AutoMapper] [GH#465](https://github.com/janephp/janephp/pull/465) Allow dateTimeFormat customisation when initialising
- [Jane] [GH#483](https://github.com/janephp/janephp/pull/483) PHP 8 support

### Fixed
- [OpenAPI] [GH#472](https://github.com/janephp/janephp/pull/472) Check if contentType is null before passing to mb_strpos
- [OpenAPI] [GH#480](https://github.com/janephp/janephp/pull/480) Allow null for non required request body
- [OpenAPI] [GH#482](https://github.com/janephp/janephp/pull/482) Fix ExceptionGenerator
- [OpenAPI] [GH#484](https://github.com/janephp/janephp/pull/484) Handle multipart body integer as string

### Documentation
- [OpenAPI] [GH#477](https://github.com/janephp/janephp/pull/477) Fixed typo about usage with Symfony recipe

## [6.3.1] - 2020-11-24
### Fixed
- [Jane] [GH#463](https://github.com/janephp/janephp/pull/463) Update version deps

## [6.3.0] - 2020-11-22
### Added
- [AutoMapper] [GH#443](https://github.com/janephp/janephp/pull/443) Add configuration to use custom NameConverter
- [AutoMapper] [GH#446](https://github.com/janephp/janephp/pull/446) Add autoconfigure on TransformerFactoryInterface
- [AutoMapper] [GH#453](https://github.com/janephp/janephp/pull/453) Introducing autoregistering of custom Mapper configuration

### Changed
- [AutoMapper] [GH#431](https://github.com/janephp/janephp/pull/431) Add a second parameter to `forMember` with target object
- [AutoMapper] [GH#452](https://github.com/janephp/janephp/pull/452) Improve `ClassLoaderInterface` service definition

## [6.2.5] - 2020-11-18
### Fixed
- [AutoMapper] [GH#426](https://github.com/janephp/janephp/pull/426) Fix mapping for empty collection value on an array property
- [OpenAPI] [GH#444](https://github.com/janephp/janephp/pull/444) Remove unused files
- [OpenAPI] [GH#447](https://github.com/janephp/janephp/pull/447) Fix errors caused by empty responses in OpenAPI specs

### Documentation
- [OpenAPI] [GH#438](https://github.com/janephp/janephp/pull/438) Fix documentation namespaces for consistency

## [6.2.4] - 2020-10-02
### Fixed
- [Jane] [GH#423](https://github.com/janephp/janephp/pull/423) Skip required fields in Normalizer generation

## [6.2.3] - 2020-09-29
### Fixed
- [Jane] [GH#421](https://github.com/janephp/janephp/pull/421)  Fix non-array data in denormalize

### Added
- [OpenAPI] [GH#412](https://github.com/janephp/janephp/pull/412) Test generated client in CI

## [6.2.2] - 2020-09-15
### Fixed
- [Jane] [GH#416](https://github.com/janephp/janephp/pull/416) Fix version constraints for json-schema

## [6.2.1] - 2020-09-10
### Fixed
- [OpenAPI] [GH#408](https://github.com/janephp/janephp/pull/408) Fix http_build_query method calls
- [Jane] [GH#409](https://github.com/janephp/janephp/pull/409) Fix version constraints for Jane Packages

## [6.2.0] - 2020-09-09
### Added
- [OpenAPI] [GH#393](https://github.com/janephp/janephp/pull/393) Throw unexpected status code when nothing matched in Endpoint
- [Jane] [GH#390](https://github.com/janephp/janephp/pull/390) Bring Runtime with generated files
- [AutoMapper] [GH#397](https://github.com/janephp/janephp/pull/397) Update AutoMapper to be able to bind custom TransformerFactory
- [JsonSchema] [GH#404](https://github.com/janephp/janephp/pull/404) Handle required fields

### Changed
- [Jane] [GH#388](https://github.com/janephp/janephp/pull/388) [GH#389](https://github.com/janephp/janephp/pull/389) Update `doctrine/inflector` to support both v1 & v2
- [AutoMapper] [GH#403](https://github.com/janephp/janephp/pull/403)  Allow ^5.0 for phpdocumentor/reflection-docblock

### Fixed
- [AutoMapper] [GH#396](https://github.com/janephp/janephp/pull/396) Typo in DateTime transformer
- [JsonSchema] [GH#394](https://github.com/janephp/janephp/pull/394) Return object in denormalize if data is null
- [JsonSchema] [GH#392](https://github.com/janephp/janephp/pull/392) Nullable property handling

### Documentation
- [OpenAPI] [GH#395](https://github.com/janephp/janephp/pull/395) Better Authentication documentation

## [6.1.1] - 2020-09-15
### Fixed
- [Jane] [GH#414](https://github.com/janephp/janephp/pull/414) Fix dependencies for 6.1.x

## [6.1.0] - 2020-08-20
### Changed
- [OpenAPI] [GH#316](https://github.com/janephp/janephp/pull/316) Improvement & fix on whitelisted path feature
- [AutoMapper] [GH#306](https://github.com/janephp/janephp/pull/306) AutoMapper update

### Fixed
- [AutoMapper] [GH#354](https://github.com/janephp/janephp/pull/354) Do not try to create an instance of an interface
- [AutoMapper] [GH#353](https://github.com/janephp/janephp/pull/353) Allow date_time_format override from bundle
- [AutoMapper] [GH#372](https://github.com/janephp/janephp/pull/372) Use copy transformer for sibling arrays
- [Jane] [GH#371](https://github.com/janephp/janephp/pull/371) Exclude tests from classmap
- [Jane] [GH#378](https://github.com/janephp/janephp/pull/378) Remove Tests and fixtures from distributed composer installs using .gitattributes

### Refactoring
- [Jane] [GH#315](https://github.com/janephp/janephp/pull/315) Normalize components
- [OpenAPI] [GH#384](https://github.com/janephp/janephp/pull/384) Naming
- [OpenAPI] [GH#382](https://github.com/janephp/janephp/pull/382) Guessers
- [OpenAPI] [GH#381](https://github.com/janephp/janephp/pull/381) Generators
- [OpenAPI] [GH#385](https://github.com/janephp/janephp/pull/385) Builder

## [6.0.5] - 2020-08-18
## Fixed
- [JsonSchema] [GH#379](https://github.com/janephp/janephp/pull/379) Fixed array items with mixed types

## [6.0.4] - 2020-08-03
### Changed
- [OpenAPI] [GH#362](https://github.com/janephp/janephp/pull/362) Allow non-standard HTTP codes
- [Jane] [GH#364](https://github.com/janephp/janephp/pull/364) Use iterable instead of ArrayObject type hint

### Fixed
- [OpenAPI] [GH#365](https://github.com/janephp/janephp/pull/365) Client methods with invalid characters (Support for GitHub OpenAPI)

## [6.0.3] - 2020-07-29

### Added
- [OpenAPI] [GH#318](https://github.com/janephp/janephp/pull/318) Handle references in operation responses
- [OpenAPI] [GH#358](https://github.com/janephp/janephp/pull/358) Being able to introduce custom QueryResolver normalizers

### Fixed
- [Jane] [GH#342](https://github.com/janephp/janephp/pull/342) Guess type for Schema when only enum property is set
- [Jane] [GH#350](https://github.com/janephp/janephp/pull/350) Deal with null schema

## [6.0.2] - 2020-06-13

### Fixed

- [Jane] [GH#335](https://github.com/janephp/janephp/pull/335) Symfony 5.1 compatibility

## [6.0.1] - 2020-06-11

### Added

- [OpenAPI] [GH#308](https://github.com/janephp/janephp/pull/308) [Authentication] Registry to handle multiple Auth scopes
- [OpenAPI] [GH#319](https://github.com/janephp/janephp/pull/319) Add support for custom endpoint generator class

### Changed

- [OpenAPI] [GH#317](https://github.com/janephp/janephp/pull/317) Allow dictionary parameters for OpenAPI 3

### Fixed

- [OpenAPI] [GH#309](https://github.com/janephp/janephp/pull/309) [Whitelist paths] fix infinite loop on circular reference in models
- [Jane] [GH#327](https://github.com/janephp/janephp/pull/327) Fix composer dependencies

## [6.0.0] - 2020-05-06

### Added

- [Jane] [GH#263](https://github.com/janephp/janephp/pull/263) Forcing a null value on non-set property can be opt-out
- [Jane] [GH#287](https://github.com/janephp/janephp/pull/287) New dump-config command
- [OpenAPI] [GH#290](https://github.com/janephp/janephp/pull/290) Whitelist paths in OpenApi to generate only needed paths and related models

### Changed

- [Jane] [GH#258](https://github.com/janephp/janephp/pull/258) **BC-BREAK** Array instead of stdClass
- [Jane] [GH#264](https://github.com/janephp/janephp/pull/264) Update master branch to 6.x version
- [Jane] [GH#268](https://github.com/janephp/janephp/pull/268) Upgrade dependencies
- [OpenAPI] [GH#289](https://github.com/janephp/janephp/pull/289) Better use of Guesser for Authentication generation

### Removed

- [OpenAPI] [GH#266](https://github.com/janephp/janephp/pull/266) **Deprecation** Removed HTTPlug Client generation
- [OpenAPI] [GH#265](https://github.com/janephp/janephp/pull/265) **Deprecation** Removed any NormalizerFactory usage
- [OpenAPI] [GH#267](https://github.com/janephp/janephp/pull/267) **Deprecation** Remove OpenApi component (replaced by OpenApi3)

### Fixed

- [OpenAPI] [GH#293](https://github.com/janephp/janephp/pull/293) Missing getSerializedBody on OpenApiRuntime BaseEndpoint class
- [JsonSchema] [GH#292](https://github.com/janephp/janephp/pull/292) Update `null` values handling in normalizers
- [OpenAPI] [GH#298](https://github.com/janephp/janephp/pull/298) Update OpenAPI v2 `null` support (with `x-nullable` field)

### Documentation

- [Jane] [GH#270](https://github.com/janephp/janephp/pull/270) Update documentation for v6

## [5.3.3] - 2020-04-23

### Added

- [JsonSchema] [GH#263](https://github.com/janephp/janephp/pull/263) Else assign null when property has no value is wrong
- [OpenAPI] [GH#283](https://github.com/janephp/janephp/pull/283) Handle server port of OpenAPI v3 specification

### Changed

- [JsonSchema] [GH#295](https://github.com/janephp/janephp/pull/295) Update `league/uri` dependency

## [5.3.2] - 2020-03-05

### Added

- [JsonSchema] [GH#239](https://github.com/janephp/janephp/pull/239) Allow different datetime formats for parsing and serializing

### Fixed

- [OpenAPI] [GH#247](https://github.com/janephp/janephp/pull/247) Fix multiple OpenAPI version in configuration mapping
- [OpenAPI] [GH#250](https://github.com/janephp/janephp/pull/250) Fix when no operationId is given and path has a dot
- [OpenAPI] [GH#251](https://github.com/janephp/janephp/pull/251) Fixing issue where class names could contains dots
- [CI] [GH#256](https://github.com/janephp/janephp/pull/256) Fix setup-php steps
- [OpenAPI] [GH#255](https://github.com/janephp/janephp/pull/255) Fix null parameter to empty string transformation to keep zero value
- [OpenAPI] [GH#259](https://github.com/janephp/janephp/pull/259) & [GH#260](https://github.com/janephp/janephp/pull/260) Update & fix twitter fixtures

### Documentation

- [GH#254](https://github.com/janephp/janephp/pull/254) Improves JSON multi schemas doc
- [GH#244](https://github.com/janephp/janephp/pull/244) Improved documentation

## [5.3.1] - 2020-02-04

### Added

- [Jane] [GH#240](https://github.com/janephp/janephp/pull/240) Add date type
- [Jane] [GH#238](https://github.com/janephp/janephp/pull/238) Allow DateTimeInterface as typehint
- [Jane] [GH#242](https://github.com/janephp/janephp/pull/242) Add logo for Jane 🎉

### Fixed

- [Jane] Fixing gitsplit
- [OpenAPI] [GH#234](https://github.com/janephp/janephp/pull/234) Fix variable conflict in authentication generator
- [JsonSchema] [GH#235](https://github.com/janephp/janephp/pull/235) Fixed JsonSchema dependencies

## [5.3.0] - 2020-01-15

### Added

* [OpenAPI] [GH#177](https://github.com/janephp/janephp/pull/177) Authentication feature
* [Jane] [GH#210](https://github.com/janephp/janephp/pull/210) Added JaneObjectNormalizer to lazy-load Normalizer when needed
* [OpenAPI] [GH#206](https://github.com/janephp/janephp/pull/206) OpenAPI 2 component
* [AutoMapper] [GH#214](https://github.com/janephp/janephp/pull/214) Added a quick documentation about the AutoMapper
* [Jane] [GH#223](https://github.com/janephp/janephp/pull/223) Add test with lowest dependencies

### Changed

* [Jane] [GH#212](https://github.com/janephp/janephp/pull/212) Improve sorting in MultiType guesser
* [Jane] [GH#213](https://github.com/janephp/janephp/pull/213) More explicit message for denormalize exceptions
* [Jane] [GH#220](https://github.com/janephp/janephp/pull/220) Upgrade phpunit to v8.x
* [Jane] [GH#224](https://github.com/janephp/janephp/pull/224) Added typehints onto all methods & parameters and fixing obvious AST miss-match

### Deprecated

* [Jane] [GH#210](https://github.com/janephp/janephp/pull/210) NormalizerFactory is now deprecated, you should use JaneObjectNormalizer
* [OpenAPI] [GH#206](https://github.com/janephp/janephp/pull/206) Branch 4.x & all v4.x tags are now deprecated, you should use last OpenAPI 2 component
* [OpenAPI] [GH#206](https://github.com/janephp/janephp/pull/206) OpenAPI component is now deprecated, you should use OpenAPI 3 component

### Removed

* [OpenAPI] [GH#216](https://github.com/janephp/janephp/pull/216) Removed out-of-date USAGE instructions
* [Jane] [GH#222](https://github.com/janephp/janephp/pull/222) Remove coveralls integration

### Fixed

* [OpenAPI] [GH#218](https://github.com/janephp/janephp/pull/218) Fixed ServerPluginGenerator by not using instance variables
* [OpenAPI] [GH#217](https://github.com/janephp/janephp/pull/217) Missing requestBody Reference handling
* [Jane] [GH#227](https://github.com/janephp/janephp/pull/227) Fixing JSON Pointer being created too much times
* [OpenAPI] [GH#226](https://github.com/janephp/janephp/pull/226) Missing non-body parameters Reference handling
* [OpenAPI] [GH#230](https://github.com/janephp/janephp/pull/230) Better handling of nullable properties (& strict mode) in Normalizers

## [5.2.2] - 2019-12-09

### Added

* [Jane] [GH#192](https://github.com/janephp/janephp/pull/192) & [GH#195](https://github.com/janephp/janephp/pull/195) Symfony 5 compatibility
* [Jane] [GH#197](https://github.com/janephp/janephp/pull/197) Local cache for Reference contents
* [Jane] [GH#198](https://github.com/janephp/janephp/pull/198) Remove generated code before new generation
* [OpenAPI] [GH#203](https://github.com/janephp/janephp/pull/203) Readonly property support

### Changed

* [Jane] [GH#190](https://github.com/janephp/janephp/pull/190) Cleaning all components (dependencies / tests)
* [Jane] [GH#196](https://github.com/janephp/janephp/pull/196) Make cs fixer opt-in instead of opt-out

### Fixed

* [OpenAPI] [GH#173](https://github.com/janephp/janephp/pull/173) No content in requestBody
* [OpenAPI] [GH#194](https://github.com/janephp/janephp/pull/194) Fixed undefined offset error with servers paths
* [OpenAPI] [GH#201](https://github.com/janephp/janephp/pull/202) Fix nullable array types in generated Normalizer
* [JsonSchema] [GH#193](https://github.com/janephp/janephp/pull/193) Fixing non-sanitized property fields & methods

## [5.2.1] - 2019-11-25

### Changed

* [OpenAPI] [GH#174](https://github.com/janephp/janephp/pull/174) Better handling of nullable fields in Normalizer
* [OpenAPI] [GH#175](https://github.com/janephp/janephp/pull/175) Handling of nullable attribute on query parameters

### Fixed

* Fixing Gitsplit workflow
* [AutoMapper] [GH#179](https://github.com/janephp/janephp/pull/179) Fixing incompatible changes in Symfony 5.0

## [5.2.0] - 2019-11-05

### Added

* GH Actions for tests & cs-check
* [JsonSchema] [GH#167](https://github.com/janephp/janephp/pull/167) add deprecated behavior (for classes & properties)

### Changed

* [JsonSchema] [GH#132](https://github.com/janephp/janephp/pull/132) upgrade specs to draft-06
* [JsonSchema] [GH#134](https://github.com/janephp/janephp/pull/134) upgrade specs to draft-07
* [JsonSchema] [GH#136](https://github.com/janephp/janephp/pull/136) upgrade specs to 2019-09 (last version)
* [OpenAPI] [GH#137](https://github.com/janephp/janephp/pull/137) upgrade specs to 3.0.2 (last version)

### Fixed

* [OpenAPI] [GH#143](https://github.com/janephp/janephp/pull/143) Check if object for normalizers supportNormalization method
* [JsonSchema] [GH#141](https://github.com/janephp/janephp/pull/141) Better nullable checks on generated normalizers

## [5.1.1] - 2019-09-27

### Fixed

* [OpenAPI] [GH#129](https://github.com/janephp/janephp/pull/129) Missing exception interfaces

## [5.1.0] - 2019-09-26

### Added

* [OpenAPI] [GH#120](https://github.com/janephp/janephp/pull/120) Support for PSR18 client generation
* [Documentation] [GH#122](https://github.com/janephp/janephp/pull/122) OpenAPI example

### Changed

* [Documentation] [GH#124](https://github.com/janephp/janephp/pull/124) Update documentation with new PSR-18 Client

### Fixed

* [OpenAPI] [GH#118](https://github.com/janephp/janephp/pull/118) Correct discriminator classname snake_case into camelCase for denormalization
* [OpenAPI] [GH#121](https://github.com/janephp/janephp/pull/121) Fix nullable property support
* [OpenAPI] [GH#123](https://github.com/janephp/janephp/pull/123) / [GH#125](https://github.com/janephp/janephp/pull/125) Check if path exists before using it in *ClientGenerator
* [OpenAPI] [GH#126](https://github.com/janephp/janephp/pull/126) Fix reference in endpoint parameter schema

### Removed

* [OpenAPI] [GH#119](https://github.com/janephp/janephp/pull/119) Removing OpenAPI v2 support

### Deprecated

* [OpenAPI] [GH#120](https://github.com/janephp/janephp/pull/120) Jane\OpenApiRuntime\Client\Psr7HttplugClient deprecated, use Jane\OpenApiRuntime\Client\Psr18Client instead.
* [OpenAPI] [GH#120](https://github.com/janephp/janephp/pull/120) Jane\OpenApiRuntime\Client\Psr7HttplugEndpoint deprecated, use Jane\OpenApiRuntime\Client\Psr7Endpoint instead.
* [OpenAPI] [GH#120](https://github.com/janephp/janephp/pull/120) Jane\OpenApiRuntime\Client\Psr7HttplugEndpointTrait deprecated, use Jane\OpenApiRuntime\Client\Psr7EndpointTrait instead.

## [5.0.1] - 2019-09-16

### Fixed

* [JsonSchema] [GH#109](https://github.com/janephp/janephp/pull/109) Support for default value for array type
* [OpenAPI] [GH#115](https://github.com/janephp/janephp/pull/115) Fix Content-Type comparison in generated endpoints

## [5.0.0] - 2019-09-11

### Added

* **BC-BREAK** All libraries now use php-parser v4
* [OpenAPI] **BC-BREAK** Use the openapi v3 specification (v2 is no longer supported)
* [OpenAPI] **BC-BREAK** No more asynchronous code generation (sync and async api can be the same on php 7.3 by using ext-async)
* Composer upgrade  (PHP version to 7.2 and dependencies)

### Fixed

* [OpenAPI] GH#101 Remove warning when using Generate command

## [4.4.0] - 2019-06-17

### Added

* [Jane] nullable properties
* [Jane] add null type to PHPDoc for getters/setters
* [Jane] checking if helper function exists before creating it (php-parser 3.x / 4.x compatibility)

## [4.3.0] - 2019-05-31

* [OpenAPI] Discriminator support
* [Jane] php-parser 4.x compatibility

## [4.2.0] - 2019-08-03

* [Jane] Add support for default value in model (only scalar)
* [OpenAPI] Add support for httplug 2.0

## [4.1.0] - 2019-01-24

* [Jane] Added `use-cacheable-supports-method` option to add CacheableSupportsMethodInterface to your Normalizers.

## [4.0.4] - 2018-10-19

* [OpenAPI] Fix items object generation for json schema and openapi #29
* [OpenAPI] Fix bad parameter generation #41 #18
* [Jane] Fix properties having the same name #25
* [Jane] Fix bad normalizer on reserved keywords #16

## [4.0.1] - 2018-02-22

### Fixed

* [JsonSchema Runtime] Fix composer dependency to allow symfony 4
* [OpenAPI] Be less restrictive to detect schema serializable

## [4.0.0] - 2018-02-12

### Added

* **BC-BREAK** New namespace and repository name due to using a new monolith repository
* **BC-BREAK** JanePHP now require and generate code for PHP 7.1
* **BC-BREAK** Config file is now mandatory, console client does not provide anymore options
* **BC-BREAK** There is no more Resource file, all calls are now done in an unique Client class
* [OpenAPI] **BC-BREAK** Arguments for each endpoint may be different, they are now split between query, form and headers.
* [OpenAPI] **BC-BREAK** Response with 400 to 599 status code will know throw custom generated exception instead of
  returning an object
* [OpenAPI] **BC-BREAK** Base path is no more present in the url as you can use a HTTPlug plugin for that
* [OpenAPI] New documentation available at [https://jane.readthedocs.io/en/latest/](https://jane.readthedocs.io/en/latest/)
* [OpenAPI] Add Optional Asynchronous Client Generation (through async option)
* [OpenAPI] Add support for file in form parameters which will create a multipart stream
* [OpenAPI] Better method naming when dealing with special characters thanks to @pyrech
* [OpenAPI] New class `Client` generated which will contains all endpoints of the API
* [OpenAPI] New factory method for the client which provide better DX to start using a Generated Client
* [OpenAPI] Add support for global parameters
* [OpenAPI] Support Symfony 4
* [OpenAPI] Each endpoint have its own class, this helps extending a generated Client.
* [OpenAPI] Add support for binary format
* [Jane] Add a not strict mode, which generate more permissive normalizers (allowing null / not
  defined properties in several places)
* [Jane] Add property description in doc block comment
* [Jane] Add support for additionalProperties / patternProperties with existing properties

### Fixed

* [OpenAPI] When a response does have a Schema which is not an object, it will not return the json_decoded value of the data
  instead of null
* [OpenAPI] Remove base path from method name
* [OpenAPI] Fix references having a space in the name
* [OpenAPI] Fix `Content-Type` and `Accept` headers
* [Jane] Fix all-of not merging properties with the same name

## Older versions

See :

* https://github.com/janephp/jane/releases
* https://github.com/janephp/openapi/releases

[Unreleased]: https://github.com/janephp/janephp/compare/v8.2.1...HEAD
[8.2.1]: https://github.com/janephp/janephp/compare/v8.2.0...v8.2.1
[8.2.0]: https://github.com/janephp/janephp/compare/v8.1.3...v8.2.0
[8.1.3]: https://github.com/janephp/janephp/compare/v8.1.2...v8.1.3
[8.1.2]: https://github.com/janephp/janephp/compare/v8.1.1...v8.1.2
[8.1.1]: https://github.com/janephp/janephp/compare/v8.1.0...v8.1.1
[8.1.0]: https://github.com/janephp/janephp/compare/v8.0.1...v8.1.0
[8.0.1]: https://github.com/janephp/janephp/compare/v8.0.0...v8.0.1
[8.0.0]: https://github.com/janephp/janephp/compare/v7.14.0...v8.0.0
[7.14.4]: https://github.com/janephp/janephp/compare/v7.14.3...v7.14.4
[7.14.3]: https://github.com/janephp/janephp/compare/v7.14.2...v7.14.3
[7.14.2]: https://github.com/janephp/janephp/compare/v7.14.0...v7.14.2
[7.14.1]: https://github.com/janephp/janephp/compare/v7.14.0...v7.14.1
[7.14.0]: https://github.com/janephp/janephp/compare/v7.13.0...v7.14.0
[7.13.0]: https://github.com/janephp/janephp/compare/v7.12.0...v7.13.0
[7.12.0]: https://github.com/janephp/janephp/compare/v7.11.2...v7.12.0
[7.11.2]: https://github.com/janephp/janephp/compare/v7.11.1...v7.11.2
[7.11.1]: https://github.com/janephp/janephp/compare/v7.11.0...v7.11.1
[7.11.0]: https://github.com/janephp/janephp/compare/v7.10.4...v7.11.0
[7.10.4]: https://github.com/janephp/janephp/compare/v7.10.3...v7.10.4
[7.10.3]: https://github.com/janephp/janephp/compare/v7.10.2...v7.10.3
[7.10.2]: https://github.com/janephp/janephp/compare/v7.10.1...v7.10.2
[7.10.1]: https://github.com/janephp/janephp/compare/v7.10.0...v7.10.1
[7.10.0]: https://github.com/janephp/janephp/compare/v7.9.0...v7.10.0
[7.9.0]: https://github.com/janephp/janephp/compare/v7.8.1...v7.9.0
[7.8.1]: https://github.com/janephp/janephp/compare/v7.8.0...v7.8.1
[7.8.0]: https://github.com/janephp/janephp/compare/v7.7.0...v7.8.0
[7.7.0]: https://github.com/janephp/janephp/compare/v7.6.2...v7.7.0
[7.6.2]: https://github.com/janephp/janephp/compare/v7.6.1...v7.6.2
[7.6.1]: https://github.com/janephp/janephp/compare/v7.6.0...v7.6.1
[7.6.0]: https://github.com/janephp/janephp/compare/v7.5.6...v7.6.0
[7.5.6]: https://github.com/janephp/janephp/compare/v7.5.5...v7.5.6
[7.5.5]: https://github.com/janephp/janephp/compare/v7.5.4...v7.5.5
[7.5.4]: https://github.com/janephp/janephp/compare/v7.5.3...v7.5.4
[7.5.3]: https://github.com/janephp/janephp/compare/v7.5.2...v7.5.3
[7.5.2]: https://github.com/janephp/janephp/compare/v7.5.1...v7.5.2
[7.5.1]: https://github.com/janephp/janephp/compare/v7.5.0...v7.5.1
[7.5.0]: https://github.com/janephp/janephp/compare/v7.4.4...v7.5.0
[7.4.4]: https://github.com/janephp/janephp/compare/v7.4.3...v7.4.4
[7.4.3]: https://github.com/janephp/janephp/compare/v7.4.2...v7.4.3
[7.4.2]: https://github.com/janephp/janephp/compare/v7.4.1...v7.4.2
[7.4.1]: https://github.com/janephp/janephp/compare/v7.4.0...v7.4.1
[7.4.0]: https://github.com/janephp/janephp/compare/v7.3.1...v7.4.0
[7.3.1]: https://github.com/janephp/janephp/compare/v7.3.0...v7.3.1
[7.3.0]: https://github.com/janephp/janephp/compare/v7.2.5...v7.3.0
[7.2.5]: https://github.com/janephp/janephp/compare/v7.2.4...v7.2.5
[7.2.4]: https://github.com/janephp/janephp/compare/v7.2.3...v7.2.4
[7.2.3]: https://github.com/janephp/janephp/compare/v7.2.2...v7.2.3
[7.2.2]: https://github.com/janephp/janephp/compare/v7.2.1...v7.2.2
[7.2.1]: https://github.com/janephp/janephp/compare/v7.2.0...v7.2.1
[7.2.0]: https://github.com/janephp/janephp/compare/v7.1.7...v7.2.0
[7.1.7]: https://github.com/janephp/janephp/compare/v7.1.6...v7.1.7
[7.1.6]: https://github.com/janephp/janephp/compare/v7.1.5...v7.1.6
[7.1.5]: https://github.com/janephp/janephp/compare/v7.1.4...v7.1.5
[7.1.4]: https://github.com/janephp/janephp/compare/v7.1.3...v7.1.4
[7.1.3]: https://github.com/janephp/janephp/compare/v7.1.2...v7.1.3
[7.1.2]: https://github.com/janephp/janephp/compare/v7.1.1...v7.1.2
[7.1.1]: https://github.com/janephp/janephp/compare/v7.1.0...v7.1.1
[7.1.0]: https://github.com/janephp/janephp/compare/v7.0.0...v7.1.0
[7.0.0]: https://github.com/janephp/janephp/compare/v6.3.8...v7.0.0
[6.3.9]: https://github.com/janephp/janephp/compare/v6.3.8...v6.3.9
[6.3.8]: https://github.com/janephp/janephp/compare/v6.3.7...v6.3.8
[6.3.7]: https://github.com/janephp/janephp/compare/v6.3.6...v6.3.7
[6.3.6]: https://github.com/janephp/janephp/compare/v6.3.5...v6.3.6
[6.3.5]: https://github.com/janephp/janephp/compare/v6.3.4...v6.3.5
[6.3.4]: https://github.com/janephp/janephp/compare/v6.3.3...v6.3.4
[6.3.3]: https://github.com/janephp/janephp/compare/v6.3.2...v6.3.3
[6.3.2]: https://github.com/janephp/janephp/compare/v6.3.1...v6.3.2
[6.3.1]: https://github.com/janephp/janephp/compare/v6.3.0...v6.3.1
[6.3.0]: https://github.com/janephp/janephp/compare/v6.2.5...v6.3.0
[6.2.5]: https://github.com/janephp/janephp/compare/v6.2.4...v6.2.5
[6.2.4]: https://github.com/janephp/janephp/compare/v6.2.3...v6.2.4
[6.2.3]: https://github.com/janephp/janephp/compare/v6.2.2...v6.2.3
[6.2.2]: https://github.com/janephp/janephp/compare/v6.2.1...v6.2.2
[6.2.1]: https://github.com/janephp/janephp/compare/v6.2.0...v6.2.1
[6.2.0]: https://github.com/janephp/janephp/compare/v6.1.1...v6.2.0
[6.1.1]: https://github.com/janephp/janephp/compare/v6.1.0...v6.1.1
[6.1.0]: https://github.com/janephp/janephp/compare/v6.0.5...v6.1.0
[6.0.5]: https://github.com/janephp/janephp/compare/v6.0.4...v6.0.5
[6.0.4]: https://github.com/janephp/janephp/compare/v6.0.3...v6.0.4
[6.0.3]: https://github.com/janephp/janephp/compare/v6.0.2...v6.0.3
[6.0.2]: https://github.com/janephp/janephp/compare/v6.0.1...v6.0.2
[6.0.1]: https://github.com/janephp/janephp/compare/v6.0.0...v6.0.1
[6.0.0]: https://github.com/janephp/janephp/compare/v5.3.3...v6.0.0
[5.3.2]: https://github.com/janephp/janephp/compare/v5.3.2...v5.3.3
[5.3.2]: https://github.com/janephp/janephp/compare/v5.3.1...v5.3.2
[5.3.1]: https://github.com/janephp/janephp/compare/v5.3.0...v5.3.1
[5.3.0]: https://github.com/janephp/janephp/compare/v5.2.2...v5.3.0
[5.2.2]: https://github.com/janephp/janephp/compare/v5.2.1...v5.2.2
[5.2.1]: https://github.com/janephp/janephp/compare/v5.2.0...v5.2.1
[5.2.0]: https://github.com/janephp/janephp/compare/v5.1.1...v5.2.0
[5.1.1]: https://github.com/janephp/janephp/compare/v5.1.0...v5.1.1
[5.1.0]: https://github.com/janephp/janephp/compare/v5.0.1...v5.1.0
[5.0.1]: https://github.com/janephp/janephp/compare/v5.0.0...v5.0.1
[5.0.0]: https://github.com/janephp/janephp/compare/v4.4.0...v5.0.0
[4.4.0]: https://github.com/janephp/janephp/compare/v4.3.0...v4.4.0
[4.3.0]: https://github.com/janephp/janephp/compare/v4.2.0...v4.3.0
[4.2.0]: https://github.com/janephp/janephp/compare/v4.1.0...v4.2.0
[4.1.0]: https://github.com/janephp/janephp/compare/v4.0.4...v4.1.0
[4.0.4]: https://github.com/janephp/janephp/compare/v4.0.2...v4.0.4
[4.0.2]: https://github.com/janephp/janephp/compare/v4.0.1...v4.0.2
[4.0.1]: https://github.com/janephp/janephp/compare/v4.0.0...v4.0.1
[4.0.0]: https://github.com/janephp/janephp/releases/tag/v4.0.0
