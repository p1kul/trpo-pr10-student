<?php
// Файл сценариев преподавателя читается здесь, но схему входного JSON
// необходимо сопоставить с оригиналом, когда архив dataset будет получен.
require dirname(__DIR__) . '/src/autoload.php';
$path = dirname(__DIR__) . '/data/cart_scenarios.json';
if (!is_file($path)) {
    fwrite(STDERR, "Нет data/cart_scenarios.json — оригинальный dataset не приложен.\n");
    exit(1);
}
$data = App\Core\Data::json($path);
echo 'Сценариев в файле: ' . count($data['scenarios'] ?? $data) . PHP_EOL;
echo "Сверьте действия, количество и сумму со сценарием из преподавательского dataset.\n";
