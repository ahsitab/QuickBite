<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class Restaurant {
    private $db;
    private $table = 'restaurants';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new restaurant
    public function create($data) {
        $requiredFields = ['name', 'address', 'owner_id'];
        validateRequiredFields($data, $requiredFields);

        // Check if owner exists and is a restaurant user
        $userModel = new User();
        $owner = $userModel->findById($data['owner_id']);
        if (!$owner || $owner['user_type'] !== USER_TYPE_RESTAURANT) {
            throw new Exception('Invalid restaurant owner');
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (name, address, phone, owner_id) 
            VALUES (:name, :address, :phone, :owner_id)
        ");

        $stmt->execute([
            ':name' => $data['name'],
            ':address' => $data['address'],
            ':phone' => $data['phone'] ?? null,
            ':owner_id' => $data['owner_id']
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    // Find restaurant by ID
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as owner_username 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.owner_id = u.id 
            WHERE r.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get all restaurants
    public function getAll() {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as owner_username 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.owner_id = u.id
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get restaurants by owner
    public function getByOwner($ownerId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as owner_username 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.owner_id = u.id 
            WHERE r.owner_id = :owner_id
        ");
        $stmt->execute([':owner_id' => $ownerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update restaurant
    public function update($id, $data) {
        $restaurant = $this->findById($id);
        if (!$restaurant) {
            throw new Exception('Restaurant not found');
        }

        $updates = [];
        $params = [':id' => $id];

        if (isset($data['name'])) {
            $updates[] = 'name = :name';
            $params[':name'] = $data['name'];
        }

        if (isset($data['address'])) {
            $updates[] = 'address = :address';
            $params[':address'] = $data['address'];
        }

        if (isset($data['phone'])) {
            $updates[] = 'phone = :phone';
            $params[':phone'] = $data['phone'];
        }

        if (isset($data['owner_id'])) {
            // Validate new owner
            $userModel = new User();
            $owner = $userModel->findById($data['owner_id']);
            if (!$owner || $owner['user_type'] !== USER_TYPE_RESTAURANT) {
                throw new Exception('Invalid restaurant owner');
            }
            $updates[] = 'owner_id = :owner_id';
            $params[':owner_id'] = $data['owner_id'];
        }

        if (empty($updates)) {
            return $restaurant; // No changes
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->findById($id);
    }

    // Delete restaurant
    public function delete($id) {
        $restaurant = $this->findById($id);
        if (!$restaurant) {
            throw new Exception('Restaurant not found');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Search restaurants by name
    public function searchByName($name) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as owner_username 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.owner_id = u.id 
            WHERE r.name LIKE :name
        ");
        $stmt->execute([':name' => '%' . $name . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get restaurant statistics
    public function getStats($restaurantId) {
        $stats = [
            'total_orders' => 0,
            'total_revenue' => 0,
            'average_rating' => 0
        ];

        // Get total orders
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as total_orders, COALESCE(SUM(total), 0) as total_revenue 
            FROM orders 
            WHERE restaurant_id = :restaurant_id AND status = 'delivered'
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        $orderStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($orderStats) {
            $stats['total_orders'] = (int)$orderStats['total_orders'];
            $stats['total_revenue'] = (float)$orderStats['total_revenue'];
        }

        // Get average rating
        $stmt = $this->db->prepare("
            SELECT COALESCE(AVG(rating), 0) as average_rating 
            FROM reviews 
            WHERE restaurant_id = :restaurant_id
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        $ratingStats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($ratingStats) {
            $stats['average_rating'] = round((float)$ratingStats['average_rating'], 1);
        }

        return $stats;
    }

    // Check if restaurant exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
