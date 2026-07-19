<?php
/**
 * The Processor class processes an image and prepares
 * the color values needed for the ascii output.
 *
 * Its main job is to process each pixel, do color calculations and
 * store an internal color array for later ascii output, which then is done
 * by its helper Result classes.
 *
 * (c) 2016 Alex Schenkel
 */
namespace Img2Ascii;

class Processor {
    protected $imgPath;
    protected $image;
    protected $imageWidth;
    protected $imageHeight;

    /** index => [r,g,b] lookup for palette images, null for truecolor ones */
    protected $palette;

    protected $result;

    public function __construct($pathOrImgres) {
        if (is_string($pathOrImgres)) {
            if (!is_file($pathOrImgres)) {
                throw new \InvalidArgumentException("Image file not found: {$pathOrImgres}");
            }
            $this->imgPath = $pathOrImgres;
            $data = file_get_contents($pathOrImgres);
            $this->image = $data === false ? false : @imagecreatefromstring($data);
        } else {
            $this->image = $pathOrImgres;
        }

        // GD returns false on failure rather than throwing.
        if (!$this->image instanceof \GdImage) {
            throw new \InvalidArgumentException("Image creation failed. Is the given resource a valid image?");
        }

        $this->imageWidth = imagesx($this->image);
        $this->imageHeight = imagesy($this->image);

        // On palette images imagecolorat() returns a palette index, not packed
        // RGB, so cache the palette up front and look colors up per pixel. This
        // avoids imagepalettetotruecolor(), which would mutate a caller's image.
        $this->palette = null;
        if (!imageistruecolor($this->image)) {
            $this->palette = array();
            $total = imagecolorstotal($this->image);
            for ($i = 0; $i < $total; $i++) {
                $c = imagecolorsforindex($this->image, $i);
                $this->palette[$i] = array($c['red'], $c['green'], $c['blue']);
            }
        }
    }

    public function asciify($pixelWidth = 10) {
        $pixelWidth = max(1, (int)$pixelWidth);
        $charsX = (int)floor($this->imageWidth / $pixelWidth);
        return $this->asciifyToWidth($charsX);
    }

    public function asciifyToWidth($charsX) {
        $charsX = (int)$charsX;
        if ($charsX < 1) $charsX = (int)floor($this->imageWidth / 10);
        $charsX = max(1, min($charsX, $this->imageWidth));
        $this->result = null;

        // Rows are derived from the character cell aspect ratio (a text char is
        // roughly 8 tall by 5 wide), so the output keeps the image proportions.
        $blockWidth = $this->imageWidth / $charsX;
        $charsY = max(1, (int)round($this->imageHeight / ($blockWidth * 8.0/5.0)));
        $charsY = min($charsY, $this->imageHeight);

        $ascii = array();

        // Block bounds are computed per cell from the exact ratio rather than a
        // floored step, so the output is always exactly $charsX chars wide.
        for ($row = 0; $row < $charsY; $row++) {
            $y0 = (int)floor($row * $this->imageHeight / $charsY);
            $y1 = max($y0 + 1, (int)floor(($row + 1) * $this->imageHeight / $charsY));
            $y1 = min($y1, $this->imageHeight);
            $ascii[$row] = array();

            for ($col = 0; $col < $charsX; $col++) {
                $x0 = (int)floor($col * $this->imageWidth / $charsX);
                $x1 = max($x0 + 1, (int)floor(($col + 1) * $this->imageWidth / $charsX));
                $x1 = min($x1, $this->imageWidth);

                $value = [0,0,0];
                $counter = 0;
                for ($innerY = $y0; $innerY < $y1; $innerY++) {
                    for ($innerX = $x0; $innerX < $x1; $innerX++) {
                        $counter++;
                        $color = imagecolorat($this->image,$innerX, $innerY);
                        if ($this->palette !== null) {
                            $rgb = isset($this->palette[$color]) ? $this->palette[$color] : array(0,0,0);
                        } else {
                            // Mask the red byte too: on images with an alpha
                            // channel the alpha bits sit above it.
                            $rgb = array($color >> 16 & 255, $color >> 8 & 255, $color & 255);
                        }
                        $value[0] += $rgb[0];
                        $value[1] += $rgb[1];
                        $value[2] += $rgb[2];
                    }
                }
                $value[0] = $value[0] / $counter;
                $value[1] = $value[1] / $counter;
                $value[2] = $value[2] / $counter;
                $ascii[$row][$col] = $value;
            }
        }
        $this->result = $ascii;
        return $this;
    }

    protected function saturate($ascii) {
        foreach($ascii as $y =>$line) {
            foreach($line as $x => $value) {
                $ascii[$y][$x] = $value[0]*0.299 + $value[1]*0.587 + $value[2]*0.114;
            }
        }
        return $ascii;
    }

    public function colorResult($blockChar = '#') {
        $res = new ColorResult($this->result);
        $res->blockChar = $blockChar;
        return $res;
    }

    public function result($symbols = "@%#*+=-:. ") {
        $res = new BlackWhiteResult($this->saturate($this->result));
        $res->symbols = $symbols;
        return $res;
    }
}
