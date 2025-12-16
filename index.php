<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/BaseController.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$router = new Router();

// Public routes
$router->get('/', 'HomeController', 'index');
$router->get('/home', 'HomeController', 'index');
$router->get('/shop', 'ProductController', 'shop');
$router->get('/shop/page/{page}', 'ProductController', 'shop');
$router->get('/product/detail/{id}', 'ProductController', 'detail');

// Page routes
$router->get('/categories', 'PageController', 'categories');
$router->get('/about', 'PageController', 'about');
$router->get('/contact', 'PageController', 'contact');
$router->get('/news/{slug}', 'PageController', 'newsDetail');
$router->get('/news', 'PageController', 'news');

// Auth routes
$router->get('/auth/login', 'AuthController', 'login');
$router->post('/auth/login', 'AuthController', 'login');
$router->get('/auth/register', 'AuthController', 'register');
$router->post('/auth/register', 'AuthController', 'register');
$router->get('/auth/logout', 'AuthController', 'logout');

// Cart routes
$router->get('/cart', 'CartController', 'index');
$router->post('/cart/add', 'CartController', 'add');
$router->post('/cart/update', 'CartController', 'update');
$router->post('/cart/remove', 'CartController', 'remove');
$router->get('/cart/count', 'CartController', 'count');

// Review routes
$router->post('/review/create', 'ReviewController', 'create');
$router->post('/review/delete/{id}', 'ReviewController', 'delete');

// Order routes
$router->get('/order/checkout', 'OrderController', 'checkout');
$router->post('/order/checkout', 'OrderController', 'checkout');
$router->get('/order/success/{id}', 'OrderController', 'success');
$router->get('/order/history', 'OrderController', 'history');
$router->get('/order/history/page/{page}', 'OrderController', 'history');
$router->get('/order/detail/{id}', 'OrderController', 'detail');
$router->post('/order/confirm-received/{id}', 'OrderController', 'confirmReceived');
$router->get('/order/review/{id}', 'OrderController', 'review');

// Admin routes
$router->get('/admin/dashboard', 'AdminController', 'dashboard');

// Admin Products
$router->get('/admin/products', 'AdminProductController', 'index');
$router->get('/admin/products/page/{page}', 'AdminProductController', 'index');
$router->get('/admin/products/create', 'AdminProductController', 'create');
$router->post('/admin/products/create', 'AdminProductController', 'create');
$router->get('/admin/products/edit/{id}', 'AdminProductController', 'edit');
$router->post('/admin/products/edit/{id}', 'AdminProductController', 'edit');
$router->get('/admin/products/detail/{id}', 'AdminProductController', 'detail');
$router->post('/admin/products/delete/{id}', 'AdminProductController', 'delete');
$router->post('/admin/products/delete-image/{id}', 'AdminProductController', 'deleteImage');

// Admin Orders
$router->get('/admin/orders', 'AdminOrderController', 'index');
$router->get('/admin/orders/page/{page}', 'AdminOrderController', 'index');
$router->get('/admin/orders/detail/{id}', 'AdminOrderController', 'detail');
$router->post('/admin/orders/update-status', 'AdminOrderController', 'updateStatus');

// Admin Users
$router->get('/admin/users', 'AdminUserController', 'index');
$router->get('/admin/users/page/{page}', 'AdminUserController', 'index');
$router->post('/admin/users/update-role', 'AdminUserController', 'updateRole');
$router->post('/admin/users/delete/{id}', 'AdminUserController', 'delete');

// Admin News
$router->get('/admin/news', 'AdminNewsController', 'index');
$router->get('/admin/news/page/{page}', 'AdminNewsController', 'index');
$router->get('/admin/news/create', 'AdminNewsController', 'create');
$router->post('/admin/news/create', 'AdminNewsController', 'create');
$router->get('/admin/news/detail/{id}', 'AdminNewsController', 'detail');
$router->get('/admin/news/edit/{id}', 'AdminNewsController', 'edit');
$router->post('/admin/news/edit/{id}', 'AdminNewsController', 'edit');
$router->post('/admin/news/delete/{id}', 'AdminNewsController', 'delete');

// Admin Revenue
$router->get('/admin/revenue', 'AdminRevenueController', 'index');

$router->dispatch();
