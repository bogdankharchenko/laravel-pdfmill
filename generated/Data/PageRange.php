<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 5c9a8e817517).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

/**
 * 1-based, inclusive.
 */
class PageRange extends Data
{
    public function __construct(
        public readonly int $start,
        public readonly int $end,
    ) {
    }
}
