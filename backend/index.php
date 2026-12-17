<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, Authentication, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

date_default_timezone_set('Europe/Sarajevo');

require_once __DIR__ . '/services/AppException.php';
require_once __DIR__ . '/services/Logger.php';
require_once __DIR__ . '/services/BaseService.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/DashboardService.php';
require_once __DIR__ . '/services/CategoryService.php';
require_once __DIR__ . '/services/ProductService.php';
require_once __DIR__ . '/services/ReservationService.php';
require_once __DIR__ . '/services/OrderService.php';
require_once __DIR__ . '/services/OrderItemService.php';
require_once __DIR__ . '/services/ReviewService.php';
require_once __DIR__ . '/services/LocationService.php';

Flight::register('authService', 'AuthService');
Flight::register('dashboardService', 'DashboardService');
Flight::register('userService', 'UserService');
Flight::register('categoryService', 'CategoryService');
Flight::register('productService', 'ProductService');
Flight::register('reservationService', 'ReservationService');
Flight::register('orderService', 'OrderService');
Flight::register('orderItemService', 'OrderItemService');
Flight::register('reviewService', 'ReviewService');
Flight::register('locationService', 'LocationService');

require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/middleware/RequestLogMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';

// Global middleware: every request is logged, every error becomes JSON
Flight::before('start', [new RequestLogMiddleware(), 'before']);
$errorMiddleware = new ErrorMiddleware();
Flight::map('error', [$errorMiddleware, 'handle']);
Flight::map('notFound', [$errorMiddleware, 'notFound']);

require_once __DIR__ . '/routes/helpers.php';

Flight::route('GET /', function () {
    Flight::redirect('/public/v1/docs/');
});

// Public routes. In the category, product and review files only GET is public,
// the other routes add AuthMiddleware (and RoleMiddleware) themselves.
require_once __DIR__ . '/routes/auth_routes.php';
require_once __DIR__ . '/routes/category_routes.php';
require_once __DIR__ . '/routes/product_routes.php';
require_once __DIR__ . '/routes/review_routes.php';
require_once __DIR__ . '/routes/location_routes.php';

// Protected routes: AuthMiddleware runs before EVERY route in this group
Flight::group('', function () {
    require_once __DIR__ . '/routes/dashboard_routes.php';
    require_once __DIR__ . '/routes/user_routes.php';
    require_once __DIR__ . '/routes/reservation_routes.php';
    require_once __DIR__ . '/routes/order_routes.php';
    require_once __DIR__ . '/routes/order_item_routes.php';
}, [new AuthMiddleware()]);

Flight::start();
