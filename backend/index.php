<?php
// Set the base directory for includes
define('BASE_DIR', __DIR__);
require_once BASE_DIR . '/includes/headers.php';

// Simple routing based on request URI
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = '/Quickbite/backend/';

// Debug: Log the request URI and base path
error_log("Request URI: " . $requestUri);
error_log("Base Path: " . $basePath);

// Remove base path from request URI
$path = str_replace($basePath, '', $requestUri);
$path = explode('?', $path)[0]; // Remove query string

// Debug: Log the extracted path
error_log("Extracted Path: " . $path);

// Route to appropriate controller
switch ($path) {
    case 'auth':
        require_once BASE_DIR . '/controllers/AuthController.php';
        break;
    case 'users':
        require_once BASE_DIR . '/controllers/UserController.php';
        break;
    case 'restaurants':
        require_once BASE_DIR . '/controllers/RestaurantController.php';
        break;
    case 'menu':
        require_once BASE_DIR . '/controllers/MenuController.php';
        break;
    case 'orders':
        require_once BASE_DIR . '/controllers/OrderController.php';
        break;
    case 'reviews':
        require_once BASE_DIR . '/controllers/ReviewController.php';
        break;
    case 'notifications':
        require_once BASE_DIR . '/controllers/NotificationController.php';
        break;
    case 'init':
        // Database initialization endpoint
        if ($method === 'POST') {
            require_once BASE_DIR . '/init_database.php';
            sendSuccess([], 'Database initialized successfully');
        } else {
            sendError('Method not allowed', HTTP_BAD_REQUEST);
        }
        break;
    default:
        sendError('Endpoint not found', HTTP_NOT_FOUND);
}
?>
