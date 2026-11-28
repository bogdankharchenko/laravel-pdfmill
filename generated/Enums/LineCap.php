<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 5c9a8e817517).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Enums;

/**
 * Shape of line ends.
 */
enum LineCap: string
{
    case Butt = 'butt';
    case Round = 'round';
    case Projecting = 'projecting';
}
