<?php
require_once __DIR__ . '/../config/db.php';

class CustomerModel {
    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function getAll(): array {
        return $this->db->query(
            "SELECT * FROM Customers ORDER BY CustomerID DESC"
        )->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM Customers WHERE CustomerID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(string $name, string $contact, string $address, string $city, string $postal, string $country): int {
        $stmt = $this->db->prepare(
            "INSERT INTO Customers (CustomerName, ContactName, Address, City, PostalCode, Country)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $contact, $address, $city, $postal, $country]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $contact, string $address, string $city, string $postal, string $country): void {
        $stmt = $this->db->prepare(
            "UPDATE Customers
             SET CustomerName=?, ContactName=?, Address=?, City=?, PostalCode=?, Country=?
             WHERE CustomerID=?"
        );
        $stmt->execute([$name, $contact, $address, $city, $postal, $country, $id]);
    }

    public function delete(int $id): void {
        $stmt = $this->db->prepare("DELETE FROM Customers WHERE CustomerID = ?");
        $stmt->execute([$id]);
    }

    public function hasOrders(int $id): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Orders WHERE CustomerID = ?");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function search(string $q): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM Customers
             WHERE CustomerName LIKE ? OR ContactName LIKE ? OR City LIKE ? OR Country LIKE ?
             ORDER BY CustomerName"
        );
        $like = '%' . $q . '%';
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }
}
