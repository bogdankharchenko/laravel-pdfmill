<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Operations;

use BogdanKharchenko\PdfMill\Contracts\Operation;
use BogdanKharchenko\PdfMill\Data\PageLabelRange;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;

/**
 * Sets the page numbers viewers show, e.g. "i, ii, iii" for a cover section, then "1, 2, 3". Replaces any labels the document has.
 */
class SetPageLabels extends Data implements Operation
{
    /** Names this step in the operations list: always "setPageLabels". */
    #[Computed]
    public readonly string $op;

    /**
     * @param  list<PageLabelRange>  $ranges  In page order. Pages before the first range are numbered 1, 2, …
     */
    public function __construct(
        public readonly array $ranges,
    ) {
        $this->op = 'setPageLabels';
    }
}
