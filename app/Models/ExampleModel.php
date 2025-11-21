<?php

namespace App\Models;

use App\Core\Model;

class ExampleModel extends Model
{
    // Beispiel-Methoden für Datenbankoperationen
    
    public function getAll()
    {
        // Beispiel: Daten aus Datenbank abrufen
        // return $this->db->query("SELECT * FROM table")->fetchAll();
        
        // Für jetzt: Beispiel-Daten zurückgeben
        return [
            ['id' => 1, 'name' => 'Beispiel 1'],
            ['id' => 2, 'name' => 'Beispiel 2'],
        ];
    }

    public function findById($id)
    {
        // Beispiel: Einzelnen Datensatz abrufen
        // return $this->db->prepare("SELECT * FROM table WHERE id = ?")->execute([$id])->fetch();
        
        return ['id' => $id, 'name' => 'Beispiel ' . $id];
    }
}

