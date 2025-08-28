<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../models/Restaurant.php';

class MenuController {
    private $menuModel;
    private $restaurantModel;

    public function __construct() {
        $this->menuModel = new MenuItem();
        $this->restaurantModel = new Restaurant();
    }

    // Get all menu items
    public function getAll() {
        try {
            $menuItems = $this->menuModel->getAll();
            sendSuccess(['menuItems' => $menuItems]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get menu item by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Menu item ID required');
            }

            $menuItem = $this->menuModel->findById($input['id']);
            if (!$menuItem) {
                sendError('Menu item not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['menuItem' => $menuItem]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Create menu item
    public function create() {
        global $input;

        try {
            $requiredFields = ['restaurant_id', 'name', 'price'];
            validateRequiredFields($input, $requiredFields);

            // Check if restaurant exists
            if (!$this->restaurantModel->exists($input['restaurant_id'])) {
                sendError('Invalid restaurant ID', HTTP_BAD_REQUEST);
            }

            $menuItem = $this->menuModel->create($input);
            sendSuccess(['menuItem' => $menuItem], 'Menu item created successfully', HTTP_CREATED);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Update menu item
    public function update() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Menu item ID required');
            }

            // Check if menu item exists
            if (!$this->menuModel->exists($input['id'])) {
                sendError('Menu item not found', HTTP_NOT_FOUND);
            }

            $menuItem = $this->menuModel->update($input['id'], $input);
            sendSuccess(['menuItem' => $menuItem], 'Menu item updated successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Delete menu item
    public function delete() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Menu item ID required');
            }

            // Check if menu item exists
            if (!$this->menuModel->exists($input['id'])) {
                sendError('Menu item not found', HTTP_NOT_FOUND);
            }

            $this->menuModel->delete($input['id']);
            sendSuccess([], 'Menu item deleted successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get menu items by restaurant
    public function getByRestaurant() {
        global $input;

        try {
            if (!isset($input['restaurant_id'])) {
                sendError('Restaurant ID required');
            }

            $menuItems = $this->menuModel->getByRestaurant($input['restaurant_id']);
            sendSuccess(['menuItems' => $menuItems]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$menuController = new MenuController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $menuController->getById();
        } elseif (isset($input['restaurant_id'])) {
            $menuController->getByRestaurant();
        } else {
            $menuController->getAll();
        }
        break;
    case 'POST':
        $menuController->create();
        break;
    case 'PUT':
        $menuController->update();
        break;
    case 'DELETE':
        $menuController->delete();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
