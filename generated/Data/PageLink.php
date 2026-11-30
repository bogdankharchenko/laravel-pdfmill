<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

/**
 * A clickable area: it has either url or page.
 */
class PageLink extends Data
{
    /**
     * @param  float  $y  Bottom edge, in the page's own coordinates (bottom-left origin).
     * @param  string|null  $url  Where a web link goes.
     * @param  int|null  $page  Where a link inside the document goes: a 1-based page, or null when that page isn't in the document.
     */
    public function __construct(
        public readonly float $x,
        public readonly float $y,
        public readonly float $width,
        public readonly float $height,
        public readonly ?string $url = null,
        public readonly ?int $page = null,
    ) {
    }
}
