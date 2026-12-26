<?php
$dir = __DIR__ . '/../public/images/catalog';
$files = glob($dir . '/p*.jpg');
sort($files);
$cols = 10;
$tw = 140; $th = 186; $pad = 6; $label = 18;
$rows = (int) ceil(count($files) / $cols);
$im = imagecreatetruecolor($cols * ($tw + $pad) + $pad, $rows * ($th + $label + $pad) + $pad);
imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
$black = imagecolorallocate($im, 0, 0, 0);
$red = imagecolorallocate($im, 208, 19, 69);
foreach ($files as $i => $f) {
    $x = $pad + ($i % $cols) * ($tw + $pad);
    $y = $pad + (int) floor($i / $cols) * ($th + $label + $pad);
    $src = @imagecreatefromjpeg($f);
    if ($src) {
        imagecopyresampled($im, $src, $x, $y, 0, 0, $tw, $th, imagesx($src), imagesy($src));
        imagedestroy($src);
    }
    imagestring($im, 5, $x + 2, $y + $th + 2, basename($f, '.jpg'), $red);
}
imagejpeg($im, __DIR__ . '/contact-sheet.jpg', 85);
imagedestroy($im);
echo "Wrote contact sheet for " . count($files) . " images\n";
