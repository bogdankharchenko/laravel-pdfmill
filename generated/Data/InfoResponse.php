<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;

class InfoResponse extends Data
{
    /**
     * @param  string|null  $pdfA  PDF/A part and level, e.g. "3B", or null.
     * @param  list<DocumentPage>  $pages
     * @param  list<BookmarkInfo>  $bookmarks  The outline panel's bookmarks, nested.
     * @param  bool  $bookmarksTruncated  Whether the document has more bookmarks than are listed (10,000).
     * @param  int  $annotationsOmitted  Links and annotations past the 20,000 listed per request.
     * @param  list<Layer>  $layers
     * @param  ViewerPreferences  $viewerPreferences  pageMode and pageLayout are always present; the rest only when the PDF sets viewer preferences.
     * @param  list<AttachmentInfo>  $attachments
     * @param  bool  $hasJavaScript  Whether the PDF has document-level JavaScript; see /pdf/scripts.
     */
    public function __construct(
        public readonly int $pageCount,
        public readonly bool $encrypted,
        public readonly ?string $pdfA,
        public readonly DocumentMetadata $metadata,
        #[DataCollectionOf(DocumentPage::class)]
        public readonly array $pages,
        #[DataCollectionOf(BookmarkInfo::class)]
        public readonly array $bookmarks,
        public readonly bool $bookmarksTruncated,
        public readonly int $annotationsOmitted,
        public readonly FormInfo $form,
        #[DataCollectionOf(Layer::class)]
        public readonly array $layers,
        public readonly ViewerPreferences $viewerPreferences,
        #[DataCollectionOf(AttachmentInfo::class)]
        public readonly array $attachments,
        public readonly bool $hasJavaScript,
    ) {
    }
}
