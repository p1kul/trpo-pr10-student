<?php
require dirname(__DIR__) . '/src/autoload.php';

use App\Core\Data;
use App\Repository\ProductRepository;
use App\Service\CartService;

$root = dirname(__DIR__) . '/data/';
$repository = new ProductRepository($root . 'products.json', $root . 'categories.json');
$cases = Data::json($root . 'cart_scenarios.json');
$passed = 0;
foreach ($cases as $number => $case) {
    $cart = new CartService($repository);
    $ok = true;
    foreach ($case['steps'] as $step) {
        $part = explode(':', $step);
        $action = $part[0] ?? '';
        $id = $part[1] ?? '';
        if ($action === 'add') $ok = $cart->add($id, 1) && $ok;
        if ($action === 'remove') $ok = $cart->remove($id) && $ok;
        if ($action === 'set') $ok = $cart->update($id, (int) ($part[2] ?? 0)) && $ok;
    }
    $actual = $cart->items();
    $expected = $case['expected'];
    ksort($actual);
    ksort($expected);
    $ok = $ok && $actual == $expected;
    $sum = 0;
    foreach ($actual as $id => $qty) $sum += $repository->find((string) $id)->price * $qty;
    $ok = $ok && $cart->total() === (float) $sum;
    echo ($ok ? 'OK' : 'FAIL') . ': сценарий ' . ($number + 1) . ', сумма ' . $cart->total() . " ₽\n";
    $passed += (int) $ok;
}
echo "Результат: $passed / " . count($cases) . "\n";
exit($passed === count($cases) && count($cases) > 0 ? 0 : 1);
