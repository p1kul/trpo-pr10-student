<?php
namespace App\Controller;

use App\Core\View;

final class ErrorController
{
    public function notFound(): void
    {
        View::render('404', ['title' => 'Страница не найдена'], 404);
    }
}
