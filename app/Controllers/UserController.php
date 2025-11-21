<?php

namespace App\Controllers;

use App\Core\Controller;

class UserController extends Controller
{
    public function show($params = [])
    {
        $userId = $params['id'] ?? null;
        
        $data = [
            'title' => 'Benutzer Details',
            'userId' => $userId,
            'message' => "Details für Benutzer ID: {$userId}"
        ];

        return $this->view('user/show', $data);
    }
}

