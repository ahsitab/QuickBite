<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class Notification {
    private $db;
    private $table = 'notifications';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new notification
    public function create($data) {
        $requiredFields = ['user_id', 'type', 'message'];
        validateRequiredFields($data, $requiredFields);

        // Check if user exists
        $userModel = new User();
        if (!$userModel->exists($data['user_id'])) {
            throw new Exception('User not found');
        }

        // Validate notification type
        $validTypes = [NOTIFICATION_TYPE_ORDER, NOTIFICATION_TYPE_SYSTEM, NOTIFICATION_TYPE_PROMOTION];
        if (!in_array($data['type'], $validTypes)) {
            throw new Exception('Invalid notification type');
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (user_id, type, message, is_read) 
            VALUES (:user_id, :type, :message, :is_read)
        ");

        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':type' => $data['type'],
            ':message' => $data['message'],
            ':is_read' => $data['is_read'] ?? false
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    // Find notification by ID
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT n.*, u.username as user_username 
            FROM {$this->table} n 
            LEFT JOIN users u ON n.user_id = u.id 
            WHERE n.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get all notifications
    public function getAll() {
        $stmt = $this->db->prepare("
            SELECT n.*, u.username as user_username 
            FROM {$this->table} n 
            LEFT JOIN users u ON n.user_id = u.id 
            ORDER BY n.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get notifications by user
    public function getByUser($userId, $unreadOnly = false) {
        $sql = "
            SELECT n.*, u.username as user_username 
            FROM {$this->table} n 
            LEFT JOIN users u ON n.user_id = u.id 
            WHERE n.user_id = :user_id
        ";
        
        if ($unreadOnly) {
            $sql .= " AND n.is_read = false";
        }
        
        $sql .= " ORDER BY n.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get notifications by type
    public function getByType($type, $unreadOnly = false) {
        $validTypes = [NOTIFICATION_TYPE_ORDER, NOTIFICATION_TYPE_SYSTEM, NOTIFICATION_TYPE_PROMOTION];
        if (!in_array($type, $validTypes)) {
            throw new Exception('Invalid notification type');
        }

        $sql = "
            SELECT n.*, u.username as user_username 
            FROM {$this->table} n 
            LEFT JOIN users u ON n.user_id = u.id 
            WHERE n.type = :type
        ";
        
        if ($unreadOnly) {
            $sql .= " AND n.is_read = false";
        }
        
        $sql .= " ORDER BY n.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':type' => $type]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mark notification as read
    public function markAsRead($id) {
        $notification = $this->findById($id);
        if (!$notification) {
            throw new Exception('Notification not found');
        }

        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET is_read = true 
            WHERE id = :id
        ");

        return $stmt->execute([':id' => $id]);
    }

    // Mark all notifications as read for user
    public function markAllAsRead($userId) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET is_read = true 
            WHERE user_id = :user_id AND is_read = false
        ");

        return $stmt->execute([':user_id' => $userId]);
    }

    // Get unread count for user
    public function getUnreadCount($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM {$this->table} 
            WHERE user_id = :user_id AND is_read = false
        ");
        $stmt->execute([':user_id' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    // Delete notification
    public function delete($id) {
        $notification = $this->findById($id);
        if (!$notification) {
            throw new Exception('Notification not found');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Delete all notifications for user
    public function deleteAllForUser($userId) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE user_id = :user_id");
        return $stmt->execute([':user_id' => $userId]);
    }

    // Create order notification
    public function createOrderNotification($userId, $orderId, $status) {
        $messages = [
            ORDER_STATUS_PENDING => 'Your order #' . $orderId . ' has been received and is pending confirmation.',
            ORDER_STATUS_CONFIRMED => 'Your order #' . $orderId . ' has been confirmed by the restaurant.',
            ORDER_STATUS_PREPARING => 'Your order #' . $orderId . ' is being prepared.',
            ORDER_STATUS_READY => 'Your order #' . $orderId . ' is ready for pickup/delivery.',
            ORDER_STATUS_PICKED_UP => 'Your order #' . $orderId . ' has been picked up for delivery.',
            ORDER_STATUS_DELIVERED => 'Your order #' . $orderId . ' has been delivered. Enjoy your meal!',
            ORDER_STATUS_CANCELLED => 'Your order #' . $orderId . ' has been cancelled.'
        ];

        if (!isset($messages[$status])) {
            throw new Exception('Invalid order status for notification');
        }

        return $this->create([
            'user_id' => $userId,
            'type' => NOTIFICATION_TYPE_ORDER,
            'message' => $messages[$status]
        ]);
    }

    // Create system notification
    public function createSystemNotification($userId, $message) {
        return $this->create([
            'user_id' => $userId,
            'type' => NOTIFICATION_TYPE_SYSTEM,
            'message' => $message
        ]);
    }

    // Create promotion notification
    public function createPromotionNotification($userId, $message) {
        return $this->create([
            'user_id' => $userId,
            'type' => NOTIFICATION_TYPE_PROMOTION,
            'message' => $message
        ]);
    }

    // Check if notification exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
