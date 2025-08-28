<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../config/constants.php';

class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = getDB();
    }

    // Create new user
    public function create($data) {
        $requiredFields = ['username', 'password', 'user_type'];
        validateRequiredFields($data, $requiredFields);

        // Check if username already exists
        if ($this->findByUsername($data['username'])) {
            throw new Exception('Username already exists');
        }

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (username, password, user_type) 
            VALUES (:username, :password, :user_type)
        ");

        $stmt->execute([
            ':username' => $data['username'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':user_type' => $data['user_type']
        ]);

        return $this->findById($this->db->lastInsertId());
    }

    // Find user by ID
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Find user by username
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = :username");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get all users
    public function getAll() {
        $stmt = $this->db->prepare("SELECT id, username, user_type, created_at FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update user
    public function update($id, $data) {
        $user = $this->findById($id);
        if (!$user) {
            throw new Exception('User not found');
        }

        $updates = [];
        $params = [':id' => $id];

        if (isset($data['username'])) {
            // Check if new username is different and already exists
            if ($data['username'] !== $user['username'] && $this->findByUsername($data['username'])) {
                throw new Exception('Username already exists');
            }
            $updates[] = 'username = :username';
            $params[':username'] = $data['username'];
        }

        if (isset($data['password'])) {
            $updates[] = 'password = :password';
            $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (isset($data['user_type'])) {
            $updates[] = 'user_type = :user_type';
            $params[':user_type'] = $data['user_type'];
        }

        if (empty($updates)) {
            return $user; // No changes
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $this->findById($id);
    }

    // Delete user
    public function delete($id) {
        $user = $this->findById($id);
        if (!$user) {
            throw new Exception('User not found');
        }

        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Verify user credentials
    public function verifyCredentials($username, $password) {
        $user = $this->findByUsername($username);
        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password']);
    }

    // Get user by type
    public function getByType($userType) {
        $stmt = $this->db->prepare("
            SELECT id, username, user_type, created_at 
            FROM {$this->table} 
            WHERE user_type = :user_type
        ");
        $stmt->execute([':user_type' => $userType]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Check if user exists
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>
