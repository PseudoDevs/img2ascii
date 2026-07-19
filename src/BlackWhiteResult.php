<?php
/**
 * The black / white or "ascii art" output processor.
 * Transforms the input color values into ascii art characters.
 *
 * (c) 2016 Alex Schenkel
 */
namespace Img2Ascii;

class BlackWhiteResult extends Result {
    public $symbols = "@%#*+=-:. ";

    protected function gray2ascii($gray) {
        $len = strlen($this->symbols);
        if ($len === 0) {
            throw new \InvalidArgumentException('$symbols must contain at least one character.');
        }
        if ($len === 1) {
            return $this->symbols[0];
        }
        $level = round($gray / 255.0 * ($len-1));
        return $this->symbols[(int)max(0,min($level,$len-1))];
    }
    protected function transformValue($value) {
        return $this->gray2ascii($value);
    }
}
