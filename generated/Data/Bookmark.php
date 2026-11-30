<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * A bookmark in the viewer's outline panel: a title that opens a page.
 */
class Bookmark extends Data
{
    /**
     * @param  int  $page  1-based page it opens; negatives count from the end.
     * @param  bool|Optional  $open  Show its children when the document opens. Default: collapsed.
     * @param  list<Bookmark>|Optional  $children  Bookmarks nested under this one.
     */
    public function __construct(
        public readonly string $title,
        public readonly int $page,
        public readonly bool|Optional $open = new Optional(),
        public readonly array|Optional $children = new Optional(),
    ) {
    }
}
