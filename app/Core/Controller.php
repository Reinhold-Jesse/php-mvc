<?php

namespace App\Core;

use Symfony\Component\HttpFoundation\Response;

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);
        
        // Bestimme den Base Path - verwende immer ROOT_PATH wenn verfügbar
        if (defined('ROOT_PATH')) {
            $basePath = ROOT_PATH;
        } else {
            // Von app/Core/ aus 2 Ebenen hoch zum Root
            $basePath = dirname(dirname(__DIR__));
        }
        
        // View-Pfad konstruieren - verwende immer Forward Slashes und konvertiere dann
        $viewPath = str_replace('/', DIRECTORY_SEPARATOR, $view);
        $viewFile = $basePath . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $viewPath . '.php';
        
        // Versuche zuerst mit realpath (normalisiert den Pfad)
        $realViewFile = realpath($viewFile);
        if ($realViewFile !== false && file_exists($realViewFile)) {
            ob_start();
            require $realViewFile;
            $content = ob_get_clean();
            return new Response($content);
        }
        
        // Fallback: Versuche den ursprünglichen Pfad
        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();
            return new Response($content);
        }
        
        // Versuche auch mit Forward Slashes (für Windows-Kompatibilität)
        $viewFileAlt = $basePath . '/resources/views/' . str_replace('/', '/', $view) . '.php';
        if (file_exists($viewFileAlt)) {
            ob_start();
            require $viewFileAlt;
            $content = ob_get_clean();
            return new Response($content);
        }
        
        // Fehlerbehandlung mit detaillierten Informationen
        $viewsDir = $basePath . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views';
        $errorInfo = [
            "View: '{$view}'",
            "View Path: '{$viewPath}'",
            "Base Path: '{$basePath}'",
            "Gesuchter Pfad: '{$viewFile}'",
            "Realpath: " . ($realViewFile ?: 'FALSE'),
            "ROOT_PATH: " . (defined('ROOT_PATH') ? "'" . ROOT_PATH . "'" : 'nicht definiert'),
            "Aktuelles __DIR__: '" . __DIR__ . "'",
            "Views-Verzeichnis: '{$viewsDir}'",
            "Views-Verzeichnis existiert: " . (is_dir($viewsDir) ? 'Ja' : 'Nein'),
        ];
        
        // Prüfe ob das Views-Verzeichnis existiert
        if (is_dir($viewsDir)) {
            $contents = array_filter(scandir($viewsDir), function($item) {
                return $item !== '.' && $item !== '..';
            });
            $errorInfo[] = "Inhalt des Views-Verzeichnisses: " . implode(', ', $contents);
            
            // Prüfe ob home-Verzeichnis existiert
            $homeDir = $viewsDir . DIRECTORY_SEPARATOR . 'home';
            if (is_dir($homeDir)) {
                $homeContents = array_filter(scandir($homeDir), function($item) {
                    return $item !== '.' && $item !== '..';
                });
                $errorInfo[] = "Inhalt von home/: " . implode(', ', $homeContents);
            } else {
                $errorInfo[] = "home-Verzeichnis existiert nicht!";
            }
        } else {
            $errorInfo[] = "Views-Verzeichnis existiert nicht!";
        }
        
        $errorMessage = "<h2>DEBUG v2.0 - View nicht gefunden: {$view}</h2>" . 
            "<pre>" . implode("\n", $errorInfo) . "</pre>";
        
        // Zusätzliche Debug-Info
        $errorMessage .= "<hr><h3>Zusätzliche Debug-Info:</h3>";
        $errorMessage .= "<pre>";
        $errorMessage .= "getcwd(): " . getcwd() . "\n";
        $errorMessage .= "SCRIPT_FILENAME: " . ($_SERVER['SCRIPT_FILENAME'] ?? 'N/A') . "\n";
        $errorMessage .= "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "\n";
        $errorMessage .= "</pre>";
        
        return new Response($errorMessage, Response::HTTP_NOT_FOUND);
    }

    protected function model($model)
    {
        $modelName = 'App\\Models\\' . $model;
        $modelFile = __DIR__ . '/../Models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            if (class_exists($modelName)) {
                return new $modelName();
            }
        }
        
        throw new \Exception("Model nicht gefunden: {$model}");
    }

    protected function json($data, $statusCode = Response::HTTP_OK)
    {
        $response = new Response(
            json_encode($data),
            $statusCode,
            ['Content-Type' => 'application/json']
        );
        return $response;
    }

    protected function redirect($url, $statusCode = Response::HTTP_FOUND)
    {
        $response = new Response('', $statusCode);
        $response->headers->set('Location', $url);
        return $response;
    }
}
