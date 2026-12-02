<?php
require dirname(__DIR__) . '/src/autoload.php';

use App\Core\Data;
use App\Repository\DeliveryRepository;
use App\Validation\OrderValidator;

$root = dirname(__DIR__) . '/data/';
$delivery = new DeliveryRepository($root . 'delivery_methods.json');
$validator = new OrderValidator($delivery);
$cases = Data::json($root . 'order_cases.json');
$cases[] = ['case' => 'unknown_delivery', 'input' => ['name' => 'Иван', 'email' => 'i@example.com', 'delivery' => 'unknown'], 'valid' => false];
$cases[] = ['case' => 'courier_without_address', 'input' => ['name' => 'Иван', 'email' => 'i@example.com', 'delivery' => 'courier'], 'valid' => false];
$cases[] = ['case' => 'courier_with_address', 'input' => ['name' => 'Иван', 'email' => 'i@example.com', 'delivery' => 'courier', 'address' => 'Улица 1'], 'valid' => true];
$passed = 0;
foreach ($cases as $case) {
    $clean = $validator->clean($case['input']);
    $valid = $validator->validate($clean) === [];
    $ok = $valid === $case['valid'];
    echo ($ok ? 'OK' : 'FAIL') . ': ' . $case['case'] . "\n";
    $passed += (int) $ok;
}
echo "Результат: $passed / " . count($cases) . "\n";
exit($passed === count($cases) ? 0 : 1);
