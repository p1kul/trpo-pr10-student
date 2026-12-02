<?php use App\Core\View; ?>
<h1>Оформление заказа</h1>
<?php if ($emptyCart): ?><p class="notice">Корзина пуста. <a href="/catalog">Добавьте товар</a>.</p><?php endif; ?>
<?php if ($methods === []): ?><p class="notice">Добавьте оригинальный data/delivery_methods.json из dataset преподавателя.</p><?php endif; ?>
<?php if (isset($errors['form'])): ?><p class="error"><?= View::e($errors['form']) ?></p><?php endif; ?>
<p>Стоимость товаров: <strong><?= View::e(number_format($total, 2, ',', ' ')) ?> ₽</strong></p>
<form method="post" action="/checkout" novalidate>
    <input type="hidden" name="csrf" value="<?= View::e($csrf) ?>">
    <label for="name">Имя</label>
    <input id="name" name="name" value="<?= View::e($old['name'] ?? '') ?>" maxlength="120">
    <?php if (isset($errors['name'])): ?><div class="error"><?= View::e($errors['name']) ?></div><?php endif; ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= View::e($old['email'] ?? '') ?>">
    <?php if (isset($errors['email'])): ?><div class="error"><?= View::e($errors['email']) ?></div><?php endif; ?>
    <label for="address">Адрес (для курьерской доставки)</label>
    <textarea id="address" name="address" rows="3"><?= View::e($old['address'] ?? '') ?></textarea>
    <?php if (isset($errors['address'])): ?><div class="error"><?= View::e($errors['address']) ?></div><?php endif; ?>
    <label for="delivery">Способ доставки</label>
    <select id="delivery" name="delivery">
        <option value="">Выберите способ доставки</option>
        <?php foreach ($methods as $method): ?>
            <option value="<?= View::e($method['id']) ?>" <?= ($old['delivery'] ?? '') === $method['id'] ? 'selected' : '' ?>><?= View::e($method['name']) ?> — <?= View::e(number_format($method['price'], 0, ',', ' ')) ?> ₽</option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['delivery'])): ?><div class="error"><?= View::e($errors['delivery']) ?></div><?php endif; ?>
    <p><button type="submit" <?= $emptyCart || $methods === [] ? 'disabled' : '' ?>>Подтвердить заказ</button></p>
</form>
