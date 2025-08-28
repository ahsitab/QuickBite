<?php
require_once __DIR__ . '/../config/database_sqlite.php';

class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $this->connection = getDBConnection();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    public function prepare($sql) {
        return $this->connection->prepare($sql);
    }

    public function query($sql) {
        return $this->connection->query($sql);
    }

    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}

// Helper function to get database instance
function getDB() {
    return Database::getInstance()->getConnection();
}
?>
