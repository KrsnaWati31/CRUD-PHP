<?php
// Barcode sederhana Code 39 untuk PHP 8.0+

function barcode(
    $filepath = '',
    $text = '0',
    $size = 60,
    $orientation = 'horizontal',
    $code_type = 'code39',
    $print = false,
    $sizefactor = 2
) {
    if (!extension_loaded('gd')) {
        die('Extension GD belum aktif.');
    }

    $patterns = [
        '0'=>'000110100', '1'=>'100100001', '2'=>'001100001',
        '3'=>'101100000', '4'=>'000110001', '5'=>'100110000',
        '6'=>'001110000', '7'=>'000100101', '8'=>'100100100',
        '9'=>'001100100', 'A'=>'100001001', 'B'=>'001001001',
        'C'=>'101001000', 'D'=>'000011001', 'E'=>'100011000',
        'F'=>'001011000', 'G'=>'000001101', 'H'=>'100001100',
        'I'=>'001001100', 'J'=>'000011100', 'K'=>'100000011',
        'L'=>'001000011', 'M'=>'101000010', 'N'=>'000010011',
        'O'=>'100010010', 'P'=>'001010010', 'Q'=>'000000111',
        'R'=>'100000110', 'S'=>'001000110', 'T'=>'000010110',
        'U'=>'110000001', 'V'=>'011000001', 'W'=>'111000000',
        'X'=>'010010001', 'Y'=>'110010000', 'Z'=>'011010000',
        '-'=>'010000101', '.'=>'110000100', ' '=>'011000100',
        '$'=>'010101000', '/'=>'010100010', '+'=>'010001010',
        '%'=>'000101010', '*'=>'010010100'
    ];

    // Menyimpan angka asli untuk ditampilkan
    $text = strtoupper((string)$text);
    $displayText = $text;

    // Menambahkan tanda awal dan akhir Code 39
    $text = '*' . $text . '*';

    $modules = [];

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];

        if (!isset($patterns[$char])) {
            die('Karakter tidak didukung: ' . htmlspecialchars($char));
        }

        foreach (str_split($patterns[$char]) as $j => $width) {
            $modules[] = [
                'bar' => ($j % 2 === 0),
                'width' => ($width === '1' ? 3 : 1)
            ];
        }

        if ($i < strlen($text) - 1) {
            $modules[] = [
                'bar' => false,
                'width' => 1
            ];
        }
    }

    $unit = max(1, (int)$sizefactor);
    $height = max(20, (int)$size);
    $quiet = 10 * $unit;

    $totalWidth = $quiet * 2;

    foreach ($modules as $module) {
        $totalWidth += $module['width'] * $unit;
    }

    $image = imagecreatetruecolor(
        $totalWidth,
        $height + ($print ? 20 : 0)
    );

    $white = imagecolorallocate($image, 255, 255, 255);
    $black = imagecolorallocate($image, 0, 0, 0);

    imagefill($image, 0, 0, $white);

    $x = $quiet;

    foreach ($modules as $module) {
        $width = $module['width'] * $unit;

        if ($module['bar']) {
            imagefilledrectangle(
                $image,
                $x,
                0,
                $x + $width - 1,
                $height - 1,
                $black
            );
        }

        $x += $width;
    }

    // Menampilkan angka asli tanpa tanda bintang
    if ($print) {
        imagestring(
            $image,
            3,
            $quiet,
            $height + 2,
            $displayText,
            $black
        );
    }

    if ($filepath !== '') {
        imagepng($image, $filepath);
    } else {
        header('Content-Type: image/png');
        imagepng($image);
    }

    imagedestroy($image);
}

// Menampilkan barcode dari alamat ?text=...
if (isset($_GET['text'])) {
    barcode('', $_GET['text'], 60, 'horizontal', 'code39', true, 2);
}