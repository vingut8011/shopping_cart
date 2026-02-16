<?php
/*
Name: Vincent Gutierrez
Course: SDC310L
Week: Week 3
File: Cart Page
*/
session_start();
require_once __DIR__ . "/includes/db_connect.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$action = $_POST["action"] ?? null;

if ($action === "clear") {
    $_SESSION["cart"] = [];
    header("Location: catalog.php");
    exit;
}

if ($action === "continue") {
    header("Location: catalog.php");
    exit;
}

$cart = $_SESSION["cart"];
$productIds = array_keys($cart);

$items = [];
if (!empty($productIds)) {
    $placeholders = implode(",", array_fill(0, count($productIds), "?"));
    $stmt = $pdo->prepare("SELECT product_id, product_name, product_cost FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($productIds);
    $items = $stmt->fetchAll();
}

$totalItemsOrdered = 0;
$preTaxTotal = 0.0;

$displayRows = [];
foreach ($items as $item) {
    $pid = (int)$item["product_id"];
    $qty = (int)($cart[$pid] ?? 0);

    if ($qty >= 1) {
        $cost = (float)$item["product_cost"];
        $lineTotal = $cost * $qty;

        $displayRows[] = [
            "product_id" => $pid,
            "product_name" => $item["product_name"],
            "qty" => $qty,
            "cost" => $cost,
            "line_total" => $lineTotal
        ];

        $totalItemsOrdered += $qty;
        $preTaxTotal += $lineTotal;
    }
}

$tax = $preTaxTotal * 0.05;
$shipping = $preTaxTotal * 0.10;
$orderTotal = $preTaxTotal + $tax + $shipping;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Shopping Cart</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    .totals { margin-top: 15px; }
    .btns form { display:inline; margin-right:10px; }
  </style>
</head>
<body>

<h2>Shopping Cart</h2>

<?php if (empty($displayRows)): ?>
  <p>Your cart is empty.</p>
  <a href="catalog.php">Return to Catalog</a>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Quantity Ordered</th>
        <th>Product Cost (Individual)</th>
        <th>Product Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($displayRows as $r): ?>
        <tr>
          <td><?= (int)$r["product_id"] ?></td>
          <td><?= htmlspecialchars($r["product_name"]) ?></td>
          <td><?= (int)$r["qty"] ?></td>
          <td>$<?= number_format((float)$r["cost"], 2) ?></td>
          <td>$<?= number_format((float)$r["line_total"], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="totals">
    <p><strong>Total of items ordered:</strong> <?= (int)$totalItemsOrdered ?></p>
    <p><strong>Tax (5%):</strong> $<?= number_format((float)$tax, 2) ?></p>
    <p><strong>Shipping & Handling (10% of pre-tax total):</strong> $<?= number_format((float)$shipping, 2) ?></p>
    <p><strong>Order Total:</strong> $<?= number_format((float)$orderTotal, 2) ?></p>
  </div>

  <div class="btns">
    <form method="post">
      <input type="hidden" name="action" value="continue">
      <button type="submit">Continue Shopping</button>
    </form>

    <form method="post">
      <input type="hidden" name="action" value="clear">
      <button type="submit">Check Out (Clear Cart & Return)</button>
    </form>
  </div>
<?php endif; ?>

<p>Assessment completed by Vincent Gutierrez.</p>

</body>
</html>