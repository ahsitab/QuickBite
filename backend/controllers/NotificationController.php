<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/User.php';

class NotificationController {
    private $notificationModel;
    private $userModel;

    public function __construct() {
        $this->notificationModel = new Notification();
        $this->userModel = new User();
    }

    // Get all notifications
    public function getAll() {
        try {
            $notifications = $this->notificationModel->getAll();
            sendSuccess(['notifications' => $notifications]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get notification by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Notification ID required');
            }

            $notification = $this->notificationModel->findById($input['id']);
            if (!$notification) {
                sendError('Notification not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['notification' => $notification]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Create notification
    public function create() {
        global $input;

        try {
            $requiredFields = ['user_id', 'type', 'message'];
            validateRequiredFields($input, $requiredFields);

            // Check if user exists
            if (!$this->userModel->exists($input['user_id'])) {
                sendError('Invalid user ID', HTTP_BAD_REQUEST);
            }

            $notification = $this->notificationModel->create($input);
            sendSuccess(['notification' => $notification], 'Notification created successfully', HTTP_CREATED);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Delete notification
    public function delete() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Notification ID required');
            }

            // Check if notification exists
            if (!$this->notificationModel->exists($input['id'])) {
                sendError('Notification not found', HTTP_NOT_FOUND);
            }

            $this->notificationModel->delete($input['id']);
            sendSuccess([], 'Notification deleted successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$notificationController = new NotificationController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $notificationController->getById();
        } else {
            $notificationController->getAll();
        }
        break;
    case 'POST':
        $notificationController->create();
        break;
    case 'DELETE':
        $notificationController->delete();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
