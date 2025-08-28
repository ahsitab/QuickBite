<?php
// Application constants
define('APP_NAME', 'QuickBite');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/Quickbite/backend/');

// User types
define('USER_TYPE_ADMIN', 'admin');
define('USER_TYPE_RESTAURANT', 'restaurant');
define('USER_TYPE_DELIVERY', 'delivery');
define('USER_TYPE_USER', 'user');

// Order statuses
define('ORDER_STATUS_PENDING', 'pending');
define('ORDER_STATUS_CONFIRMED', 'confirmed');
define('ORDER_STATUS_PREPARING', 'preparing');
define('ORDER_STATUS_READY', 'ready');
define('ORDER_STATUS_PICKED_UP', 'picked-up');
define('ORDER_STATUS_DELIVERED', 'delivered');
define('ORDER_STATUS_CANCELLED', 'cancelled');

// Notification types
define('NOTIFICATION_TYPE_ORDER', 'order');
define('NOTIFICATION_TYPE_SYSTEM', 'system');
define('NOTIFICATION_TYPE_PROMOTION', 'promotion');

// File upload paths
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// JWT Secret (for token-based authentication)
define('JWT_SECRET', 'quickbite_secret_key_2025');
define('JWT_ALGORITHM', 'HS256');

// Response codes
define('HTTP_OK', 200);
define('HTTP_CREATED', 201);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);
define('HTTP_NOT_FOUND', 404);
define('HTTP_INTERNAL_ERROR', 500);
?>
