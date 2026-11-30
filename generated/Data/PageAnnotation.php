<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

/**
 * A comment, highlight, stamp or other markup. Links and form fields are listed elsewhere.
 */
class PageAnnotation extends Data
{
    /**
     * @param  string  $type  The annotation's kind, e.g. "Text" (a comment), "Highlight", "FreeText", "Stamp".
     * @param  float  $y  Bottom edge, in the page's own coordinates (bottom-left origin).
     * @param  string|null  $contents  Its text, if any.
     */
    public function __construct(
        public readonly string $type,
        public readonly float $x,
        public readonly float $y,
        public readonly float $width,
        public readonly float $height,
        public readonly ?string $contents,
    ) {
    }
}
