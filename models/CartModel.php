<?php
require_once __DIR__ . '/../config/db.php';

class CartModel {
    private string $key = 'northwind_cart';

    private function &cart(): array {
        if (!isset($_SESSION[$this->key])) {
            $_SESSION[$this->key] = [];
        }
        return $_SESSION[$this->key];
    }

    public function add(int $productId, int $qty = 1): void {
        $cart = &$this->cart();
        if (isset($cart[$productId])) {
            $cart[$productId] += $qty;
        } else {
            $cart[$productId] = $qty;
        }
    }

    public function remove(int $productId): void {
        $cart = &$this->cart();
        unset($cart[$productId]);
    }

    public function update(int $productId, int $qty): void {
        $cart = &$this->cart();
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }
    }

    public function clear(): void {
        $_SESSION[$this->key] = [];
    }

    public function count(): int {
        return array_sum($this->cart());
    }

    public function getItems(): array {
        $cart = $this->cart();
        if (empty($cart)) return [];

        $ids = implode(',', array_map('intval', array_keys($cart)));
        $rows = getDB()->query(
            "SELECT p.ProductID, p.ProductName, p.Price, p.Unit, c.CategoryName
             FROM Products p
             LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
             WHERE p.ProductID IN ($ids)"
        )->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $row['Quantity'] = $cart[$row['ProductID']];
            $row['Subtotal'] = $row['Price'] * $row['Quantity'];
            $result[] = $row;
        }
        return $result;
    }

    public function getTotal(): float {
        $total = 0.0;
        foreach ($this->getItems() as $item) {
            $total += $item['Subtotal'];
        }
        return $total;
    }

    public function isEmpty(): bool {
        return empty($this->cart());
    }

    public function getRaw(): array {
        return $this->cart();
    }
}
