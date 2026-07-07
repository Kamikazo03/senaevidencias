<?php

class Database
{
    private static $host = "localhost";
    private static $database = "confipym"; // Cambiar por el nombre real de tu BD
    private static $username = "root";
    private static $password = "";

    private static $connection = null;

    public static function connect()
    {
        if (self::$connection === null) {

            try {

                self::$connection = new PDO(
                    "mysql:host=" . self::$host .
                    ";dbname=" . self::$database .
                    ";charset=utf8mb4",
                    self::$username,
                    self::$password
                );

                self::$connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                self::$connection->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }

        }
        return self::$connection;
    }
}