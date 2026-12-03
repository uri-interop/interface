<?php
declare(strict_types=1);

namespace UriInterop\Interface;

use Stringable;

/**
 * [_UriStringParser_][] affords creating a new [_UriStruct_][] instance
 * from a URI string.
 *
 * - Directives:
 *
 *     - Implementations SHOULD use the [RFC 3986 parsing algorithm][].
 *
 * - Notes:
 *
 *     - **The parser returns a new [_UriStruct_][] instance instead of an
 *       array of component values.** This reduces the number of steps
 *       involved in creating a new instance.
 *
 *     - **The native [`parse_url()`][] PHP function is not strictly
 *       [RFC 3986][] compliant.** Using [`parse_url()`][] may be fine for
 *       many cases, but implementations should consider using the
 *       [RFC 3986][]-compliant approach instead.
 *
 *     - **The [RFC 3986 parsing algorithm][] leaves the authority whole.** It
 *       gives the scheme, authority, path, query, and fragment; splitting
 *       the authority into userinfo, host, and port follows the [RFC 3986][]
 *       section 3.2 grammar. An authority with more than one `@` falls
 *       outside that grammar, which allows no `@` in the userinfo or the
 *       host. [`parse_url()`][] and most of the researched projects split
 *       such an authority at the last `@`, so `user@other@example.com` gives
 *       the host `example.com`. Splitting the userinfo at its first `:` keeps
 *       any later `:` in the password, so `user:pa:ss` gives the password
 *       `pa:ss`. The port follows the last `:` outside an IP literal such as
 *       `[::1]`, and the host can be empty, so the authority `:8080` gives an
 *       empty host and the port `8080`.
 */
interface UriStringParser
{
    /**
     * Returns a new [_UriStruct_][] instance parsed from the given URI
     * string.
     */
    public function parseUri(string|Stringable $uriString) : UriStruct;
}
