<?php
require dirname(__DIR__) . '/src/autoload.php';
$file = dirname(__DIR__) . '/data/order_cases.json';
if (!is_file($file)) {
    fwrite(STDERR, "Нет data/order_cases.json — оригинальный dataset не приложен.\n");
    exit(1);
}
$data = App\Core\Data::json($file);
echo 'Файл сценариев загружен, записей верхнего уровня: ' . count($data) . PHP_EOL;
echo "Проверьте пустую форму, неверный email, неизвестную доставку и успешный заказ.\n";
