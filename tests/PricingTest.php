<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class PricingTest extends TestCase
{
    public function test_subtotal_and_tax(): void
    {
        $products = fetch_all_products(db());
        $productsBySku = array_column($products, null, 'sku');

        $lines = build_lines([
            ['sku' => 'A', 'qty' => 2],
            ['sku' => 'B', 'qty' => 1],
        ], $productsBySku);

        $basket = calculate_basket($lines, 0.2);

        $this->assertSame(2500, $basket['subtotal_cents']);
        $this->assertSame(500,  $basket['tax_cents']);
        $this->assertSame(3000, $basket['total_cents']);
    }
}