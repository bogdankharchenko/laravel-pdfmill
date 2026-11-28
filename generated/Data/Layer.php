<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 5c9a8e817517).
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
