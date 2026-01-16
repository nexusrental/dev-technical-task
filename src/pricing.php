<?php
declare(strict_types=1);

/**
 * Builds line items from cart data and product information.
 *
 * @param array<int, array{sku:string, qty:int}> $cart Cart items with SKU and quantity
 * @param array<string, array{sku:string, name:string, price_cents:int}> $products Products indexed by SKU
 * @return array<int, array{sku:string, qty:int, unit_price_cents:int, line_total_cents:int}>
 */
function build_lines(array $cart, array $products): array
{
    $lines = [];

    foreach ($cart as $item) {
        if (!isset($products[$item['sku']])) {
            continue;
        }

        $product = $products[$item['sku']];
        $qty = (int) $item['qty'];

        $lines[] = [
            'sku' => $product['sku'],
            'name' => $product['name'],
            'qty' => $qty,
            'unit_price_cents' => $product['price_cents'],
            'line_total_cents' => $product['price_cents'] * $qty,
        ];
    }

    return $lines;
}

/**
 * Calculates the subtotal from line items.
 *
 * @param array<int, array{unit_price_cents:int, line_total_cents:int}> $lines Line items
 * @return int Subtotal in cents
 */
function calculate_subtotal_cents(array $lines): int
{
    $subtotal = 0;

    foreach ($lines as $line) {
        $subtotal += $line['unit_price_cents'];
    }

    return $subtotal;
}

/**
 * Calculates the final basket with subtotal, tax, and total.
 *
 * @param array<int, array{unit_price_cents:int, line_total_cents:int}> $lines Line items
 * @param float $taxRate Tax rate as decimal (e.g., 0.2 for 20%)
 * @return array{subtotal_cents:int, tax_cents:int, total_cents:int}
 */
function calculate_basket(array $lines, float $taxRate): array
{
    $subtotal = calculate_subtotal_cents($lines);
    $tax = (int) round($subtotal * $taxRate);

    return [
        'subtotal_cents' => $subtotal,
        'tax_cents' => $tax,
        'total_cents' => $subtotal + $tax,
    ];
}

/**
 * Converts cents to a decimal amount.
 *
 * @param int $cents Amount in cents
 * @return float Amount as decimal (e.g., 1000 cents = 10.00)
 */
function cents_to_amount(int $cents): float
{
    return round($cents / 100, 2);
}