<?php

/**
 * Generated from openapi.json (pdfmill 0.6.0, sha256 af3657e48d7e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

class ImagesSkipped extends Data
{
    /**
     * @param  int  $small  Left out by minSide.
     * @param  int  $overLimit  Left out by limit, or past the 1000 pictures read from one file.
     */
    public function __construct(
        public readonly int $small,
        public readonly int $overLimit,
    ) {
    }
}
