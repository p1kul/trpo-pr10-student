<?php use App\Core\View; ?>
<h1><?= View::e($title) ?></h1>
<?php if (!$hasDataset): ?>
    <p class="notice">Добавьте оригинальный файл data/pages.json из dataset преподавателя.</p>
<?php endif; ?>
<?php if ($description !== ''): ?><p><?= View::e($description) ?></p><?php endif; ?>
<?php if ($features !== []): ?>
    <h2>Преимущества</h2>
    <ul>
        <?php foreach ($features as $feature): ?>
            <li><?= View::e(is_array($feature) ? ($feature['title'] ?? $feature['name'] ?? '') : $feature) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p><a href="/catalog">Перейти в каталог</a></p>
