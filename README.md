# Практическая работа №10 — оформление заказа

Продолжение MVC-магазина. Созданы `CheckoutController`, `OrderValidator`, `Order`, `DeliveryRepository`, `OrderRepository` и страницы оформления и подтверждения. Есть серверная валидация, CSRF для оформления, сохранение JSON и очистка корзины.

Запуск (PHP 8.1+):

```bash
php -S localhost:8000 -t public public/router.php
```

Проверка: добавить товар → `/cart` → `/checkout` → попробовать пустые/ошибочные поля → заполнить верно → увидеть `/checkout/success`. После успеха корзина пуста. Последовательность: GET формы → POST/валидация → `OrderRepository::save` → очистка корзины → redirect 303 → GET подтверждения.

Оригинальные `order_cases.json`, `delivery_methods.json`, `orders_seed.json` положить в `data/` вместе с предыдущими datasets. **Исходные файлы ещё не предоставлены**, сценарии преподавателя не сверены. Создаваемые заказы сохраняются в `data/orders.json` (этот файл исключён из Git).
