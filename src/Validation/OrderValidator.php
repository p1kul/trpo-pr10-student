<?php
namespace App\Validation;

use App\Repository\DeliveryRepository;

final class OrderValidator
{
    public function __construct(private DeliveryRepository $delivery)
    {
    }

    public function clean(array $input): array
    {
        $result = [];
        foreach (['name', 'email', 'address', 'delivery'] as $key) {
            $result[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }
        return $result;
    }

    public function validate(array $input): array
    {
        $errors = [];
        if ($input['name'] === '') {
            $errors['name'] = 'Укажите имя.';
        } elseif (strlen($input['name']) > 120) {
            $errors['name'] = 'Слишком длинное имя.';
        }
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите правильный email.';
        }
        if ($input['address'] === '' && $input['delivery'] !== 'pickup') {
            $errors['address'] = 'Укажите адрес для курьерской доставки.';
        }
        if ($this->delivery->find($input['delivery']) === null) {
            $errors['delivery'] = 'Выберите способ доставки из списка.';
        }
        return $errors;
    }
}
