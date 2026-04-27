<?php
require_once __DIR__ . '/../config/db.php';

class EmployeeModel {
    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll(): array {
        return $this->db->query(
            "SELECT EmployeeID, FirstName, LastName, Notes FROM Employees ORDER BY LastName, FirstName"
        )->fetchAll();
    }
}
