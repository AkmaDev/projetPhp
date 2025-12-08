<?php
namespace App\Models;

use PDO;

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $dsn = "pgsql:host=db;port=5432;dbname=devdb";
        $this->connection = new PDO($dsn, "devuser", "devpass");
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    
    private function __clone() {}
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}