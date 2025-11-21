<?php

echo "PHP funktioniert!<br>";
echo "ROOT_PATH wird gesetzt...<br>";

// Projekt-Root definieren
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
}

echo "ROOT_PATH: " . ROOT_PATH . "<br>";
echo "Views-Verzeichnis existiert: " . (is_dir(ROOT_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views') ? 'Ja' : 'Nein') . "<br>";
echo "View-Datei existiert: " . (file_exists(ROOT_PATH . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'home' . DIRECTORY_SEPARATOR . 'index.php') ? 'Ja' : 'Nein') . "<br>";

