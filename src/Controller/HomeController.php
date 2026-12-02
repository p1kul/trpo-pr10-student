<?php
namespace App\Controller;

use App\Core\Data;
use App\Core\View;

final class HomeController
{
    public function index(): void
    {
        $pages = Data::json(dirname(__DIR__, 2) . '/data/pages.json');
        $home = $pages['home'] ?? $pages['main'] ?? $pages;
        if (isset($pages['pages']) && is_array($pages['pages'])) {
            $home = $pages['pages']['home'] ?? $pages['pages'][0] ?? $home;
        }
        if (!is_array($home)) {
            $home = [];
        }
        $features = $home['benefits'] ?? $home['features'] ?? $home['advantages'] ?? [];
        if (!is_array($features)) {
            $features = [];
        }
        View::render('home', [
            'title' => Data::value($home, ['shop_name', 'store_name', 'title', 'name'], 'Главная'),
            'description' => Data::value($home, ['description', 'subtitle', 'intro']),
            'features' => $features,
            'hasDataset' => $pages !== [],
        ]);
    }
}
