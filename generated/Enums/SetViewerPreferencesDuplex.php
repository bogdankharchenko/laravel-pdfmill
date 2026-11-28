<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 c9f7fab313cb).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Enums;

enum SetViewerPreferencesDuplex: string
{
    case Simplex = 'Simplex';
    case DuplexFlipShortEdge = 'DuplexFlipShortEdge';
    case DuplexFlipLongEdge = 'DuplexFlipLongEdge';
}
