<?php
declare(strict_types=1);

/**
 * Fetches products by their SKUs.
 *
 * @param PDO $pdo Database connection
 * @param array<string> $skus Array of SKU strings
 * @return array<string, array{sku:string, name:string, price_cents:int}> Products indexed by SKU
 */
function fetch_products_by_sku(PDO $pdo, array $skus): array
{
    if (!$skus) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($skus), '?'));
    $stmt = $pdo->prepare(
        "SELECT sku, name, price_cents FROM products WHERE sku IN ($placeholders)"
    );
    $stmt->execute($skus);

    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), null, 'sku');
}

/**
 * Fetches all products from the database.
 *
 * @param PDO $pdo Database connection
 * @return array<int, array{sku:string, name:string, price_cents:int}> All products
 */
function fetch_all_products(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT sku, name, price_cents FROM products ORDER BY sku");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}