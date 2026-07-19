Img2Asii
===========

> A small PHP library to generate ASCII art from images

Originally written by Alex Schenkel ([bylexus/img2ascii](https://github.com/bylexus/img2ascii)).
This fork modernises the library for PHP 8.2+ and fixes a number of correctness bugs.

Example
---------------

Given this input image (`me.jpeg`):

![Example Input](me.jpeg)

```php
(new Processor('me.jpeg'))
    ->asciifyToWidth(78)
    ->result(" .:-=+*#%@")
    ->writeFile('example.txt');
```

produces [`example.txt`](example.txt), of which these are lines 17-25:

```
.............::...::::::::---=+****+***####**+**====---:::::::::::::::........
............::::...::::::-----=+*+==++++*#**+==--====---::::::::::::::::.:....
............::::::::::---------=+*****##***++========---:::::::::::::::::.....
............:::::::::----------=++***###***++=========------:::::::::::.......
......:::...:::::::::----------==+*******++*+-:-=====---------:::::::::.......
......:::::.::---:::::---===========+++=++*+::::-=====---------::---::::......
.......:::::::---::::::--========:-+++****=::::::---==---------:::-::::::.....
............::::---------======-:..-+***+---:.::::::----------::::::::::......
...........::::::------====--:.. ..::=+-::-:..::::::::------:---::::::::......
```

The default ramp `"@%#*+=-:. "` runs darkest to lightest, which suits a dark
background; the reversed ramp above reads better on a light one.

Installation
---------------

Install it using composer:

```bash
composer require bylexus/img2ascii
```

Requires PHP 8.2+ and the GD extension.

Usage
--------

```php
// Include the main class in your namespace:
use Img2Ascii\Processor;

$processor = new Processor('path/to/img.png');

// Default Usage: Creates a b/w ascii-art textfile with 10px per char:
$processor->asciify()->result()->writeFile('output.txt');

// If you want to have some more control over the output:
$processor
    ->asciify(5)                      // pixel width per char
    ->result('#@Mm+:-.')              // Chars to use, from darkest to lightest
    ->writeFile('filename.txt', "\n"); // filename and line ending char

// If you want to define the final output width instead of
// the pixel block width, use:
$processor->asciifyToWidth(100); // Creates exactly 100 ascii chars in width


// Love colors instead of black/white? go ahead:
$processor
    ->asciify(10)
    ->colorResult('#')                      // In color mode, only a single char is used
    ->writeFile('filename.html','<br />');  // define line ending
```

A `Processor` also accepts an existing GD image instead of a path, which is
handy if you want to resize or crop first:

```php
$processor = new Processor(imagecreatefromjpeg('me.jpeg'));
```

Errors
--------

- `InvalidArgumentException` — the path does not exist, the data is not a
  decodable image, or `result()` was given an empty symbol string.
- `RuntimeException` — `writeFile()` could not open the target path.

Note that `ColorResult::$blockChar` is written into the HTML verbatim so that
entities such as `&#x2588;` work. Do not assign untrusted input to it.

... To be continued, work in progress ...
