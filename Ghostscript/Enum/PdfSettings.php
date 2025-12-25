<?php

namespace App\Services\Ghostscript\Enum;

use MyCLabs\Enum\Enum;

class PdfSettings extends Enum
{
    /**
     * Output intended to be useful across a wide variety of uses, possibly at the expense of a larger output file
     */
    const __DEFAULT = 'default';

    /**
     * Low-resolution output similar to the Acrobat Distiller "Screen Optimized" setting
     */
    const SCREEN = 'screen';

    /**
     * Medium-resolution output similar to the Acrobat Distiller "eBook" setting
     */
    const EBOOK = 'ebook';

    /**
     * Output similar to the Acrobat Distiller "Print Optimized" setting
     */
    const PRINTER = 'printer';

    /**
     * Output similar to Acrobat Distiller "Prepress Optimized" setting
     */
    const PREPRESS = 'prepress';
}
