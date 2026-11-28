<?php

/**
 * Generated from openapi.json (pdfmill 0.5.0, sha256 c9f7fab313cb).
 * Do not edit: change the API's spec, copy it here and run `composer generate`.
 */

declare(strict_types=1);

namespace BogdanKharchenko\PdfMill\Enums;

enum SetFieldScriptEvent: string
{
    case Keystroke = 'keystroke';
    case Format = 'format';
    case Validate = 'validate';
    case Calculate = 'calculate';
    case MouseUp = 'mouseUp';
    case MouseDown = 'mouseDown';
    case MouseEnter = 'mouseEnter';
    case MouseExit = 'mouseExit';
    case Focus = 'focus';
    case Blur = 'blur';
}
