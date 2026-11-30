<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Operations;

use BogdanKharchenko\PdfMill\Contracts\Operation;
use BogdanKharchenko\PdfMill\Data\Bookmark;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/**
 * Adds bookmarks (the outline panel viewers show), after the document's own or in place of them.
 */
class AddBookmarks extends Data implements Operation
{
    /** Names this step in the operations list: always "addBookmarks". */
    #[Computed]
    public readonly string $op;

    /**
     * @param  list<Bookmark>  $bookmarks
     * @param  bool|Optional  $replace  Remove the document's own bookmarks first. Default: false.
     */
    public function __construct(
        public readonly array $bookmarks,
        public readonly bool|Optional $replace = new Optional(),
    ) {
        $this->op = 'addBookmarks';
    }
}
