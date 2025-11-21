<?php

namespace App\Core;

class Model
{
    protected $db;

    public function __construct()
    {
        // Hier kann eine Datenbankverbindung initialisiert werden
        // Beispiel mit PDO:
        /*
        try {
            $this->db = new \PDO(
                'mysql:host=localhost;dbname=your_database',
                'username',
                'password'
            );
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Datenbankverbindung fehlgeschlagen: " . $e->getMessage());
        }
        */
    }
}
