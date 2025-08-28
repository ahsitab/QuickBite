<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/User.php';

class RestaurantController {
    private $restaurantModel;
    private $userModel;

    public function __construct() {
        $this->restaurantModel = new Restaurant();
        $this->userModel = new User();
    }

    // Get all restaurants
    public function getAll() {
        try {
            $restaurants = $this->restaurantModel->getAll();
            sendSuccess(['restaurants' => $restaurants]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get restaurant by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Restaurant ID required');
            }

            $restaurant = $this->restaurantModel->findById($input['id']);
            if (!$restaurant) {
                sendError('Restaurant not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['restaurant' => $restaurant]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Create restaurant
    public function create() {
        global $input;

        try {
            $requiredFields = ['name', 'address', 'phone', 'owner_id'];
            validateRequiredFields($input, $requiredFields);

            // Check if owner exists and is a restaurant user
            $owner = $this->userModel->findById($input['owner_id']);
            if (!$owner || $owner['user_type'] !== USER_TYPE_RESTAURANT) {
                sendError('Invalid restaurant owner', HTTP_BAD_REQUEST);
            }

            $restaurant = $this->restaurantModel->create($input);
            sendSuccess(['restaurant' => $restaurant], 'Restaurant created successfully', HTTP_CREATED);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Update restaurant
    public function update() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Restaurant ID required');
            }

            // Check if restaurant exists
            if (!$this->restaurantModel->exists($input['id'])) {
                sendError('Restaurant not found', HTTP_NOT_FOUND);
            }

            $restaurant = $this->restaurantModel->update($input['id'], $input);
            sendSuccess(['restaurant' => $restaurant], 'Restaurant updated successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Delete restaurant
    public function delete() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Restaurant ID required');
            }

            // Check if restaurant exists
            if (!$this->restaurantModel->exists($input['id'])) {
                sendError('Restaurant not found', HTTP_NOT_FOUND);
            }

            $this->restaurantModel->delete($input['id']);
            sendSuccess([], 'Restaurant deleted successfully');
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get restaurants by owner
    public function getByOwner() {
        global $input;

        try {
            if (!isset($input['owner_id'])) {
                sendError('Owner ID required');
            }

            $restaurants = $this->restaurantModel->getByOwner($input['owner_id']);
            sendSuccess(['restaurants' => $restaurants]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$restaurantController = new RestaurantController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $restaurantController->getById();
        } elseif (isset($input['owner_id'])) {
            $restaurantController->getByOwner();
        } else {
            $restaurantController->getAll();
        }
        break;
    case 'POST':
        $restaurantController->create();
        break;
    case 'PUT':
        $restaurantController->update();
        break;
    case 'DELETE':
        $restaurantController->delete();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
