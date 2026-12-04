<?php

namespace Jane\Component\OpenApi3\Tests\Expected\InheritanceUsingDiscriminatorWithMapping\Runtime\Client;

use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
interface Endpoint
{
    /**
     * Get body for an endpoint.
     *
     * Return value consist of an array where the first item will be a list of headers to add on the request (like the Content Type)
     * And the second value consist of the body object.
     *
     * A string body is sent as is: file or binary content must be given as a resource (fopen(...))
     * or as the content string, never as a file path. A null or empty body sends no body.
     */
    public function getBody(SerializerInterface $serializer): array;
    /**
     * Get the query string of an endpoint without the starting ? (like foo=foo&bar=bar).
     */
    public function getQueryString(): string;
    /**
     * Get the URI of an endpoint (like /foo-uri).
     */
    public function getUri(): string;
    /**
     * Get the HTTP method of an endpoint (like GET, POST, ...).
     */
    public function getMethod(): string;
    /**
     * Get the fetch mode of the endpoint: a FetchMode value ('lazy' by default
     * on GET/HEAD operations, 'eager' on every other verb).
     */
    public function getFetchMode(): string;
    /**
     * The generated model class faked by the lazy ghost proxy for the endpoint's
     * success response, or null when the response is not a single generated
     * model (JSON arrays and maps, scalar bodies, multi-content-type
     * responses...): deferred fetch modes degrade to the eager behavior then.
     */
    public function getTargetClass(): ?string;
    /**
     * Get the headers of an endpoint.
     */
    public function getHeaders(array $baseHeaders = []): array;
    /**
     * Get the security requirements of an endpoint: one list of scheme names per
     * alternative (`[['a'], ['b']]` is "a or b", `[['a', 'b']]` is "a and b",
     * `[[]]` allows anonymous access, `[]` means no security).
     *
     * @return list<list<string>>
     */
    public function getAuthenticationScopes(): array;
    /**
     * Parse and transform an HTTP response into a different object.
     *
     * Implementations may vary depending on the status code of the response.
     */
    public function parseResponse(ResponseInterface $response, SerializerInterface $serializer);
}