<?php

/**
 * Generated from openapi.json (pdfmill 0.6.0, sha256 af3657e48d7e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Enums;

/**
 * "jpeg": every file a JPEG; a picture not stored as a plain JPEG is converted, which needs the IMAGES binding. "original": a stored JPEG as it is, anything else as a PNG.
 */
enum ImagesFormat: string
{
    case Jpeg = 'jpeg';
    case Original = 'original';
}
