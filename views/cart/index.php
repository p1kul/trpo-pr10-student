<?php use App\Core\View; ?>
<h1>Корзина</h1>
<?php if ($lines === []): ?>
    <p>Корзина пуста.</p>
    <p><a href="/catalog">Перейти в каталог</a></p>
<?php else: ?>
    <table>
        <thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($lines as $line): ?>
                <tr>
                    <td><?= View::e($line['product']->name) ?></td>
                    <td><?= View::e($line['product']->formattedPrice()) ?></td>
                    <td>
                        <form method="post" action="/cart/update">
                            <input type="hidden" name="product_id" value="<?= View::e($line['product']->id) ?>">
                            <input name="quantity" type="number" min="1" value="<?= (int) $line['quantity'] ?>" required style="width:75px">
                            <button type="submit">Изменить</button>
                        </form>
                    </td>
                    <td><?= View::e(number_format($line['subtotal'], 2, ',', ' ')) ?> ₽</td>
                    <td>
                        <form method="post" action="/cart/remove">
                            <input type="hidden" name="product_id" value="<?= View::e($line['product']->id) ?>">
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><strong>Итого: <?= View::e(number_format($total, 2, ',', ' ')) ?> ₽</strong></p>
    <p><a href="/checkout">Оформить заказ</a></p>
<?php endif; ?>
