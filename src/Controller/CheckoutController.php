<?php
namespace App\Controller;

use App\Core\View;
use App\Model\Order;
use App\Repository\DeliveryRepository;
use App\Repository\OrderRepository;
use App\Service\CartService;
use App\Validation\OrderValidator;

final class CheckoutController
{
    public function __construct(
        private CartService $cart,
        private DeliveryRepository $delivery,
        private OrderRepository $orders,
        private OrderValidator $validator
    ) {
    }

    private function render(array $old = [], array $errors = [], int $status = 200): void
    {
        View::render('checkout/form', [
            'title' => 'Оформление заказа',
            'methods' => $this->delivery->all(),
            'old' => $old,
            'errors' => $errors,
            'total' => $this->cart->total(),
            'emptyCart' => $this->cart->lines() === [],
            'csrf' => $_SESSION['csrf'] ?? '',
        ], $status);
    }

    public function form(): void
    {
        $this->render();
    }

    public function submit(): void
    {
        $old = $this->validator->clean($_POST);
        $errors = $this->validator->validate($old);
        $token = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            $errors['form'] = 'Сессия формы устарела. Обновите страницу.';
        }
        if ($this->cart->lines() === []) {
            $errors['form'] = 'Корзина пуста.';
        }
        if ($errors !== []) {
            $this->render($old, $errors, 422);
            return;
        }

        $lines = [];
        foreach ($this->cart->lines() as $line) {
            $lines[] = [
                'product_id' => $line['product']->id,
                'quantity' => $line['quantity'],
                'price' => $line['product']->price,
                'subtotal' => $line['subtotal'],
            ];
        }
        $number = 'ORD-' . date('Ymd-His') . '-' . random_int(100, 999);
        $method = $this->delivery->find($old['delivery']);
        $deliveryPrice = $method['price'] ?? 0;
        $total = $this->cart->total() + $deliveryPrice;
        $order = new Order($number, $old['name'], $old['email'], $old['address'], $old['delivery'], $lines, $total, date(DATE_ATOM), $deliveryPrice);
        $this->orders->save($order);

        $_SESSION['cart'] = [];
        $_SESSION['last_order'] = ['number' => $number, 'total' => $total, 'delivery' => $method['name'] ?? ''];
        header('Location: /checkout/success', true, 303);
        exit;
    }

    public function success(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if (!is_array($order)) {
            View::render('404', ['title' => 'Заказ не найден'], 404);
            return;
        }
        View::render('checkout/success', ['title' => 'Заказ оформлен', 'order' => $order]);
    }
}
