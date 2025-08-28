<?php
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Restaurant.php';

class ReviewController {
    private $reviewModel;
    private $userModel;
    private $restaurantModel;

    public function __construct() {
        $this->reviewModel = new Review();
        $this->userModel = new User();
        $this->restaurantModel = new Restaurant();
    }

    // Get all reviews
    public function getAll() {
        try {
            $reviews = $this->reviewModel->getAll();
            sendSuccess(['reviews' => $reviews]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Get review by ID
    public function getById() {
        global $input;

        try {
            if (!isset($input['id'])) {
                sendError('Review ID required');
            }

            $review = $this->reviewModel->findById($input['id']);
            if (!$review) {
                sendError('Review not found', HTTP_NOT_FOUND);
            }

            sendSuccess(['review' => $review]);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }

    // Create review
    public function create() {
        global $input;

        try {
            $requiredFields = ['restaurant_id', 'user_id', 'rating'];
            validateRequiredFields($input, $requiredFields);

            // Check if restaurant exists
            if (!$this->restaurantModel->exists($input['restaurant_id'])) {
                sendError('Invalid restaurant ID', HTTP_BAD_REQUEST);
            }

            // Check if user exists
            if (!$this->userModel->exists($input['user_id'])) {
                sendError('Invalid user ID', HTTP_BAD_REQUEST);
            }

            // Validate rating
            if ($input['rating'] < 1 || $input['rating'] > 5) {
                sendError('Rating must be between 1 and 5', HTTP_BAD_REQUEST);
            }

            $review = $this->reviewModel->create($input);
            sendSuccess(['review' => $review], 'Review created successfully', HTTP_CREATED);
        } catch (Exception $e) {
            sendError($e->getMessage());
        }
    }
}

// Handle requests
$reviewController = new ReviewController();

switch ($method) {
    case 'GET':
        if (isset($input['id'])) {
            $reviewController->getById();
        } else {
            $reviewController->getAll();
        }
        break;
    case 'POST':
        $reviewController->create();
        break;
    default:
        sendError('Method not allowed', HTTP_BAD_REQUEST);
}
?>
