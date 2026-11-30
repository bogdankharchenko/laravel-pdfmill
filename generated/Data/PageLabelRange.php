<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use BogdanKharchenko\PdfMill\Enums\PageLabelRangeStyle;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * Page labels from one page on, up to the next range.
 */
class PageLabelRange extends Data
{
    /**
     * @param  int  $from  1-based page this range starts at.
     * @param  PageLabelRangeStyle|Optional  $style  "decimal" 1, 2; "lowerRoman" i, ii; "upperRoman" I, II; "lowerLetters" a, b; "upperLetters" A, B; "none": the prefix alone. Default: "decimal".
     * @param  string|Optional  $prefix  Put before each number, e.g. "A-" gives A-1, A-2.
     * @param  int|Optional  $start  The first page's number. Default: 1.
     */
    public function __construct(
        public readonly int $from,
        public readonly PageLabelRangeStyle|Optional $style = new Optional(),
        public readonly string|Optional $prefix = new Optional(),
        public readonly int|Optional $start = new Optional(),
    ) {
    }
}
