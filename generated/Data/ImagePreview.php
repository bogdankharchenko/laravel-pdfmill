<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

class ImagePreview extends Data
{
    /**
     * @param  'image/jpeg'  $mimeType
     */
    public function __construct(
        public readonly string $mimeType,
        public readonly int $width,
        public readonly int $height,
        public readonly string $base64,
    ) {
    }
}
