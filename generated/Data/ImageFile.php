<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 5c9a8e817517).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use BogdanKharchenko\PdfMill\Enums\ExtractedImageMimeType;
use Spatie\LaravelData\Data;

/**
 * A picture asked for in ids, or (with error) why it could not be returned.
 *
 * Comes in several shapes; fields not in every shape are null when absent.
 */
class ImageFile extends Data
{
    /**
     * @param  int|null  $page  First page it is drawn on.
     * @param  int|null  $size  Bytes.
     * @param  bool|null  $converted  Whether it was re-encoded, rather than taken out as stored.
     * @param  string|null  $key  R2 key of the saved file.
     * @param  string|null  $url  Signed download link; works without the API key until expiresAt.
     * @param  string|null  $expiresAt  When the link stops working (ISO 8601).
     * @param  string|null  $base64  The file's bytes, base64-encoded.
     * @param  string|null  $error  Why this picture could not be returned.
     */
    public function __construct(
        public readonly int $id,
        public readonly ?int $page = null,
        public readonly ?ExtractedImageMimeType $mimeType = null,
        public readonly ?int $width = null,
        public readonly ?int $height = null,
        public readonly ?int $size = null,
        public readonly ?bool $converted = null,
        public readonly ?string $key = null,
        public readonly ?string $url = null,
        public readonly ?string $expiresAt = null,
        public readonly ?string $base64 = null,
        public readonly ?string $error = null,
    ) {
    }
}
