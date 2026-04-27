<?php
require_once __DIR__ . '/../config/db.php';

class ProductModel {
    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll(int $categoryId = 0, string $search = '', int $page = 1, int $perPage = 12): array {
        $offset = ($page - 1) * $perPage;
        $where = [];
        $params = [];

        if ($categoryId > 0) {
            $where[] = 'p.CategoryID = :cat';
            $params[':cat'] = $categoryId;
        }
        if ($search !== '') {
            $where[] = 'p.ProductName LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }

        $sql = "SELECT p.*, c.CategoryName, s.SupplierName
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
                LEFT JOIN Suppliers s ON p.SupplierID = s.SupplierID";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= " ORDER BY p.ProductName LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(int $categoryId = 0, string $search = ''): int {
        $where = [];
        $params = [];

        if ($categoryId > 0) {
            $where[] = 'CategoryID = :cat';
            $params[':cat'] = $categoryId;
        }
        if ($search !== '') {
            $where[] = 'ProductName LIKE :search';
            $params[':search'] = '%' . $search . '%';
        }

        $sql = "SELECT COUNT(*) FROM Products";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.CategoryName, c.Description as CategoryDescription,
                    s.SupplierName, s.ContactName as SupplierContact, s.Country as SupplierCountry
             FROM Products p
             LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
             LEFT JOIN Suppliers s ON p.SupplierID = s.SupplierID
             WHERE p.ProductID = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getFeatured(int $limit = 8): array {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.CategoryName FROM Products p
             LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
             ORDER BY p.Price DESC LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
