<?php
/*
Name: Vincent Gutierrez
Course: SDC310L
Week: Week 3
File: Catalog Page
*/
session_start();
require_once __DIR__ . "/includes/db_connect.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$action = $_POST["action"] ?? null;
$productId = isset($_POST["product_id"]) ? (int)$_POST["product_id"] : null;

if ($action && $productId) {
    $currentQty = $_SESSION["cart"][$productId] ?? 0;

    if ($action === "add" || $action === "inc") {
        $currentQty++;
        $_SESSION["cart"][$productId] = $currentQty;
    }

    if ($action === "dec") {
        $currentQty--;
        if ($currentQty <= 0) {
            unset($_SESSION["cart"][$productId]);
        } else {
            $_SESSION["cart"][$productId] = $currentQty;
        }
    }

    if ($action === "remove") {
        unset($_SESSION["cart"][$productId]);
    }
}

$stmt = $pdo->query("SELECT product_id, product_name, product_description, product_cost FROM products ORDER BY product_id");
$products = $stmt->fetchAll();

function cartQty(int $pid): int {
    return $_SESSION["cart"][$pid] ?? 0;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Product Catalog</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .product { border: 1px solid #ccc; padding: 12px; margin-bottom: 10px; }
    .row { margin: 4px 0; }
    form { display: inline; }
    button { margin-right: 6px; }
    .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom: 15px; }
  </style>
</head>
<body>

<div class="topbar">
  <h2>Basic Text Catalog (Database Products)</h2>
  <a href="cart.php">Go to Cart</a>
</div>

<?php foreach ($products as $p): ?>
  <div class="product">
    <div class="row"><strong>Product ID:</strong> <?= (int)$p["product_id"] ?></div>
    <div class="row"><strong>Product Name:</strong> <?= htmlspecialchars($p["product_name"]) ?></div>
    <div class="row"><strong>Description:</strong> <?= htmlspecialchars($p["product_description"]) ?></div>
    <div class="row"><strong>Cost:</strong> $<?= number_format((float)$p["product_cost"], 2) ?></div>
    <div class="row"><strong>Quantity in Cart:</strong> <?= cartQty((int)$p["product_id"]) ?></div>

    <div class="row">
      <form method="post">
        <input type="hidden" name="product_id" value="<?= (int)$p["product_id"] ?>">
        <input type="hidden" name="action" value="add">
        <button type="submit">Add to Cart</button>
      </form>

      <form method="post">
        <input type="hidden" name="product_id" value="<?= (int)$p["product_id"] ?>">
        <input type="hidden" name="action" value="inc">
        <button type="submit">+</button>
      </form>

      <form method="post">
        <input type="hidden" name="product_id" value="<?= (int)$p["product_id"] ?>">
        <input type="hidden" name="action" value="dec">
        <button type="submit">-</button>
      </form>

      <form method="post">
        <input type="hidden" name="product_id" value="<?= (int)$p["product_id"] ?>">
        <input type="hidden" name="action" value="remove">
        <button type="submit">Remove</button>
      </form>
    </div>
  </div>
<?php endforeach; ?>

<p>Assessment completed by Vincent Gutierrez.</p>

</body>
</html>