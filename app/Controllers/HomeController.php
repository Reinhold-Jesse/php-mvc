<?php

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index($params = [])
    {
        $data = [
            'title' => 'Willkommen',
            'message' => 'Dies ist eine PHP MVC-Anwendung mit Symfony Routing, Vite, TailwindCSS und Alpine.js'
        ];

        return $this->view('home/index', $data);
    }

    public function about($params = [])
    {
        $data = [
            'title' => 'Über uns',
            'message' => 'Informationen über diese Anwendung'
        ];

        return $this->view('home/about', $data);
    }
}

