<?php

// Projekt-Root definieren
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
}

echo "<h1>Debug Information</h1>";
echo "<pre>";
echo "ROOT_PATH: " . ROOT_PATH . "\n";
echo "ROOT_PATH exists: " . (is_dir(ROOT_PATH) ? 'YES' : 'NO') . "\n\n";

$viewFile = ROOT_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'home' . DIRECTORY_SEPARATOR . 'index.php';
echo "View File Path: " . $viewFile . "\n";
echo "View File exists: " . (file_exists($viewFile) ? 'YES' : 'NO') . "\n";
echo "View File realpath: " . (realpath($viewFile) ?: 'FALSE') . "\n\n";

$viewsDir = ROOT_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views';
echo "Views Directory: " . $viewsDir . "\n";
echo "Views Directory exists: " . (is_dir($viewsDir) ? 'YES' : 'NO') . "\n";
if (is_dir($viewsDir)) {
    echo "Contents: " . implode(', ', array_filter(scandir($viewsDir), function($item) {
        return $item !== '.' && $item !== '..';
    })) . "\n";
}

echo "\n__DIR__: " . __DIR__ . "\n";
echo "getcwd(): " . getcwd() . "\n";
echo "SCRIPT_FILENAME: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'N/A') . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
echo "</pre>";

