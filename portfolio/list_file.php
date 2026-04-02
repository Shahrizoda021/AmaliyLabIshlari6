<?php
// Serve a file from D:\OSPanel\domains\<folder> securely.
// Usage: list_file.php?folder=lab1topshiriq&file=doc.pdf
// This script reads the file and outputs it with correct headers (inline for PDFs).

// Basic sanitization
$folder = isset($_GET['folder']) ? $_GET['folder'] : '';
$file = isset($_GET['file']) ? $_GET['file'] : '';
$folder = preg_replace('/[^a-zA-Z0-9_\-]/', '', $folder);
$file = preg_replace('/[^a-zA-Z0-9_\-\.\s]/', '', $file);

$baseDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..'); // D:\OSPanel\domains
if ($baseDir === false) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 500 Internal Server Error');
    echo 'Server configuration error';
    exit;
}

$target = realpath($baseDir . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $file);
if ($target === false || strpos($target, $baseDir) !== 0 || !is_file($target)) {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo 'File not found';
    exit;
}

$mime = mime_content_type($target) ?: 'application/octet-stream';
// For PDFs serve inline so iframe can display them
if (stripos($mime, 'pdf') !== false) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . basename($target) . '"');
    header('Content-Length: ' . filesize($target));
    readfile($target);
    exit;
}

// For HTML/HTM, just output contents (ensure it is served as text/html)
if (preg_match('/\.(html?|htm)$/i', $target)) {
    header('Content-Type: text/html; charset=utf-8');
    readfile($target);
    exit;
}

// fallback: force download for unknown types
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($target) . '"');
header('Content-Length: ' . filesize($target));
readfile($target);
exit;
