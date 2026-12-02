<?php
namespace App\Repository;

use App\Core\Data;
use App\Model\Category;
use App\Model\Product;

final class ProductRepository
{
    public function __construct(private string $productsFile, private string $categoriesFile)
    {
    }

    private function rows(string $file, array $keys): array
    {
        $data = Data::json($file);
        foreach ($keys as $key) {
            if (isset($data[$key]) && is_array($data[$key])) {
                return $data[$key];
            }
        }
        return array_is_list($data) ? $data : [];
    }

    public function all(): array
    {
        $products = [];
        foreach ($this->rows($this->productsFile, ['products', 'items', 'data']) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = Data::value($row, ['id', 'product_id']);
            $name = Data::value($row, ['name', 'title']);
            if ($id === '' || $name === '') {
                continue;
            }
            $price = $row['price'] ?? 0;
            if (!is_numeric($price) || (float) $price < 0) {
                continue;
            }
            $category = $row['category_id'] ?? $row['categoryId'] ?? $row['category'] ?? '';
            if (is_array($category)) {
                $category = $category['id'] ?? '';
            }
            $products[] = new Product(
                $id,
                $name,
                (float) $price,
                is_scalar($category) ? (string) $category : '',
                Data::value($row, ['description', 'sku', 'details']),
                isset($row['stock']) && is_numeric($row['stock']) ? (int) $row['stock'] : null
            );
        }
        return $products;
    }

    public function categories(): array
    {
        $categories = [];
        foreach ($this->rows($this->categoriesFile, ['categories', 'items', 'data']) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $id = Data::value($row, ['id', 'category_id']);
            $name = Data::value($row, ['name', 'title']);
            if ($id !== '' && $name !== '') {
                $categories[] = new Category($id, $name);
            }
        }
        // Если в products.json нет category_id (набор №9), фильтр не нужен.
        $ids = array_unique(array_filter(array_map(fn (Product $item) => $item->categoryId, $this->all())));
        return array_values(array_filter($categories, fn (Category $item) => in_array($item->id, $ids, true)));
    }

    public function find(string $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }
        return null;
    }

    public function filter(string $category, string $sort): array
    {
        $products = array_values(array_filter(
            $this->all(),
            fn (Product $product) => $category === '' || $product->categoryId === $category
        ));
        if ($sort === 'price_asc' || $sort === 'price') {
            usort($products, fn (Product $a, Product $b) => $a->price <=> $b->price);
        } elseif ($sort === 'price_desc') {
            usort($products, fn (Product $a, Product $b) => $b->price <=> $a->price);
        } elseif ($sort === 'name') {
            usort($products, fn (Product $a, Product $b) => strcmp($a->name, $b->name));
        }
        return $products;
    }
}
