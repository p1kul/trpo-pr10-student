<?php
require dirname(__DIR__) . '/src/autoload.php';
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

use App\Core\Data;
use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\PageController;
use App\Controller\ErrorController;
use App\Controller\CartController;
use App\Controller\CheckoutController;
use App\Repository\ProductRepository;
use App\Repository\DeliveryRepository;
use App\Repository\OrderRepository;
use App\Service\CartService;
use App\Validation\OrderValidator;

$errorController = new ErrorController();
$router = new Router([$errorController, 'notFound']);
$repository = new ProductRepository(dirname(__DIR__) . '/data/products.json', dirname(__DIR__) . '/data/categories.json');
$cart = new CartService($repository, $_SESSION['cart'] ?? []);
$catalog = new CatalogController($repository);
$cartController = new CartController($cart);
$delivery = new DeliveryRepository(dirname(__DIR__) . '/data/delivery_methods.json');
$checkout = new CheckoutController(
    $cart,
    $delivery,
    new OrderRepository(dirname(__DIR__) . '/data/orders.json', dirname(__DIR__) . '/data/orders_seed.json'),
    new OrderValidator($delivery)
);
$home = new HomeController();
$other = new PageController();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
View::setCommon(['cartCount' => $cart->count(), 'flash' => $flash]);

// routes.csv задаёт маршруты работы №7, включая страницу /missing (404).
$actions = [
    'HomeController:index' => [$home, 'index'],
    'CatalogController:index' => [$catalog, 'index'],
    'HomeController:about' => [$home, 'about'],
    'ErrorController:notFound' => [$errorController, 'notFound'],
];
foreach (Data::csv(dirname(__DIR__) . '/data/routes.csv') as $route) {
    $key = Data::value($route, ['controller']) . ':' . Data::value($route, ['action']);
    $method = Data::value($route, ['method']);
    $url = Data::value($route, ['path']);
    if (isset($actions[$key]) && in_array($method, ['GET', 'POST'], true) && str_starts_with($url, '/')) {
        $router->add($method, $url, $actions[$key]);
    }
}
// Дополнительные маршруты следующих практических работ.
$router->add('GET', '/catalog/{id}', [$catalog, 'show']);
$router->add('GET', '/product/{id}', [$catalog, 'show']);
$router->add('GET', '/cart', [$cartController, 'index']);
$router->add('POST', '/cart/add', [$cartController, 'add']);
$router->add('POST', '/cart/update', [$cartController, 'update']);
$router->add('POST', '/cart/remove', [$cartController, 'remove']);
$router->add('GET', '/checkout', [$checkout, 'form']);
$router->add('POST', '/checkout', [$checkout, 'submit']);
$router->add('GET', '/checkout/success', [$checkout, 'success']);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', is_string($path) ? $path : '/');
