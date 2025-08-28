<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class Review {
    private $db;
    private $table = 'reviews';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new review
    public function create($data) {
        $requiredFields = ['restaurant_id', 'user_id', 'rating'];
        validateRequiredFields($data, $requiredFields);

        // Check if restaurant and user exist
        $restaurantModel = new Restaurant();
        $userModel = new User();
        
        if (!$restaurantModel->exists($data['restaurant_id'])) {
            throw new Exception('Restaurant not found');
        }
        
        if (!$userModel->exists($data['user_id'])) {
            throw new Exception('User not found');
        }

        // Check if user has already reviewed this restaurant
        $existingReview = $this->getUserReviewForRestaurant($data['user_id'], $data['restaurant_id']);
        if ($existingReview) {
            throw new Exception('You have already reviewed this restaurant');
        }

        // Validate rating
        if ($data['rating'] < 1 || $data['rating'] > 5) {
            throw new Exception('Rating must be between 1 and 5');
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (restaurant_id, user_id, rating, comment) 
            VALUES (:restaurant_id, :user_id, :rating, :comment)
        ");

        $stmt->execute([
            ':restaurant_id' => $data['restaurant_id'],
            ':user_id' => $data['user_id'],
            ':rating' => $data['rating'],
            ':comment' => $data['comment'] ?? null
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    // Find review by ID
    public function findById($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as user_username, res.name as restaurant_name 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.user_id = u.id 
            LEFT JOIN restaurants res ON r.restaurant_id = res.id 
            WHERE r.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get all reviews
    public function getAll() {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as user_username, res.name as restaurant_name 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.user_id = u.id 
            LEFT JOIN restaurants res ON r.restaurant_id = res.id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get reviews by restaurant
    public function getByRestaurant($restaurantId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as user_username, res.name as restaurant_name 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.user_id = u.id 
            LEFT JOIN restaurants res ON r.restaurant_id = res.id 
            WHERE r.restaurant_id = :restaurant_id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get reviews by user
    public function getByUser($userId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as user_username, res.name as restaurant_name 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.user_id = u.id 
            LEFT JOIN restaurants res ON r.restaurant_id = res.id 
            WHERE r.user_id = :user_id 
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get user's review for a specific restaurant
    public function getUserReviewForRestaurant($userId, $restaurantId) {
        $stmt = $this->db->prepare("
            SELECT r.*, u.username as user_username, res.name as restaurant_name 
            FROM {$this->table} r 
            LEFT JOIN users u ON r.user_id = u.id 
            LEFT JOIN restaurants res ON r.restaurant_id = res.id 
            WHERE r.user_id = :user_id AND r.restaurant_id = :restaurant_id
        ");
        $stmt->execute([
            ':user_id' => $userId,
            ':restaurant_id' => $restaurantId
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update review
    public function update($id, $data) {
        $review = $this->findById($id);
        if (!$review) {
            throw new Exception('Review not found');
        }

        $updates = [];
        $params = [':id' => $id];

        if (isset($data['rating'])) {
            if ($data['rating'] < 1 || $data['rating'] > 5) {
                throw new Exception('Rating must be between 1 and 5');
            }
            $updates[] = 'rating = :rating';
            $params[':rating'] = $data['rating'];
        }

        if (isset($data['comment'])) {
            $updates[] = 'comment = :comment';
            $params[':comment'] = $data['comment'];
        }

        if (empty($updates)) {
            return $review; // No changes
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->findById($id);
    }

    // Delete review
    public function delete($id) {
        $review = $this->findById($id);
        if (!$review) {
            throw new Exception('Review not found');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Get average rating for restaurant
    public function getAverageRating($restaurantId) {
        $stmt = $this->db->prepare("
            SELECT COALESCE(AVG(rating), 0) as average_rating, COUNT(*) as total_reviews 
            FROM {$this->table} 
            WHERE restaurant_id = :restaurant_id
        ");
        $stmt->execute([':restaurant_id' => $restaurantId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get review statistics
    public function getStats($restaurantId = null) {
        $stats = [
            'total_reviews' => 0,
            'average_rating' => 0,
            'rating_distribution' => [
                1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0
            ]
        ];

        $where = '';
        $params = [];

        if ($restaurantId) {
            $where = 'WHERE restaurant_id = :restaurant_id';
            $params[':restaurant_id'] = $restaurantId;
        }

        // Total reviews and average rating
        $sql = "SELECT COUNT(*) as total_reviews, COALESCE(AVG(rating), 0) as average_rating FROM {$this->table} {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            $stats['total_reviews'] = (int)$result['total_reviews'];
            $stats['average_rating'] = round((float)$result['average_rating'], 1);
        }

        // Rating distribution
        for ($rating = 1; $rating <= 5; $rating++) {
            $sql = "SELECT COUNT(*) FROM {$this->table} {$where} AND rating = :rating";
            $stmt = $this->db->prepare($sql);
            
            if ($restaurantId) {
                $stmt->execute([':restaurant_id' => $restaurantId, ':rating' => $rating]);
            } else {
                $stmt->execute([':rating' => $rating]);
            }
            
            $stats['rating_distribution'][$rating] = (int)$stmt->fetchColumn();
        }

        return $stats;
    }

    // Check if review exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
