<?php
// Simple folder lister for Open Server environment.
// Usage: list_folder.php?folder=amal1
header('Content-Type: application/json; charset=utf-8');
$folder = isset($_GET['folder']) ? $_GET['folder'] : '';
// sanitize folder name: allow letters, numbers, dash, underscore and slashes
$folder = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $folder);

$baseDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..'); // parent is D:\OSPanel\domains
if ($baseDir === false) {
    echo json_encode(['error' => 'base_not_found']);
    exit;
}

$target = realpath($baseDir . DIRECTORY_SEPARATOR . $folder);
if ($target === false || strpos($target, $baseDir) !== 0) {
    echo json_encode(['error' => 'invalid_folder']);
    exit;
}

$items = array_values(array_filter(scandir($target), function($f) use ($target) {
    if ($f === '.' || $f === '..') return false;
    $full = $target . DIRECTORY_SEPARATOR . $f;
    return is_file($full) && preg_match('/\.(pdf|html|htm)$/i', $f);
}));

echo json_encode($items);
