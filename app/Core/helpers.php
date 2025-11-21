<?php

/**
 * Lädt Assets basierend auf der Umgebung (Development/Production)
 */
function vite_asset($path)
{
    $manifestPath = __DIR__ . '/../../public/build/manifest.json';
    
    // Production: Lade aus Manifest
    if (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (isset($manifest[$path])) {
            return '/build/' . $manifest[$path]['file'];
        }
    }
    
    // Development: Vite Dev Server
    return "http://localhost:5173/{$path}";
}

/**
 * Lädt CSS-Assets aus dem Vite Manifest
 */
function vite_css($path)
{
    $manifestPath = __DIR__ . '/../../public/build/manifest.json';
    
    if (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (isset($manifest[$path]['css'])) {
            $cssFiles = [];
            foreach ($manifest[$path]['css'] as $css) {
                $cssFiles[] = '/build/' . $css;
            }
            return $cssFiles;
        }
    }
    
    return [];
}

/**
 * Prüft ob Vite Dev Server läuft
 */
function is_vite_dev()
{
    return !file_exists(__DIR__ . '/../../public/build/manifest.json');
}

