<?php
namespace App\Repository;

use App\Core\Data;
use App\Model\Order;
use RuntimeException;

final class OrderRepository
{
    public function __construct(private string $file, private string $seedFile)
    {
    }

    public function save(Order $order): void
    {
        $handle = fopen($this->file, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Не удалось открыть хранилище заказов.');
        }
        if (!flock($handle, LOCK_EX)) {
            fclose($handle);
            throw new RuntimeException('Не удалось заблокировать хранилище заказов.');
        }
        try {
            rewind($handle);
            $raw = stream_get_contents($handle);
            $existing = is_string($raw) && trim($raw) !== '' ? json_decode($raw, true) : Data::json($this->seedFile);
            if (!is_array($existing)) {
                throw new RuntimeException('Неверный формат хранилища заказов.');
            }
            $orders = $existing['orders'] ?? $existing;
            if (!is_array($orders) || !array_is_list($orders)) {
                throw new RuntimeException('Ожидался список заказов.');
            }
            $orders[] = $order->toArray();
            $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) {
                throw new RuntimeException('Не удалось сохранить заказ.');
            }
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
