<?php
require_once __DIR__ . '/../config/db.php';

class CategoryModel {
    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll(): array {
        return $this->db->query(
            "SELECT c.*, COUNT(p.ProductID) as ProductCount
             FROM Categories c
             LEFT JOIN Products p ON c.CategoryID = p.CategoryID
             GROUP BY c.CategoryID
             ORDER BY c.CategoryName"
        )->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM Categories WHERE CategoryID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
