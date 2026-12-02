<?php
namespace App\Repository;

use App\Core\Data;

final class DeliveryRepository
{
    public function __construct(private string $file)
    {
    }

    public function all(): array
    {
        $data = Data::json($this->file);
        $rows = $data['delivery_methods'] ?? $data['methods'] ?? $data['items'] ?? $data;
        if (!is_array($rows)) {
            return [];
        }
        $methods = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = Data::value($row, ['id', 'code', 'method_id']);
            $name = Data::value($row, ['name', 'title', 'label']);
            if ($id !== '' && $name !== '') {
                $methods[] = ['id' => $id, 'name' => $name, 'price' => max(0, (float) ($row['price'] ?? 0))];
            }
        }
        return $methods;
    }

    public function find(string $id): ?array
    {
        foreach ($this->all() as $method) {
            if ($method['id'] === $id) {
                return $method;
            }
        }
        return null;
    }
}
