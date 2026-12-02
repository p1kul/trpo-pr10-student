# Практическая работа №9 — корзина MVC-магазина

Продолжение работы №8. Добавлены `CartService`, `CartController`, POST-действия добавления, изменения и удаления, session, сумма, счётчик товаров и flash-сообщения. PHP, HTML, CSS.

Запуск:

```bash
php -S localhost:8000 -t public public/router.php
```

Проверить: `/catalog` → «В корзину» → `/cart` → изменение количества → удаление → пустая корзина. Изменения выполняются только POST, после них redirect. В `$_SESSION['cart']` хранятся только пары ID → количество; расчёт суммы находится в `src/Service/CartService.php`.

Поместить исходные `products.json`, `categories.json`, `cart_scenarios.json` в `data/` (а также данные работы №7). Архив dataset **ещё не приложен**, поэтому сценарии преподавателя не сверены. Проверка файла сценариев: `php tests/cart_scenarios.php`.
