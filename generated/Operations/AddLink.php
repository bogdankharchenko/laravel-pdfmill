<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Operations;

use BogdanKharchenko\PdfMill\Contracts\Operation;
use BogdanKharchenko\PdfMill\Enums\Origin;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * Makes an area of a page clickable: it opens a web address, or goes to another page.
 */
class AddLink extends Data implements Operation
{
    /** Names this step in the operations list: always "addLink". */
    #[Computed]
    public readonly string $op;

    /**
     * @param  int  $page  1-based page the link is on; negatives count from the end.
     * @param  float  $y  Bottom edge (bottom-left origin) or top edge (top-left origin).
     * @param  Origin|Optional  $origin  How to read x/y. "bottom-left": PDF coordinates in points, y measured up from the bottom edge. "top-left": y measured down from the top edge, like screen coordinates. Default: "bottom-left".
     * @param  string|Optional  $url  An http, https or mailto address.
     * @param  int|Optional  $toPage  1-based page to go to; negatives count from the end.
     */
    public function __construct(
        public readonly int $page,
        public readonly float $x,
        public readonly float $y,
        public readonly float $width,
        public readonly float $height,
        public readonly Origin|Optional $origin = new Optional(),
        public readonly string|Optional $url = new Optional(),
        public readonly int|Optional $toPage = new Optional(),
    ) {
        $this->op = 'addLink';
    }
}
