<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Data;

class PdfImageInfo extends Data
{
    /**
     * @param  int  $id  The picture's PDF object number: the same for the same file every time. Pass it in ids to get the picture.
     * @param  int  $page  First page it is drawn on.
     * @param  list<int>  $pages  Every page read that draws it.
     * @param  int  $width  Pixels.
     * @param  int  $height  Pixels.
     * @param  string  $colorSpace  e.g. "DeviceRGB", "DeviceCMYK", "ICCBased", "Indexed".
     * @param  string|null  $filter  How it is stored, e.g. "DCTDecode" (JPEG) or "FlateDecode".
     * @param  bool  $alpha  Whether it has a transparency mask. Files leave the mask out.
     * @param  bool  $available  Whether ids can return it in the requested format.
     * @param  string|null  $reason  When available is false, why: e.g. "JPEG 2000 (JPXDecode), which this API can't decode" or "4000 × 2500 pixels, more than the 2000000 this API decodes".
     */
    public function __construct(
        public readonly int $id,
        public readonly int $page,
        public readonly array $pages,
        public readonly int $width,
        public readonly int $height,
        public readonly string $colorSpace,
        public readonly ?int $components,
        public readonly int $bitsPerComponent,
        public readonly ?string $filter,
        public readonly bool $alpha,
        public readonly bool $available,
        public readonly ?string $reason = null,
        public readonly ?ImagePreview $preview = null,
    ) {
    }
}
