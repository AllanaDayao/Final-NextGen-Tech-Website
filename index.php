<?php
require "includes/db.php";   // gives us $conn

// featured products: two phones and the iPad Air
$featured = $conn->query("SELECT * FROM products WHERE id IN (123, 133, 2001) ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="NextGen Tech sells phones, tablets, and laptops and offers expert same-day device repairs.">
  <meta name="keywords" content="NextGen Tech, phones, tablets, laptops, phone repair, screen replacement, battery replacement">
  <title>NextGen Tech | Home</title>


  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">

  <style type="text/css">
    body {
      display: block;
      color: #171a1c;
    }

    /*top banner in the page */
    .banner { border-bottom: 1px solid #dddddd; }

    .banner .container {
      display: flex;
      align-items: center;
      padding-top: 60px;
      padding-bottom: 60px;
    }

    .banner-text { width: 50%; }

    .banner h1 {
      margin: 0 0 20px 0;
      padding: 0;
      font-size: 56px;
    }

    .banner p {
      margin: 0 0 28px 0;
      font-size: 18px;
      line-height: 1.6;
    }

    /* list of perks under two main buttons*/
    .perks {
      list-style-type: none;
      margin: 20px 0 0 0;
      padding: 0;
    }

    .perks li {
      display: inline-block;
      margin-right: 20px;
      color: #4a4d50;
    }

    .banner-image {
      width: 45%;
      height: 460px;
      margin-left: auto;
      background-color: #c9f3dd;  /* shows until the image is added */
      background-image: url(images/banner.jpeg);
      background-size: cover;
      border-radius: 24px; 
    }

    .section { padding: 60px 0; }

    .section-white { background-color: #ffffff; }

    .section-heading {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .section-heading h2, .repair-cta h2 {
      margin: 0;
      padding: 0;
      font-size: 36px;
    }

    .card-row {
      display: flex;
      justify-content: space-between;
    }

    .pink  { background-color: #ffd9d0; }
    .blue  { background-color: #d9e2ff; }
    .green { background-color: #c9f3dd; }

    .category-card {
      display: block;
      width: 32%;
      padding: 100px 30px 30px 30px;
      box-sizing: border-box;
      color: #171a1c;
      border-radius: 16px;
    }

    .category-card h3 {
      margin: 0 0 8px 0;
      padding: 0;
      font-size: 24px;
    }

    .category-card p { margin: 0 0 16px 0; }

    .category-card:hover h3 { color: #ff5d3a; }

    #featured {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    #featured .product-card img { object-fit: contain; }

    /*  repairs  */
    .repair-cta { text-align: center; }

    .repair-cta p {
      margin: 16px 0 28px 0;
      font-size: 18px;
    }

    @media (max-width: 500px) {
      .banner .container, .card-row { flex-direction: column; }
      .banner-text, .banner-image, .category-card, .product-card { width: 100%; margin: 0 0 16px 0; }
      .banner h1 { font-size: 40px; }
    }
  </style>
</head>

<body>

  <?php include("includes/header.php"); ?>
  <main>
    <section class="banner">
      <div class="container">
        <div class="banner-text">
          <h1>Upgrade it.<br><span class="orange">Fix it.</span> Love it.</h1>
          <p>
            The latest devices and expert repairs, all under one roof. No jargon,
            no surprises, just technology made simple.
          </p>
          <a href="shop.php" class="btn-primary">Shop devices &rarr;</a>
          <a href="repairs.php#book-container" class="btn-secondary">Book a repair</a>

          <ul class="perks">
            <li>&#10003; Free delivery</li>
            <li>&#10003; 90-day warranty</li>
            <li>&#10003; Expert support</li>
          </ul>
        </div>

        <!-- add iamge -->
        <div class="banner-image"></div>
      </div>
    </section>

    <!-- shop by category -->
    <section class="section">
      <div class="container">
        <div class="section-heading">
          <h2>Shop by category</h2>
        </div>

        <div class="card-row">
          <a href="shop.php?category=phones" class="category-card pink">
            <h3>Phones</h3>
            <p>Stay connected, beautifully.</p>
            <strong>Shop phones &rarr;</strong>
          </a>
          <a href="shop.php?category=tablets" class="category-card blue">
            <h3>Tablets</h3>
            <p>Big screen. Endless possibilities.</p>
            <strong>Shop tablets &rarr;</strong>
          </a>
          <a href="shop.php?category=laptops" class="category-card green">
            <h3>Laptops</h3>
            <p>Power for work and play.</p>
            <strong>Shop laptops &rarr;</strong>
          </a>
        </div>
      </div>
    </section>

    <!-- popular right now (cards filled in by JavaScript) -->
    <section class="section section-white">
      <div class="container">
        <div class="section-heading">
          <h2>Popular right now</h2>
        </div>
        <div id="featured">
        <?php
        while ($row = $featured->fetch_assoc()) {
            $name  = htmlspecialchars($row["name"]);
            $desc  = htmlspecialchars($row["description"]);
            $image = htmlspecialchars($row["image"]);

            echo "<div class='product-card'>";
            echo   "<img src='$image' alt='$name' width='100%'>";
            echo   "<div class='card-content'>";
            echo     "<h2>$name</h2>";
            echo     "<h3>Price: $" . $row["price"] . "</h3>";
            echo     "<p>$desc</p>";
            echo   "</div>";
            echo "</div>";
        }
        ?>
        </div>
      </div>
    </section>

    <!--  repairs  -->
    <section class="section">
      <div class="container repair-cta">
        <h2>Broken doesn't mean finished.</h2>
        <p>
          From cracked screens to tired batteries, our technicians
          will get your device back to its best.
        </p>
        <a href="repairs.php" class="btn-primary">Explore repairs &rarr;</a>
        <a href="repairs.php#book-container" class="btn-secondary">Book a repair</a>
      </div>
    </section>
  </main>

  <!-- footer  -->
  <?php include("includes/footer.php"); ?>


</body>
</html>
