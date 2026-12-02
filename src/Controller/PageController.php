<?php
namespace App\Controller;

use App\Core\Data;
use App\Core\View;

final class PageController
{
    public function show(string $path): void
    {
        $pages = Data::json(dirname(__DIR__, 2) . '/data/pages.json');
        $page = $pages[ltrim($path, '/')] ?? null;
        if (isset($pages['pages']) && is_array($pages['pages'])) {
            foreach ($pages['pages'] as $candidate) {
                if (is_array($candidate) && ($candidate['path'] ?? $candidate['url'] ?? null) === $path) {
                    $page = $candidate;
                    break;
                }
            }
        }
        if (!is_array($page)) {
            View::render('404', ['title' => 'Страница не найдена'], 404);
            return;
        }
        View::render('page', [
            'title' => Data::value($page, ['title', 'name'], 'Информация'),
            'description' => Data::value($page, ['description', 'content', 'text']),
        ]);
    }
}
