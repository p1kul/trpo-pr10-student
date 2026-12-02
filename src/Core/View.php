<?php
namespace App\Core;

final class View
{
    private static array $common = [];

    public static function setCommon(array $data): void
    {
        self::$common = $data;
    }

    public static function e(mixed $value): string
    {
        return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
    }

    public static function render(string $name, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        $data = array_merge(self::$common, $data);
        extract($data, EXTR_SKIP);
        ob_start();
        require dirname(__DIR__, 2) . '/views/' . $name . '.php';
        $content = ob_get_clean();
        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
