<?php
declare(strict_types=1);

namespace UriInterop\Interface;

/**
 * [_UriStructResolver_][] affords creating a new [_UriStruct_][] instance
 * by resolving a relative URI reference against a base URI.
 */
interface UriStructResolver
{
    /**
     * Returns a new [_UriStruct_][] instance representing `$relative`
     * resolved against `$base`.
     *
     * - Directives:
     *
     *     - Implementations MUST apply the algorithm described in
     *       [RFC 3986 Relative Resolution][].
     *
     *     - Implementations MUST return a new instance of [_UriStruct_][].
     *
     *     - Implementations MAY [normalize component values][] in the
     *       returned instance (e.g. by applying [syntax-based normalization][],
     *       [scheme-based normalization][], [protocol-based normalization][],
     *       etc.).
     *
     * - Notes:
     *
     *     - **The algorithm expects a base with a scheme.** [RFC 3986][]
     *       section 5.2.1 requires the scheme component in a base URI, so the
     *       algorithm does not say what to do with a `$base` whose `$scheme`
     *       is `null`. An implementation can throw a [_UriThrowable_][] for
     *       such a `$base`.
     *
     *     - **Removing dot-segments can leave a path that starts with `//` and
     *       no authority.** Resolving `.//b` against `foo:/a` gives a `$path`
     *       of `//b` with no `$host`, which recomposes as `foo://b` and parses
     *       back as a `$host` of `b`. An implementation can throw a
     *       [_UriThrowable_][] for such a result.
     */
    public function resolveUri(UriStruct $base, UriStruct $relative) : UriStruct;
}
