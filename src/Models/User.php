<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User 
{
    private $db;

    public function __construct()
    {
        $this->db = Database::con();
    }


    public function fetch_all()
    {
        $stmt = $this->db->prepare("SELECT * FROM users");
        // echo $stmt->queryString;
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users(name,email)
             VALUES(:name,:email)"
        );

        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email']   
        ]);
    }
}

?>