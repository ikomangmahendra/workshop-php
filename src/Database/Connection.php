<?php

namespace App\Database;

use PDO;

class Connection
{
    private static ?PDO $instance = null;

    public static function get(): PDO
    {
        if (self::$instance === null) {
            self::$instance = new PDO(
                "mysql:host=127.0.0.1;dbname=pos_app;charset=utf8mb4",
                "root",
                "", // adjust to match your own Laragon/MariaDB credentials
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }

        return self::$instance;
    }
}
