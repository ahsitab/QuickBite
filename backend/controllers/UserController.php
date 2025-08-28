<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Get all users
    public function getAll() {
        error_log("getAll() method called"); // Debug statement
        try {
            $users = $this->userModel->getAll();
            sendSuccess(['users' => $users]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get user by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('User ID required');
            }

            $user = $this->userModel->findById($input['id']);
            if (!$user) {
                sendError('User not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['user' => $user]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Update user
    public function update() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('User ID required');
            }

            // Check if user exists
            if (!$this->userModel->exists($input['id'])) {
                sendError('User not found', HTTP_NOT_FOUND);
            }

            $user = $this->userModel->update($input['id'], $input);
            sendSuccess(['user' => $user], 'User updated successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Delete user
    public function delete() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('User ID required');
            }

            // Check if user exists
            if (!$this->userModel->exists($input['id'])) {
                sendError('User not found', HTTP_NOT_FOUND);
            }

            $this->userModel->delete($input['id']);
            sendSuccess([], 'User deleted successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get users by type
    public function getByType() {
        global $input;

        try {
            if (!isset($input['type'])) {
                sendError('User type required');
            }

            $users = $this->userModel->getByType($input['type']);
            sendSuccess(['users' => $users]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$userController = new UserController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $userController->getById();
        } elseif (isset($input['type'])) {
            $userController->getByType();
        } else {
            $userController->getAll();
        }
        break;
    case 'PUT':
        $userController->update();
        break;
    case 'DELETE':
        $userController->delete();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
