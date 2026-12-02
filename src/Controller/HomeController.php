<?php
namespace App\Controller;

use App\Core\Data;
use App\Core\View;

final class HomeController
{
    public function index(): void
    {
        $page = Data::json(dirname(__DIR__, 2) . '/data/pages.json');
        View::render('home', [
            'title' => Data::value($page, ['store_name'], 'Учебный магазин'),
            'description' => Data::value($page, ['tagline']),
            'features' => is_array($page['benefits'] ?? null) ? $page['benefits'] : [],
            'hasDataset' => $page !== [],
        ]);
    }

    public function about(): void
    {
        $page = Data::json(dirname(__DIR__, 2) . '/data/pages.json');
        View::render('page', [
            'title' => 'О магазине',
            'description' => Data::value($page, ['store_name'], 'Учебный магазин') . ' — ' . Data::value($page, ['tagline']),
        ]);
    }
}
