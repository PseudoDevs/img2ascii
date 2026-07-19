<?php
/**
 * The basic Result class for the Img2Ascii processor.
 *
 * It defines common output functions for the implementing output
 * transformers.
 *
 * (c) 2016 Alex Schenkel
 */
namespace Img2Ascii;

abstract class Result {
    public $ascii;

    // Not taken by reference: PHP arrays are copy-on-write, so binding a
    // reference bought nothing and raised a notice whenever a caller passed
    // an expression rather than a variable.
    public function __construct($ascii) {
        $this->ascii = $ascii;
    }

    /**
     * Turns a single processed cell value into its output representation.
     */
    abstract protected function transformValue($value);

    public function writeFile($path, $lineEnding = "\n") {
        $fh = @fopen($path,'w');
        if ($fh === false) {
            throw new \RuntimeException("Could not open file for writing: {$path}");
        }
        try {
            foreach($this->ascii as $line) {
                foreach($line as $value) {
                    $value = $this->transformValue($value);
                    fputs($fh, $value);
                }
                fputs($fh,$lineEnding);

            }
        } finally {
            fclose($fh);
        }
        return $this;
    }
}
