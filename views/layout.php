<?php use App\Core\View; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title ?? 'Магазин') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header>
    <div class="container top">
        <a class="brand" href="/">
            <?php if (is_file(dirname(__DIR__) . '/public/assets/shop-logo.svg')): ?>
                <img src="/assets/shop-logo.svg" width="36" height="36" alt="Логотип">
            <?php endif; ?>
            Интернет-магазин
        </a>
        <nav>
            <a href="/">Главная</a>
            <a href="/catalog">Каталог</a>
            <a href="/cart">Корзина (<?= (int) ($cartCount ?? 0) ?>)</a>
        </nav>
    </div>
</header>
<main class="container">
    <?php if (!empty($flash)): ?><p class="notice"><?= View::e($flash) ?></p><?php endif; ?>
    <?= $content ?>
</main>
<footer><div class="container">Учебный проект ТРПО</div></footer>
</body>
</html>
