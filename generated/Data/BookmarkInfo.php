<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

/**
 * A bookmark in the outline panel.
 */
class BookmarkInfo extends Data
{
    /**
     * @param  int|null  $page  1-based page it opens, or null when it opens none in this document.
     * @param  list<BookmarkInfo>  $children
     */
    public function __construct(
        public readonly string $title,
        public readonly ?int $page,
        #[DataCollectionOf(BookmarkInfo::class)]
        public readonly array $children,
    ) {
    }
}
