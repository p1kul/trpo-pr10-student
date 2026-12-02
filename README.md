# Практическая работа №10 — оформление заказа MVC-магазина

Продолжение №9, отдельный репозиторий. PHP, HTML, CSS. Добавлены форма заказа, проверка ввода, варианты доставки из `delivery_methods.json`, сохранение заказа в JSON и подтверждение. При самовывозе адрес не требуется, для курьера нужен адрес.

Запуск: `php -S localhost:8000 -t public public/router.php`.
Проверить: `/catalog` → добавить товар → `/cart` → `/checkout` → заполнить форму → подтвердить заказ. Заказ сохраняется в `data/orders.json` (локальный файл не добавляется в Git).

Проверки: `php tests/cart_scenarios.php` и `php tests/order_cases.php`.

Последовательность: GET /checkout → CheckoutController → форма → POST /checkout → OrderValidator → OrderRepository → очистка session-корзины → redirect /checkout/success. View отображает данные, а не сохраняет их. Для checkout действует CSRF-токен.
