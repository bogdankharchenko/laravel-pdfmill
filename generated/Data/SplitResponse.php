<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

class SplitResponse extends Data
{
    /**
     * @param  list<SplitPart>  $parts
     */
    public function __construct(
        #[DataCollectionOf(SplitPart::class)]
        public readonly array $parts,
    ) {
    }
}
