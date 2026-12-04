<?php
header('Content-Type: application/json');

$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!isset($_FILES['upload'])) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Tidak ada gambar yang dikirim.'
    ]);
    exit;
}

$file = $_FILES['upload'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Gagal mengunggah gambar.'
    ]);
    exit;
}

// Batas ukuran gambar 5 MB
if ($file['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Ukuran gambar maksimal 5 MB.'
    ]);
    exit;
}

// Periksa jenis file berdasarkan MIME
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp'
];

if (!isset($allowedTypes[$mime])) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Format gambar tidak didukung.'
    ]);
    exit;
}

// Buat nama file unik
$fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

$target = $uploadDir . $fileName;

if (!move_uploaded_file($file['tmp_name'], $target)) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Gambar gagal disimpan.'
    ]);
    exit;
}

echo json_encode([
    'url' => 'uploads/' . $fileName
]);