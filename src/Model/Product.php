<?php
namespace App\Model;

final class Product
{
    public function __construct(
        public string $id,
        public string $name,
        public float $price,
        public string $categoryId,
        public string $description,
        public ?int $stock = null
    ) {
    }

    public function formattedPrice(): string
    {
        return number_format($this->price, 2, ',', ' ') . ' ₽';
    }
}
