<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

$pdo = db();
$products = fetch_all_products($pdo);
$defaultQtys = ['A' => 2, 'B' => 1];

$basket = null;
$lines = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $cart = [];
        foreach ($products as $product) {
            $qty = (int) ($_POST['qty_' . $product['sku']] ?? 0);
            if ($qty > 0) {
                $cart[] = ['sku' => $product['sku'], 'qty' => $qty];
            }
        }
        
        if (!empty($cart)) {
            $productsBySku = array_column($products, null, 'sku');
            $lines = build_lines($cart, $productsBySku);
            $basket = calculate_basket($lines, 0.2);
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout Task</title>
  <link rel="stylesheet" href="/style.css">
  <link rel="icon" href="/favicon.ico">
</head>
<body>

<h1>Checkout</h1>

<div class="grid">
  <div class="card">
    <form method="POST" id="checkoutForm">
      <label>Cart Items</label>
      <div class="cart-items" id="cartItems">
        <?php foreach ($products as $product) {
          $defaultQty = $defaultQtys[$product['sku']] ?? 0;
        ?>
        <div class="cart-item">
          <div class="product-info">
            <div class="product-sku"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-name">£<?= number_format(cents_to_amount((int) $product['price_cents']), 2) ?></div>
          </div>
          <input type="number" name="qty_<?= htmlspecialchars($product['sku']) ?>" placeholder="Qty" value="<?= $defaultQty ?>" min="0">
        </div>
        <?php } ?>
      </div>

      <div style="margin-top:14px;">
        <button type="submit">Calculate</button>
      </div>
    </form>
  </div>

  <div class="card">
    <label>Basket</label>
    <?php if (isset($error)): ?>
      <div style="color: #d32f2f; padding: 12px;">Error: <?= htmlspecialchars($error) ?></div>
    <?php elseif ($basket): ?>
      <div class="basket-container">
        <table class="basket-table">
          <?php foreach ($lines as $line): ?>
            <tr class="basket-row-item">
              <td><?= htmlspecialchars($line['name']) ?> × <?= $line['qty'] ?></td>
              <td class="basket-amount">£<?= number_format(cents_to_amount($line['line_total_cents']), 2) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr class="basket-row-divider"><td colspan="2"></td></tr>
          <tr class="basket-row-summary">
            <td>Subtotal</td>
            <td class="basket-amount">£<?= number_format(cents_to_amount($basket['subtotal_cents']), 2) ?></td>
          </tr>
          <tr class="basket-row-summary">
            <td>Tax (20%)</td>
            <td class="basket-amount">£<?= number_format(cents_to_amount($basket['tax_cents']), 2) ?></td>
          </tr>
          <tr class="basket-row-divider"><td colspan="2"></td></tr>
          <tr class="basket-row-total">
            <td>Total</td>
            <td class="basket-amount">£<?= number_format(cents_to_amount($basket['total_cents']), 2) ?></td>
          </tr>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>


</body>
</html>