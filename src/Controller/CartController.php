<?php
namespace App\Controller;

use App\Core\View;
use App\Service\CartService;

final class CartController
{
    public function __construct(private CartService $cart)
    {
    }

    public function index(): void
    {
        View::render('cart/index', [
            'title' => 'Корзина',
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
        ]);
    }

    private function save(string $message): void
    {
        $_SESSION['cart'] = $this->cart->items();
        $_SESSION['flash'] = $message;
        header('Location: /cart', true, 303);
        exit;
    }

    private function id(): string
    {
        return is_string($_POST['product_id'] ?? null) ? trim($_POST['product_id']) : '';
    }

    private function quantity(): int
    {
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $quantity === false ? 0 : $quantity;
    }

    public function add(): void
    {
        $ok = $this->cart->add($this->id(), $this->quantity());
        $this->save($ok ? 'Товар добавлен в корзину.' : 'Не удалось добавить товар. Проверьте ID и количество.');
    }

    public function update(): void
    {
        $ok = $this->cart->update($this->id(), $this->quantity());
        $this->save($ok ? 'Количество изменено.' : 'Не удалось изменить количество.');
    }

    public function remove(): void
    {
        $ok = $this->cart->remove($this->id());
        $this->save($ok ? 'Товар удалён.' : 'Товар не найден в корзине.');
    }
}
