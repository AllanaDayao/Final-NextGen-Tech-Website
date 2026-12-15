<?php

// CS20 Final Project: account.php

session_start();
require "includes/db.php";

// only logged-in users can see this page
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION["user_id"];

// this user's orders, newest first
$sql = "SELECT id, total, created_at FROM orders WHERE user_id = $userId ORDER BY created_at DESC";
$orders = $conn->query($sql);

// this user's repair bookings
$sql = "SELECT device, repair, urgency, description FROM repair_bookings WHERE user_id = $userId ORDER BY id DESC";
$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="NextGen Tech, my account, orders, repairs">
  <title>NextGen Tech | My Account</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .account-page {
        max-width: 800px;
        margin: 48px auto;
        padding: 0 16px;
    }
    .account-page section {
        margin-bottom: 3em;
    }
    .order-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgb(0 0 0 / .08);
    }
    .order-card h3 {
        margin: 0 0 8px;
    }
    .order-card ul {
        margin: 8px 0;
        padding-left: 20px;
    }
    .muted {
        color: #7d7676;
    }
  </style>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <main class="account-page">
    <h1>Hi, <?php echo htmlspecialchars($_SESSION["name"]); ?></h1>
    <p><a href="logout.php" class="btn-secondary">Log out</a></p>

    <section>
      <h2>My orders</h2>
      <?php
      if ($orders->num_rows == 0) {
          echo "<p class='muted'>No orders yet.</p>";
      }
      while ($order = $orders->fetch_assoc()) {
          $orderId = $order["id"];
          echo "<div class='order-card'>";
          echo "<h3>Order #" . $orderId . "</h3>";
          echo "<p class='muted'>" . $order["created_at"] . "</p>";

          // the products in this order (JOIN to get their names)
          $sql = "SELECT p.name, oi.quantity, oi.price
                  FROM order_items oi INNER JOIN products p
                  ON oi.product_id = p.id
                  WHERE oi.order_id = $orderId";
          $items = $conn->query($sql);

          echo "<ul>";
          while ($item = $items->fetch_assoc()) {
              echo "<li>" . htmlspecialchars($item["name"]) . " × " . $item["quantity"]
                 . " — $" . $item["price"] . "</li>";
          }
          echo "</ul>";
          echo "<p><strong>Total: $" . $order["total"] . "</strong></p>";
          echo "</div>";
      }
      ?>
    </section>

    <section>
      <h2>My repair bookings</h2>
      <?php
      if ($bookings->num_rows == 0) {
          echo "<p class='muted'>No repair bookings yet.</p>";
      }
      while ($b = $bookings->fetch_assoc()) {
          echo "<div class='order-card'>";
          echo "<h3>" . htmlspecialchars($b["device"]) . ": " . htmlspecialchars($b["repair"]) . "</h3>";
          echo "<p class='muted'>Urgency: " . htmlspecialchars($b["urgency"]) . "</p>";
          echo "<p>" . htmlspecialchars($b["description"]) . "</p>";
          echo "</div>";
      }
      $conn->close();
      ?>
    </section>
  </main>

  <?php include("includes/footer.php"); ?>
</body>
</html>