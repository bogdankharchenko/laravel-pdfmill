<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 c9f7fab313cb).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

class TextResponse extends Data
{
    /**
     * @param  list<PageText>  $pages
     */
    public function __construct(
        #[DataCollectionOf(PageText::class)]
        public readonly array $pages,
    ) {
    }
}
