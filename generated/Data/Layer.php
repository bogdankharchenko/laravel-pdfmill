<?php

/**
 * Generated from openapi.json (pdfmill 0.6.0, sha256 af3657e48d7e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

/**
 * A layer (optional content group) and whether it is shown.
 */
class Layer extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly bool $visible,
    ) {
    }
}
