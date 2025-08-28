<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // User login
    public function login() {
        global $input;

        try {
            $requiredFields = ['username', 'password'];
            validateRequiredFields($input, $requiredFields);

            $username = $input['username'];
            $password = $input['password'];

            // Verify credentials
            if (!$this->userModel->verifyCredentials($username, $password)) {
                sendError('Invalid username or password', HTTP_UNAUTHORIZED);
            }

            // Get user details
            $user = $this->userModel->findByUsername($username);
            
            // Start session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];

            sendSuccess([
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'user_type' => $user['user_type']
                ],
                'message' => 'Login successful'
            ]);

        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // User registration
    public function register() {
        global $input;

        try {
            $requiredFields = ['username', 'password', 'user_type'];
            validateRequiredFields($input, $requiredFields);

            // Validate user type
            $validTypes = [USER_TYPE_ADMIN, USER_TYPE_RESTAURANT, USER_TYPE_DELIVERY, USER_TYPE_USER];
            if (!in_array($input['user_type'], $validTypes)) {
                sendError('Invalid user type');
            }

            // Create user
            $user = $this->userModel->create($input);

            sendSuccess([
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'user_type' => $user['user_type']
                ],
                'message' => 'Registration successful'
            ], HTTP_CREATED);

        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // User logout
    public function logout() {
        // Destroy session
        session_destroy();
        
        sendSuccess([], 'Logout successful');
    }

    // Get current user
    public function getCurrentUser() {
        if (!isset($_SESSION['user_id'])) {
            sendError('Not authenticated', HTTP_UNAUTHORIZED);
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            sendError('User not found', HTTP_NOT_FOUND);
        }

        sendSuccess([
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'user_type' => $user['user_type']
            ]
        ]);
    }

    // Check authentication
    public function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            sendError('Not authenticated', HTTP_UNAUTHORIZED);
        }

        sendSuccess([
            'authenticated' => true,
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'user_type' => $_SESSION['user_type']
        ]);
    }
}

// Handle requests
$authController = new AuthController();

switch ($method) {
    case 'POST':
        if (isset($input['action'])) {
            switch ($input['action']) {
                case 'login':
                    $authController->login();
                    break;
                case 'register':
                    $authController->register();
                    break;
                case 'logout':
                    $authController->logout();
                    break;
                default:
                    sendError('Invalid action');
            }
        } else {
            sendError('Action parameter required');
        }
        break;
    case 'GET':
        if (isset($input['action'])) {
            switch ($input['action']) {
                case 'check':
                    $authController->checkAuth();
                    break;
                case 'current':
                    $authController->getCurrentUser();
                    break;
                default:
                    sendError('Invalid action');
            }
        } else {
            sendError('Action parameter required');
        }
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
