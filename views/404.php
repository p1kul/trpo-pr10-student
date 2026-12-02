<?php use App\Core\View; ?>
<h1><?= (int) http_response_code() ?></h1>
<p><?= View::e($message ?? 'Запрошенная страница не найдена.') ?></p>
<p><a href="/">Вернуться на главную</a></p>
