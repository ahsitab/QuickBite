<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../models/Notification.php';

class OrderController {
    private $orderModel;
    private $userModel;
    private $restaurantModel;
    private $menuModel;
    private $notificationModel;

    public function __construct() {
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->restaurantModel = new Restaurant();
        $this->menuModel = new MenuItem();
        $this->notificationModel = new Notification();
    }

    // Get all orders
    public function getAll() {
        try {
            $orders = $this->orderModel->getAll();
            sendSuccess(['orders' => $orders]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get order by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Order ID required');
            }

            $order = $this->orderModel->findById($input['id']);
            if (!$order) {
                sendError('Order not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['order' => $order]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Create order
    public function create() {
        global $input;

        try {
            $requiredFields = ['user_id', 'restaurant_id', 'items'];
            validateRequiredFields($input, $requiredFields);

            // Check if user exists
            if (!$this->userModel->exists($input['user_id'])) {
                sendError('Invalid user ID', HTTP_BAD_REQUEST);
            }

            // Check if restaurant exists
            if (!$this->restaurantModel->exists($input['restaurant_id'])) {
                sendError('Invalid restaurant ID', HTTP_BAD_REQUEST);
            }

            // Validate menu items
            if (!is_array($input['items']) || empty($input['items'])) {
                sendError('Order must contain at least one item', HTTP_BAD_REQUEST);
            }

            foreach ($input['items'] as $item) {
                if (!isset($item['menu_item_id']) || !isset($item['quantity'])) {
                    sendError('Each item must have menu_item_id and quantity', HTTP_BAD_REQUEST);
                }
                if (!$this->menuModel->exists($item['menu_item_id'])) {
                    sendError('Invalid menu item ID: ' . $item['menu_item_id'], HTTP_BAD_REQUEST);
                }
            }

            $order = $this->orderModel->create($input);
            
            // Send notification to restaurant
            $this->notificationModel->createOrderNotification(
                $input['restaurant_id'], 
                $order['id'], 
                ORDER_STATUS_PENDING
            );

            sendSuccess(['order' => $order], 'Order created successfully', HTTP_CREATED);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Update order status
    public function updateStatus() {
        global $input;

        try {
            $requiredFields = ['id', 'status'];
            validateRequiredFields($input, $requiredFields);

            // Check if order exists
            if (!$this->orderModel->exists($input['id'])) {
                sendError('Order not found', HTTP_NOT_FOUND);
            }

            // Validate status
            $validStatuses = [
                ORDER_STATUS_PENDING, ORDER_STATUS_CONFIRMED, ORDER_STATUS_PREPARING,
                ORDER_STATUS_READY, ORDER_STATUS_PICKED_UP, ORDER_STATUS_DELIVERED, ORDER_STATUS_CANCELLED
            ];
            
            if (!in_array($input['status'], $validStatuses)) {
                sendError('Invalid order status', HTTP_BAD_REQUEST);
            }

            $order = $this->orderModel->updateStatus($input['id'], $input['status']);
            
            // Send notification to user
            $this->notificationModel->createOrderNotification(
                $order['user_id'], 
                $order['id'], 
                $input['status']
            );

            sendSuccess(['order' => $order], 'Order status updated successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Delete order
    public function delete() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Order ID required');
            }

            // Check if order exists
            if (!$this->orderModel->exists($input['id'])) {
                sendError('Order not found', HTTP_NOT_FOUND);
            }

            $this->orderModel->delete($input['id']);
            sendSuccess([], 'Order deleted successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get orders by user
    public function getByUser() {
        global $input;

        try {
            if (!isset($input['user_id'])) {
                sendError('User ID required');
            }

            $orders = $this->orderModel->getByUser($input['user_id']);
            sendSuccess(['orders' => $orders]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get orders by restaurant
    public function getByRestaurant() {
        global $input;

        try {
            if (!isset($input['restaurant_id'])) {
                sendError('Restaurant ID required');
            }

            $orders = $this->orderModel->getByRestaurant($input['restaurant_id']);
            sendSuccess(['orders' => $orders]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get orders by status
    public function getByStatus() {
        global $input;

        try {
            if (!isset($input['status'])) {
                sendError('Status required');
            }

            $orders = $this->orderModel->getByStatus($input['status']);
            sendSuccess(['orders' => $orders]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$orderController = new OrderController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $orderController->getById();
        } elseif (isset($input['user_id'])) {
            $orderController->getByUser();
        } elseif (isset($input['restaurant_id'])) {
            $orderController->getByRestaurant();
        } elseif (isset($input['status'])) {
            $orderController->getByStatus();
        } else {
            $orderController->getAll();
        }
        break;
    case 'POST':
        $orderController->create();
        break;
    case 'PUT':
        if (isset($input['status'])) {
            $orderController->updateStatus();
        } else {
            sendError('Status parameter required for update');
        }
        break;
    case 'DELETE':
        $orderController->delete();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
