<?php
// config/Database.php

class Database {
    private static $host = 'localhost';
    private static $db_name = 'todocamisetas_db';
    private static $username = 'root';
    private static $password = ''; // Por defecto en Laragon está vacío
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4";
                self::$conn = new PDO($dsn, self::$username, self::$password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $exception) {
                // En producción no se muestra el mensaje de error crudo, pero para tu evaluación es vital para depurar
                http_response_code(500);
                echo json_encode(["error" => "Error de conexión: " . $exception->getMessage()]);
                exit;
            }
        }
        return self::$conn;
    }
}