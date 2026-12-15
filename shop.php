<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "includes/db.php"; // gives us $conn

// which category was asked for? only these three are allowed
$category = "all";
if (isset($_GET["category"])) {
    $asked = $_GET["category"];
    if ($asked === "phones" || $asked === "laptops" || $asked === "tablets") {
        $category = $asked;
    }
}

// build the query
if ($category === "all") {
    $sql = "SELECT id, name, brand, category, price, description, image, stock FROM products ORDER BY category, name";
} else {
    $safeCategory = $conn->real_escape_string($category);
    $sql = "SELECT id, name, brand, category, price, description, image, stock FROM products WHERE category = '$safeCategory' ORDER BY name";
}

$result = $conn->query($sql);
$productCount = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="NextGen Tech, shop, phones, laptops, tablets">
  <title>NextGen Tech | Shop</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .shop-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px;
    }

    /* the four category links, shaped like buttons */
    .shop-filters a {
        display: inline-block;
        background-color: #B0D1FF;
        color: #171a1c;
        border-radius: 999px;
        padding: 12px 28px;
        margin: 0 8px 16px 0;
    }
    .shop-filters a:hover,
    .shop-filters a.selected {
        background-color: #ff5d3a;
        color: #fff;
    }

    /* card from the laptops page: image on the left, details on the right */
    .product-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        column-gap: 48px;
        align-items: center;
        padding: 25px;
        margin-bottom: 32px;
        background-color: #fff;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        border-radius: 5px;
    }
    .product-img {
        height: 340px;
        padding: 24px;
        background-color: #f4f4f4;
        border-radius: 16px;
        box-sizing: border-box;
    }
    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        mix-blend-mode: multiply;
        border-radius: 0;
    }
    .product-info h3 {
        margin: 0 0 8px;
        padding: 0;
        font-size: 30px;
        color: #171a1c;
    }
    .product-info p {
        margin: 0 0 12px;
        padding: 0;
        font-size: 16px;
    }
    .product-info .brand {
        font-size: 12px;
        text-transform: uppercase;
        color: #7d7676;
    }
    .product-info .price {
        font-size: 24px;
        font-weight: 800;
        color: #ff5d3a;
    }

    /* phones: stack the image on top of the details */
    @media (max-width: 600px) {
        .product-row { grid-template-columns: 1fr; padding: 20px; row-gap: 20px; }
        .product-img { height: 260px; }
    }
  </style>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <main class="shop-page">
    <h1>Shop<span class="orange">.</span></h1>

    <!-- category filters, each link reloads the page with a new category -->
    <div class="shop-filters">
      <a href="shop.php" class="<?php if ($category === "all") echo "selected"; ?>">All</a>
      <a href="shop.php?category=phones" class="<?php if ($category === "phones") echo "selected"; ?>">Phones</a>
      <a href="shop.php?category=laptops" class="<?php if ($category === "laptops") echo "selected"; ?>">Laptops</a>
      <a href="shop.php?category=tablets" class="<?php if ($category === "tablets") echo "selected"; ?>">Tablets</a>
    </div>

    <p><?php echo $productCount; ?> products</p>

    <?php
    if ($result && $result->num_rows > 0) {
        // one card per product
        while ($row = $result->fetch_assoc()) {
            // htmlspecialchars stops quotes or < > in the data from breaking the page
            $name  = htmlspecialchars($row["name"]);
            $brand = htmlspecialchars($row["brand"]);
            $desc  = htmlspecialchars($row["description"]);
            $image = htmlspecialchars($row["image"]);

            echo "<div class='product-row'>";
            echo   "<div class='product-img'><img src='$image' alt='$name'></div>";
            echo   "<div class='product-info'>";
            echo     "<p class='brand'>$brand</p>";
            echo     "<h3>$name</h3>";
            echo     "<p class='price'>$" . htmlspecialchars($row["price"]) . "</p>";
            echo     "<p>$desc</p>";
            if ((int)$row["stock"] > 0) {
                echo "<p>In stock: " . (int)$row["stock"] . "</p>";
                // the data- attributes are what addToCart() puts into the cart
                echo "<button type='button' class='btn-primary' onclick='addToCart(this)'
                      data-id='" . (int)$row["id"] . "' data-name='$name'
                      data-price='" . htmlspecialchars($row["price"]) . "' data-stock='" . (int)$row["stock"] . "'>Add to cart</button>";
            } else {
                echo "<p>Out of stock</p>";
            }
            echo   "</div>";
            echo "</div>";
        }
    } else {
        echo "<p>No products found in this category.</p>";
    }

    if ($result) {
        $result->free();
    }
    $conn->close();
    ?>
  </main>

  <?php include("includes/footer.php"); ?>
</body>
</html>