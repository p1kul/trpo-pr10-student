<?php
namespace App\Service;

use App\Repository\ProductRepository;

final class CartService
{
    private array $items = [];

    public function __construct(private ProductRepository $products, array $saved = [])
    {
        foreach ($saved as $id => $quantity) {
            if (is_scalar($id) && is_int($quantity) && $quantity > 0) {
                $this->items[(string) $id] = $quantity;
            }
        }
    }

    public function add(string $id, int $quantity): bool
    {
        if ($quantity < 1 || $this->products->find($id) === null) {
            return false;
        }
        $this->items[$id] = ($this->items[$id] ?? 0) + $quantity;
        return true;
    }

    public function update(string $id, int $quantity): bool
    {
        if ($quantity < 1 || $this->products->find($id) === null || !isset($this->items[$id])) {
            return false;
        }
        $this->items[$id] = $quantity;
        return true;
    }

    public function remove(string $id): bool
    {
        if (!isset($this->items[$id])) {
            return false;
        }
        unset($this->items[$id]);
        return true;
    }

    public function lines(): array
    {
        $lines = [];
        foreach ($this->items as $id => $quantity) {
            $product = $this->products->find((string) $id);
            if ($product !== null) {
                $lines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
            }
        }
        return $lines;
    }

    public function total(): float
    {
        $total = 0;
        foreach ($this->lines() as $line) {
            $total += $line['subtotal'];
        }
        return $total;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }

    public function items(): array
    {
        return $this->items;
    }
}
