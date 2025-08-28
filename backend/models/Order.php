<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class Order {
    private $db;
    private $table = 'orders';
    private $orderItemsTable = 'order_items';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new order
    public function create($data) {
        $requiredFields = ['user_id', 'restaurant_id', 'items'];
        validateRequiredFields($data, $requiredFields);

        // Check if user and restaurant exist
        $userModel = new User();
        $restaurantModel = new Restaurant();
        
        if (!$userModel->exists($data['user_id'])) {
            throw new Exception('User not found');
        }
        
        if (!$restaurantModel->exists($data['restaurant_id'])) {
            throw new Exception('Restaurant not found');
        }

        // Calculate total and validate items
        $total = 0;
        $menuItemModel = new MenuItem();
        
        foreach ($data['items'] as $item) {
            $menuItem = $menuItemModel->findById($item['menu_item_id']);
            if (!$menuItem) {
                throw new Exception('Menu item not found: ' . $item['menu_item_id']);
            }
            $total += $menuItem['price'] * $item['quantity'];
        }

        // Start transaction
        $this->db->beginTransaction();

        try {
            // Create order
            $stmt = $this->db->prepare("
                INSERT INTO {$this->table} (user_id, restaurant_id, total, status) 
                VALUES (:user_id, :restaurant_id, :total, :status)
            ");

            $stmt->execute([
                ':user_id' => $data['user_id'],
                ':restaurant_id' => $data['restaurant_id'],
                ':total' => $total,
                ':status' => ORDER_STATUS_PENDING
            ]);

            $orderId = $this->db->lastInsertId();

            // Create order items
            foreach ($data['items'] as $item) {
                $menuItem = $menuItemModel->findById($item['menu_item_id']);
                
                $stmt = $this->db->prepare("
                    INSERT INTO {$this->orderItemsTable} (order_id, menu_item_id, quantity, price) 
                    VALUES (:order_id, :menu_item_id, :quantity, :price)
                ");

                $stmt->execute([
                    ':order_id' => $orderId,
                    ':menu_item_id' => $item['menu_item_id'],
                    ':quantity' => $item['quantity'],
                    ':price' => $menuItem['price']
                ]);
            }

            $this->db->commit();
            return $this->findById($orderId);

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Find order by ID with items
    public function findById($id) {
        // Get order details
        $stmt = $this->db->prepare("
            SELECT o.*, u.username as customer_username, r.name as restaurant_name 
            FROM {$this->table} o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN restaurants r ON o.restaurant_id = r.id 
            WHERE o.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            return null;
        }

        // Get order items
        $order['items'] = $this->getOrderItems($id);
        
        return $order;
    }

    // Get order items
    private function getOrderItems($orderId) {
        $stmt = $this->db->prepare("
            SELECT oi.*, m.name as item_name, m.description as item_description 
            FROM {$this->orderItemsTable} oi 
            LEFT JOIN menu_items m ON oi.menu_item_id = m.id 
            WHERE oi.order_id = :order_id
        ");
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get all orders
    public function getAll() {
        $stmt = $this->db->prepare("
            SELECT o.*, u.username as customer_username, r.name as restaurant_name 
            FROM {$this->table} o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN restaurants r ON o.restaurant_id = r.id 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Add items to each order
        foreach ($orders as &$order) {
            $order['items'] = $this->getOrderItems($order['id']);
        }

        return $orders;
    }

    // Get orders by user
    public function getByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.username as customer_username, r.name as restaurant_name 
            FROM {$this->table} o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN restaurants r ON o.restaurant_id = r.id 
            WHERE o.user_id = :user_id 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            $order['items'] = $this->getOrderItems($order['id']);
        }

        return $orders;
    }

    // Get orders by restaurant
    public function getByRestaurant($restaurantId) {
        $stmt = $this->db->prepare("
            SELECT o.*, u.username as customer_username, r.name as restaurant_name 
            FROM {$this->table} o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN restaurants r ON o.restaurant_id = r.id 
            WHERE o.restaurant_id = :restaurant_id 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            $order['items'] = $this->getOrderItems($order['id']);
        }

        return $orders;
    }

    // Update order status
    public function updateStatus($id, $status) {
        $validStatuses = [
            ORDER_STATUS_PENDING, ORDER_STATUS_CONFIRMED, ORDER_STATUS_PREPARING,
            ORDER_STATUS_READY, ORDER_STATUS_PICKED_UP, ORDER_STATUS_DELIVERED,
            ORDER_STATUS_CANCELLED
        ];

        if (!in_array($status, $validStatuses)) {
            throw new Exception('Invalid order status');
        }

        $order = $this->findById($id);
        if (!$order) {
            throw new Exception('Order not found');
        }

        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET status = :status, updated_at = CURRENT_TIMESTAMP 
            WHERE id = :id
        ");

        $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);

        return $this->findById($id);
    }

    // Get orders by status
    public function getByStatus($status) {
        $validStatuses = [
            ORDER_STATUS_PENDING, ORDER_STATUS_CONFIRMED, ORDER_STATUS_PREPARING,
            ORDER_STATUS_READY, ORDER_STATUS_PICKED_UP, ORDER_STATUS_DELIVERED,
            ORDER_STATUS_CANCELLED
        ];

        if (!in_array($status, $validStatuses)) {
            throw new Exception('Invalid order status');
        }

        $stmt = $this->db->prepare("
            SELECT o.*, u.username as customer_username, r.name as restaurant_name 
            FROM {$this->table} o 
            LEFT JOIN users u ON o.user_id = u.id 
            LEFT JOIN restaurants r ON o.restaurant_id = r.id 
            WHERE o.status = :status 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([':status' => $status]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            $order['items'] = $this->getOrderItems($order['id']);
        }

        return $orders;
    }

    // Get order statistics
    public function getStats($userId = null, $restaurantId = null) {
        $stats = [
            'total_orders' => 0,
            'total_revenue' => 0,
            'pending_orders' => 0,
            'completed_orders' => 0
        ];

        $where = [];
        $params = [];

        if ($userId) {
            $where[] = 'user_id = :user_id';
            $params[':user_id'] = $userId;
        }

        if ($restaurantId) {
            $where[] = 'restaurant_id = :restaurant_id';
            $params[':restaurant_id'] = $restaurantId;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Total orders and revenue
        $sql = "SELECT COUNT(*) as total_orders, COALESCE(SUM(total), 0) as total_revenue FROM {$this->table} {$whereClause}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            $stats['total_orders'] = (int)$result['total_orders'];
            $stats['total_revenue'] = (float)$result['total_revenue'];
        }

        // Pending orders
        $sql = "SELECT COUNT(*) as pending_orders FROM {$this->table} {$whereClause} AND status IN ('pending', 'confirmed', 'preparing', 'ready')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $stats['pending_orders'] = (int)$stmt->fetchColumn();

        // Completed orders
        $sql = "SELECT COUNT(*) as completed_orders FROM {$this->table} {$whereClause} AND status = 'delivered'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $stats['completed_orders'] = (int)$stmt->fetchColumn();

        return $stats;
    }

    // Check if order exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    // Delete order
    public function delete($id) {
        // Check if order exists
        if (!$this->exists($id)) {
            throw new Exception('Order not found');
        }

        // Start transaction
        $this->db->beginTransaction();

        try {
            // Delete order items first
            $stmt = $this->db->prepare("DELETE FROM {$this->orderItemsTable} WHERE order_id = :order_id");
            $stmt->execute([':order_id' => $id]);

            // Delete order
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
?>
