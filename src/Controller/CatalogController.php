<?php
namespace App\Controller;

use App\Core\View;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function index(): void
    {
        $category = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
        $sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : '';
        View::render('catalog/index', [
            'title' => 'Каталог',
            'products' => $this->products->filter($category, $sort),
            'categories' => $this->products->categories(),
            'selectedCategory' => $category,
            'selectedSort' => $sort,
            'hasDataset' => is_file(dirname(__DIR__, 2) . '/data/products.json'),
        ]);
    }

    public function show(string $id): void
    {
        $product = $this->products->find($id);
        if ($product === null) {
            View::render('404', ['title' => 'Товар не найден'], 404);
            return;
        }
        View::render('catalog/show', ['title' => $product->name, 'product' => $product]);
    }
}
