<?php use App\Core\View; ?>
<h1>Заказ оформлен</h1>
<p>Номер заказа: <strong><?= View::e($order['number'] ?? '') ?></strong></p>
<p>Стоимость: <?= View::e(number_format((float) ($order['total'] ?? 0), 2, ',', ' ')) ?> ₽</p>
<p>Доставка: <?= View::e($order['delivery'] ?? '') ?></p>
<p><a href="/catalog">Вернуться в каталог</a></p>
