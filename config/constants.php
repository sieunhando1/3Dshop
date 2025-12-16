<?php
// Application constants
define('BASE_URL', 'http://localhost/3Dshop/');
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('UPLOAD_URL', BASE_URL . 'public/uploads/');

// Separate directories for models and images
define('MODEL_DIR', UPLOAD_DIR . 'models/');
define('MODEL_URL', UPLOAD_URL . 'models/');
define('IMAGE_DIR', UPLOAD_DIR . 'images/');
define('IMAGE_URL', UPLOAD_URL . 'images/');

// Allowed file types for upload
define('ALLOWED_MODEL_TYPES', ['glb', 'gltf']);
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Order statuses
define('ORDER_PENDING', 'pending');
define('ORDER_PROCESSING', 'processing');
define('ORDER_COMPLETED', 'completed');
define('ORDER_CANCELLED', 'cancelled');

// User roles
define('ROLE_USER', 'user');
define('ROLE_ADMIN', 'admin');

// Bank account information for QR payment
define('BANK_NAME', 'TP Bank');
define('BANK_ACCOUNT_NUMBER', '00000641646');
define('BANK_ACCOUNT_HOLDER', 'Phạm Nguyễn Đình Ân');
define('BANK_BRANCH', 'Chi nhánh Quảng Nam');
?>

