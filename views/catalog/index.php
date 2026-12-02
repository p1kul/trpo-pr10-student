<?php use App\Core\View; ?>
<h1>Каталог</h1>
<form method="get" action="/catalog" class="filters">
    <?php if ($categories !== []): ?>
    <label for="category">Категория</label>
    <select name="category" id="category">
        <option value="">Все</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= View::e($category->id) ?>" <?= $selectedCategory === $category->id ? 'selected' : '' ?>><?= View::e($category->name) ?></option>
        <?php endforeach; ?>
    </select>
    <?php endif; ?>
    <label for="sort">Сортировка</label>
    <select name="sort" id="sort">
        <option value="">По умолчанию</option>
        <option value="price_asc" <?= in_array($selectedSort, ['price_asc', 'price'], true) ? 'selected' : '' ?>>Сначала дешёвые</option>
        <option value="price_desc" <?= $selectedSort === 'price_desc' ? 'selected' : '' ?>>Сначала дорогие</option>
        <option value="name" <?= $selectedSort === 'name' ? 'selected' : '' ?>>По названию</option>
    </select>
    <button type="submit">Применить</button>
</form>
<?php if (!$hasDataset): ?><p class="notice">Добавьте оригинальные products.json и categories.json из dataset преподавателя.</p><?php endif; ?>
<?php if ($products === []): ?>
    <p>Товары не найдены.</p>
<?php else: ?>
    <div class="cards">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <h2><a href="/catalog/<?= rawurlencode($product->id) ?>"><?= View::e($product->name) ?></a></h2>
            <p><?= View::e($product->formattedPrice()) ?></p>
            <form method="post" action="/cart/add">
                <input type="hidden" name="product_id" value="<?= View::e($product->id) ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit">В корзину</button>
            </form>
        </article>
    <?php endforeach; ?>
    </div>
<?php endif; ?>
