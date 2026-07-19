<?php
/**
 * Transforms an ascii result to a colored HTML representation. Each
 * color value is represented by a single char, but HTML-styled to
 * display the correct color.
 *
 * (c) 2016 Alex Schenkel
 */
namespace Img2Ascii;

class ColorResult extends Result {
    /**
     * The char rendered per pixel block. Emitted into the HTML verbatim so that
     * entities such as &#x2588; work, which means it is a trust boundary: never
     * assign untrusted input to it. Escape it yourself if it is user supplied.
     */
    public $blockChar = '#';

    protected function transformValue($value) {
        $r = floor($value[0]);
        $g = floor($value[1]);
        $b = floor($value[2]);
        return "<span style='color:rgb({$r},{$g},{$b})'>{$this->blockChar}</span>";
    }
}
