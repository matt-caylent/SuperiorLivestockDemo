<?php
class Database {
    private $db;
    
    public function __construct() {
        $this->db = new SQLite3(__DIR__ . '/../database/todos.db');
        $this->createTable();
    }
    
    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS todos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            completed INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";
        $this->db->exec($sql);
    }
    
    public function getConnection() {
        return $this->db;
    }
}
?>