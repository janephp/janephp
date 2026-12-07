# How to manage nullable properties

Most of the time, the schema you get from vendor have issues about nullability of their properties.

Here Jane has an option called `strict` mode, by default we will follow strictly your schema types. But you can
switch to non-strict mode (by having the option set to false in your Jane configuration file: `"strict" => false`).
By doing this, any property of your schema will be considered nullable.

You can also try to fix your schema, here are some tips depending on which schema you are using

## JSON Schema

Jane supports JSON Schema draft 2019-09 and 2020-12, both of which support `null` type. You just have to add it to your
type field as follows:

```yaml
type:
  - 'null'   # Note the quotes around 'null'
  - string
```

## OpenAPI v2 / Swagger

OpenAPI v2 does not support `null` type. Instead, most libraries does support `x-nullable` field in order to fake
`null` support. You can use it as follows:

```yaml
type: string
x-nullable: true
```

Jane reads `x-nullable: true` like the `nullable: true` of OpenAPI v3.0: the property is nullable, and with
[validation](validation.md) it accepts `null`. Any other typed schema refuses `null`.

If you are using OpenAPI v2, consider migrating to OpenAPI v3 to get proper nullability support.

## OpenAPI v3.0.x

OpenAPI v3 still does not support `null` type but added a `nullable` field in order to say that property is
nullable or not. By default this field is set to `false`. You can use it as follows:

```yaml
type: string
nullable: true
```

## OpenAPI v3.1.x

OpenAPI 3.1 is compatible with JSON Schema semantics for this topic. In practice, use JSON Schema `null` type in your
`type` list exactly as shown above. You can still find `nullable` in older specifications, but for new schemas prefer
JSON Schema `null` type.

A nullable enum (`type: [string, 'null']` with an `enum`) gets its enum class with `enums-as-objects`, typed `?Status`.
A `null` value in the `enum` list is not one of its cases.

## How null is denormalized

- A nullable model receiving `null` (a response body, an array item or a property) gives `null`, not an empty model.
  A model that does not accept `null` still gives an empty model for `null`, and [validation](validation.md) reports
  it.
- A scalar where a model whose `type` is `object` is expected throws a Symfony
  `NotNormalizableValueException`.
- A nullable item of an array or a map (a nullable list, date or enum) stays `null`.
- With `strict: false`, a required date may be `null`: it is sent back as `null`.
- With `skip-required-fields`, a required nullable property set to `null` is sent as `null`. A required property never
  set is left out.

## Empty objects

A schema that says the value is an object keeps an empty object `{}` as `{}` when the model is sent back. This
covers a model, a map (`additionalProperties`), and a bare `type: object`: in JSON Schema and OpenAPI 3.1, as in
OpenAPI 3.0, a bare `type: object` is a free-form object, typed `iterable` and held in a `JsonObject`. Set
`default-additional-properties` to `false` to keep it untyped.

A value whose schema does not say it is an object (`{}`, or the values of a free-form object) comes back as an
array once decoded: an empty one is sent back as `[]`, as JSON decoding cannot tell `{}` from `[]`.

## Related

- [OpenAPI getting started](../openapi/getting_started.md)
- [JSON Schema getting started](../json_schema/getting_started.md)
- [Compatibility guide](compatibility.md)
