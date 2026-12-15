<?php

// CS20 Final Project: checkout.php

session_start();
require "includes/db.php";

// must be logged in to check out
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];
$error = "";
$orderId = 0;
$orderNumber = 0;
$total = 0;

if (!isset($_POST["cart"]) || $_POST["cart"] == "") {
    $error = "Your cart is empty.";
} else {
    $cart = json_decode($_POST["cart"], true);
    $lines = array();

    // if the cart couldn't be read, treat it as empty
    if (empty($cart)) {
        $cart = array();
    }

    // look up every product's REAL price in the database
    // (never trust prices sent from the browser)
    foreach ($cart as $item) {
        $productId = (int)$item["product_id"];
        $quantity = (int)$item["quantity"];

        if ($quantity < 1) {
            continue;
        }

        $sql = "SELECT name, price, stock FROM products WHERE id = $productId";
        $result = $conn->query($sql);
        $product = $result->fetch_assoc();

        if (!$product) {
            $error = "One of the products in your cart no longer exists.";
            break;
        }
        if ($product["stock"] < $quantity) {
            $error = "Sorry, not enough stock for " . $product["name"] . ".";
            break;
        }

        $lines[] = array(
            "product_id" => $productId,
            "name"       => $product["name"],
            "quantity"   => $quantity,
            "price"      => $product["price"]
        );
        $total = $total + ($product["price"] * $quantity);
    }

    if ($error == "" && count($lines) == 0) {
        $error = "Your cart is empty.";
    }

    // everything checks out: save the order
    if ($error == "") {
        $sql = "INSERT INTO orders (user_id, total) VALUES ($userId, $total)";
        $conn->query($sql);
        $orderId = $conn->insert_id;

        // the number shown to the user: how many orders they have placed, counting this one
        $sql = "SELECT COUNT(*) AS n FROM orders WHERE user_id = $userId";
        $count = $conn->query($sql)->fetch_assoc();
        $orderNumber = $count["n"];

        foreach ($lines as $line) {
            $pid = $line["product_id"];
            $qty = $line["quantity"];
            $price = $line["price"];

            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
                    VALUES ($orderId, $pid, $qty, $price)";
            $conn->query($sql);

            // take the bought items out of stock
            $sql = "UPDATE products SET stock = stock - $qty WHERE id = $pid";
            $conn->query($sql);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="NextGen Tech, checkout, order">
  <title>NextGen Tech | Checkout</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .checkout-page {
        max-width: 600px;
        margin: 48px auto;
        padding: 0 16px;
    }
    .error {
        color: #c0392b;
        background: #fdecea;
        padding: 10px 14px;
        border-radius: 8px;
    }
  </style>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <main class="checkout-page">
    <?php if ($error != "") { ?>
      <h1>Checkout problem</h1>
      <p class="error"><?php echo htmlspecialchars($error); ?></p>
      <p><a href="index.php">Back to the shop</a></p>
    <?php } else { ?>
      <h1>Order #<?php echo $orderNumber; ?> placed!</h1>
      <ul>
        <?php
        foreach ($lines as $line) {
            echo "<li>" . htmlspecialchars($line["name"]) . " × " . $line["quantity"]
               . " — $" . $line["price"] . "</li>";
        }
        ?>
      </ul>
      <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>
      <p><a href="account.php">View my orders</a></p>
      <script>
        // order saved, so empty the cart
        localStorage.removeItem("cart");
      </script>
    <?php } ?>
  </main>

  <?php include("includes/footer.php"); ?>
</body>
</html>