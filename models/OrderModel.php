<?php
require_once __DIR__ . '/../config/db.php';

class OrderModel {
    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    public function create(int $customerId, int $shipperId, int $employeeId = 1): int {
        $stmt = $this->db->prepare(
            "INSERT INTO Orders (CustomerID, EmployeeID, OrderDate, ShipperID)
             VALUES (?, ?, CURDATE(), ?)"
        );
        $stmt->execute([$customerId, $employeeId, $shipperId]);
        return (int)$this->db->lastInsertId();
    }

    public function addDetail(int $orderId, int $productId, int $qty): void {
        $stmt = $this->db->prepare(
            "INSERT INTO OrderDetails (OrderID, ProductID, Quantity) VALUES (?, ?, ?)"
        );
        $stmt->execute([$orderId, $productId, $qty]);
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT o.*, c.CustomerName, c.Address, c.City, c.Country,
                    s.ShipperName, e.FirstName, e.LastName
             FROM Orders o
             LEFT JOIN Customers c ON o.CustomerID = c.CustomerID
             LEFT JOIN Shippers s ON o.ShipperID = s.ShipperID
             LEFT JOIN Employees e ON o.EmployeeID = e.EmployeeID
             WHERE o.OrderID = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getDetailsByOrderId(int $orderId): array {
        $stmt = $this->db->prepare(
            "SELECT od.*, p.ProductName, p.Unit, p.Price
             FROM OrderDetails od
             LEFT JOIN Products p ON od.ProductID = p.ProductID
             WHERE od.OrderID = ?"
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function getByCustomerId(int $customerId): array {
        $stmt = $this->db->prepare(
            "SELECT o.*, s.ShipperName,
                    SUM(od.Quantity * p.Price) as Total,
                    COUNT(od.OrderDetailID) as ItemCount
             FROM Orders o
             LEFT JOIN Shippers s ON o.ShipperID = s.ShipperID
             LEFT JOIN OrderDetails od ON o.OrderID = od.OrderID
             LEFT JOIN Products p ON od.ProductID = p.ProductID
             WHERE o.CustomerID = ?
             GROUP BY o.OrderID
             ORDER BY o.OrderDate DESC"
        );
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    public function getShippers(): array {
        return getDB()->query("SELECT * FROM Shippers ORDER BY ShipperName")->fetchAll();
    }
}
