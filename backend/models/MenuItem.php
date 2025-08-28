<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class MenuItem {
    private $db;
    private $table = 'menu_items';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new menu item
    public function create($data) {
        $requiredFields = ['restaurant_id', 'name', 'price'];
        validateRequiredFields($data, $requiredFields);

        // Check if restaurant exists
        $restaurantModel = new Restaurant();
        if (!$restaurantModel->exists($data['restaurant_id'])) {
            throw new Exception('Restaurant not found');
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (restaurant_id, name, description, price, image) 
            VALUES (:restaurant_id, :name, :description, :price, :image)
        ");

        $stmt->execute([
            ':restaurant_id' => $data['restaurant_id'],
            ':name' => $data['name'],
            ':description' => $data['description'] ?? null,
            ':price' => $data['price'],
            ':image' => $data['image'] ?? null
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    // Find menu item by ID
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT m.*, r.name as restaurant_name 
            FROM {$this->table} m 
            LEFT JOIN restaurants r ON m.restaurant_id = r.id 
            WHERE m.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get all menu items
    public function getAll() {
        $stmt = $this->db->prepare("
            SELECT m.*, r.name as restaurant_name 
            FROM {$this->table} m 
            LEFT JOIN restaurants r ON m.restaurant_id = r.id
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get menu items by restaurant
    public function getByRestaurant($restaurantId) {
        $stmt = $this->db->prepare("
            SELECT m.*, r.name as restaurant_name 
            FROM {$this->table} m 
            LEFT JOIN restaurants r ON m.restaurant_id = r.id 
            WHERE m.restaurant_id = :restaurant_id
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update menu item
    public function update($id, $data) {
        $menuItem = $this->findById($id);
        if (!$menuItem) {
            throw new Exception('Menu item not found');
        }

        $updates = [];
        $params = [':id' => $id];

        if (isset($data['name'])) {
            $updates[] = 'name = :name';
            $params[':name'] = $data['name'];
        }

        if (isset($data['description'])) {
            $updates[] = 'description = :description';
            $params[':description'] = $data['description'];
        }

        if (isset($data['price'])) {
            $updates[] = 'price = :price';
            $params[':price'] = $data['price'];
        }

        if (isset($data['image'])) {
            $updates[] = 'image = :image';
            $params[':image'] = $data['image'];
        }

        if (empty($updates)) {
            return $menuItem; // No changes
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->findById($id);
    }

    // Delete menu item
    public function delete($id) {
        $menuItem = $this->findById($id);
        if (!$menuItem) {
            throw new Exception('Menu item not found');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Check if menu item exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
