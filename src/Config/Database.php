<?php 

namespace App\Config;

use PDO;

class Database
{
    public static function con()
    {
        return new PDO(
            "mysql:host=localhost;dbname=modern_php",
            "root",
            ""
        );
    }
}

?>