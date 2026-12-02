<?php use App\Core\View; ?>
<h1><?= View::e($product->name) ?></h1>
<p>Стоимость: <?= View::e($product->formattedPrice()) ?></p>
<?php if ($product->stock !== null): ?><p>На складе: <?= (int) $product->stock ?></p><?php endif; ?>
<?php if ($product->description !== ''): ?><p><?= View::e($product->description) ?></p><?php endif; ?>
<form method="post" action="/cart/add">
    <input type="hidden" name="product_id" value="<?= View::e($product->id) ?>">
    <label for="quantity">Количество</label>
    <input id="quantity" type="number" min="1" name="quantity" value="1" required>
    <button type="submit">Добавить в корзину</button>
</form>
<p><a href="/catalog">Назад в каталог</a></p>
