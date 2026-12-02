<?php
namespace App\Model;

final class Order
{
    public function __construct(
        public string $number,
        public string $name,
        public string $email,
        public string $address,
        public string $deliveryId,
        public array $items,
        public float $total,
        public string $createdAt,
        public float $deliveryPrice = 0
    ) {
    }

    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'name' => $this->name,
            'email' => $this->email,
            'address' => $this->address,
            'delivery_id' => $this->deliveryId,
            'items' => $this->items,
            'total' => $this->total,
            'delivery_price' => $this->deliveryPrice,
            'created_at' => $this->createdAt,
        ];
    }
}
