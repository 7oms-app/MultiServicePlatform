<?php

class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        $dbPath = __DIR__ . "/../database.db";

        try {

            $this->connection = new PDO(
                "sqlite:" . $dbPath
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $this->connection->exec(
                "PRAGMA foreign_keys = ON"
            );

        } catch(PDOException $e) {

            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Database connection error",
                "error" => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }
    }


    public static function getInstance()
    {
        if(self::$instance === null)
        {
            self::$instance = new Database();
        }

        return self::$instance;
    }


    public function getConnection()
    {
        return $this->connection;
    }
}


$db = Database::getInstance()->getConnection();
