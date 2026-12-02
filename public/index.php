<?php
require dirname(__DIR__) . '/src/autoload.php';
session_start();

use App\Core\Data;
use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\PageController;
use App\Controller\CartController;
use App\Repository\ProductRepository;
use App\Service\CartService;

$router = new Router(fn () => View::render('404', ['title' => 'Страница не найдена'], 404));
$repository = new ProductRepository(dirname(__DIR__) . '/data/products.json', dirname(__DIR__) . '/data/categories.json');
$cart = new CartService($repository, $_SESSION['cart'] ?? []);
$catalog = new CatalogController($repository);
$cartController = new CartController($cart);
$home = new HomeController();
$other = new PageController();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
View::setCommon(['cartCount' => $cart->count(), 'flash' => $flash]);

$router->add('GET', '/', [$home, 'index']);
$router->add('GET', '/catalog', [$catalog, 'index']);
$router->add('GET', '/catalog/{id}', [$catalog, 'show']);
$router->add('GET', '/product/{id}', [$catalog, 'show']);
$router->add('GET', '/cart', [$cartController, 'index']);
$router->add('POST', '/cart/add', [$cartController, 'add']);
$router->add('POST', '/cart/update', [$cartController, 'update']);
$router->add('POST', '/cart/remove', [$cartController, 'remove']);

foreach (Data::csv(dirname(__DIR__) . '/data/routes.csv') as $route) {
    $path = Data::value($route, ['path', 'route', 'url', 'uri']);
    if ($path === '' || in_array($path, ['/', '/catalog', '/cart', '/cart/add', '/cart/update', '/cart/remove'], true) || $path[0] !== '/') {
        continue;
    }
    $router->add('GET', $path, fn () => $other->show($path));
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', is_string($path) ? $path : '/');
