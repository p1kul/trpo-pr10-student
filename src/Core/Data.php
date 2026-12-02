<?php
namespace App\Core;

final class Data
{
    public static function json(string $file): array
    {
        if (!is_file($file) || !is_readable($file)) {
            return [];
        }
        $raw = file_get_contents($file);
        if ($raw === false) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function csv(string $file): array
    {
        if (!is_file($file) || !is_readable($file)) {
            return [];
        }
        $handle = fopen($file, 'r');
        if ($handle === false) {
            return [];
        }
        $first = fgets($handle);
        if ($first === false) {
            fclose($handle);
            return [];
        }
        rewind($handle);
        $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
        $headers = fgetcsv($handle, 0, $delimiter, '"', '');
        if (!is_array($headers)) {
            fclose($handle);
            return [];
        }
        $headers = array_map(fn ($value) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $value))), $headers);
        $rows = [];
        while (($values = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            if (count($values) !== count($headers) || $values === [null]) {
                continue;
            }
            $rows[] = array_combine($headers, $values);
        }
        fclose($handle);
        return $rows;
    }

    public static function value(array $row, array $keys, string $fallback = ''): string
    {
        foreach ($keys as $key) {
            if (isset($row[$key]) && is_scalar($row[$key])) {
                return (string) $row[$key];
            }
        }
        return $fallback;
    }
}
