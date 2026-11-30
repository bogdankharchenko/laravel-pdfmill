<?php

/**
 * Generated from openapi.json (pdfmill 0.7.0, sha256 ff388453233e).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Enums;

/**
 * "decimal" 1, 2; "lowerRoman" i, ii; "upperRoman" I, II; "lowerLetters" a, b; "upperLetters" A, B; "none": the prefix alone.
 */
enum PageLabelRangeStyle: string
{
    case Decimal = 'decimal';
    case UpperRoman = 'upperRoman';
    case LowerRoman = 'lowerRoman';
    case UpperLetters = 'upperLetters';
    case LowerLetters = 'lowerLetters';
    case None = 'none';
}
