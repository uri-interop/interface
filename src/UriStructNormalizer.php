<?php
declare(strict_types=1);

namespace UriInterop\Interface;

/**
 * [_UriStructNormalizer_][] affords creating a [_UriStruct_][] instance
 * with [normalized component values][].
 */
interface UriStructNormalizer
{
    /**
     * Returns a new [_UriStruct_][] instance with normalized component
     * values.
     *
     * - Directives:
     *
     *     - Implementations MUST apply [syntax-based normalization][] and MAY
     *       apply one or more additional normalizations (e.g.
     *       [scheme-based normalization][] or
     *       [protocol-based normalization][]).
     *
     *     - Implementations MUST return a new instance of [_UriStruct_][].
     *
     * - Notes:
     *
     *     - **Removing dot-segments from a relative-path reference can change
     *       what it resolves to.** [RFC 3986][] section 6.2.2.3 says the `.`
     *       and `..` segments are meant for relative references, and are
     *       removed when a reference is resolved against a base. Normalizing
     *       `../g` to `g` makes it resolve against `http://a/b/c/d` as
     *       `http://a/b/c/g` instead of `http://a/b/g`. An implementation can
     *       leave the dot-segments in a relative-path reference for
     *       resolution to remove.
     *
     *     - **Removing dot-segments can leave a path that starts with `//` and
     *       no authority.** Normalizing `foo:/a/..//b` gives a `$path` of `//b`
     *       with no `$host`, which recomposes as `foo://b`, the same string
     *       that normalizing `foo://b` gives. Comparing the components tells
     *       the two apart; comparing the strings does not. An implementation
     *       can throw a [_UriThrowable_][] for such a result.
     */
    public function normalizeUri(UriStruct $uri) : UriStruct;
}
