<?php
namespace App\Api\Controllers;

require_once __DIR__ . '/../../app/config/database.php';

class ProductApiController extends ApiController {
    private $db;

    public function __construct() {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    // List products with optional filters
    public function index() {
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $sort = $_GET['sort'] ?? 'price';

        $sql = "SELECT * FROM product";
        $conditions = [];
        $params = [];
        if ($search !== '') {
            $conditions[] = "name LIKE ?";
            $params[] = "%$search%";
        }
        if ($category !== '') {
            $conditions[] = "category_id = ?";
            $params[] = $category;
        }
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= " ORDER BY $sort";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $this->json(['products' => $products, 'filters' => compact('search','category','sort')]);
    }

    // Create a new product (Admin only)
    public function create() {
        $data = $this->getBody();
        $name = $data['name'] ?? '';
        $price = $data['price'] ?? 0;
        $category_id = $data['category_id'] ?? null;
        if (trim($name) === '' || $price <= 0 || $category_id === null) {
            $this->json(['error' => 'Invalid data: name, price > 0 and category_id are required'], 400);
        }
        $stmt = $this->db->prepare("INSERT INTO product (name, price, category_id) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $price, $category_id])) {
            $productId = $this->db->lastInsertId();
            $this->json(['message' => 'Product created', 'id' => $productId], 201);
        } else {
            $this->json(['error' => 'Failed to create product'], 500);
        }
    }

    public function update($params) {
        $id = $params['id'] ?? null;
        $data = $this->getBody();
        if (!$id) {
            $this->json(['error' => 'Product ID missing'], 400);
        }
        $fields = [];
        $values = [];
        if (isset($data['name'])) { $fields[] = 'name = ?'; $values[] = $data['name']; }
        if (isset($data['price'])) { $fields[] = 'price = ?'; $values[] = $data['price']; }
        if (isset($data['category_id'])) { $fields[] = 'category_id = ?'; $values[] = $data['category_id']; }
        if (empty($fields)) {
            $this->json(['error' => 'No fields to update'], 400);
        }
        $values[] = $id;
        $sql = 'UPDATE product SET ' . implode(', ', $fields) . ' WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        if ($stmt->execute($values)) {
            $this->json(['message' => "Product {$id} updated"]);
        } else {
            $this->json(['error' => 'Update failed'], 500);
        }
    }

    public function delete($params) {
        $id = $params['id'] ?? null;
        if (!$id) {
            $this->json(['error' => 'Product ID missing'], 400);
        }
        $stmt = $this->db->prepare('DELETE FROM product WHERE id = ?');
        if ($stmt->execute([$id])) {
            $this->json(['message' => "Product {$id} deleted"]);
        } else {
            $this->json(['error' => 'Delete failed'], 500);
        }
    }
}
