<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 5c9a8e817517).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

class ImagesResponse extends Data
{
    /**
     * @param  list<int>  $pagesRead  The pages looked at, 1-based.
     * @param  list<PdfImageInfo>  $images
     * @param  bool  $previewsAvailable  Whether this deployment can make previews and convert to JPEG (the IMAGES binding).
     * @param  list<ImageFile>|null  $files  With ids: each picture asked for, in the order asked, or why it could not be returned.
     */
    public function __construct(
        public readonly int $pageCount,
        public readonly array $pagesRead,
        #[DataCollectionOf(PdfImageInfo::class)]
        public readonly array $images,
        public readonly ImagesSkipped $skipped,
        public readonly bool $previewsAvailable,
        #[DataCollectionOf(ImageFile::class)]
        public readonly ?array $files = null,
    ) {
    }
}
