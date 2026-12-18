<?php

declare(strict_types=1);

function sanitizeSlug(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/[^\p{L}\p{N}]+/u', '-', $text) ?? '';
    $text = trim($text, '-');

    return $text !== '' ? mb_substr($text, 0, 30, 'UTF-8') : 'product';
}

function getRandomFileName(string $uploadDir, string $extension = '', string $prefix = 'watch'): string
{
    $uploadDir = rtrim($uploadDir, '/\\');
    $prefix = sanitizeSlug($prefix);
    $datePart = date('Ymd_His');

    do {
        $randomPart = bin2hex(random_bytes(3));
        $fileName = "{$prefix}_{$datePart}_{$randomPart}{$extension}";
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
    } while (file_exists($fullPath));

    return $fileName;
}

function loadProducts(string $storageFile): array
{
    if (!file_exists($storageFile)) {
        return [];
    }

    $raw = file_get_contents($storageFile);
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function saveProducts(string $storageFile, array $products): bool
{
    $json = json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    return file_put_contents($storageFile, $json) !== false;
}