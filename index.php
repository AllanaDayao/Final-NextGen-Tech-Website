<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="NextGen Tech sells phones, tablets, and laptops and offers expert same-day device repairs.">
  <meta name="keywords" content="NextGen Tech, phones, tablets, laptops, phone repair, screen replacement, battery replacement">
  <title>NextGen Tech | Home</title>

  <!--JQuery CDN-->
  <script src="https://code.jquery.com/jquery-4.0.0.js"></script>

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
          <a href="phones.html" class="btn-primary">Shop devices &rarr;</a>
          <a href="bookARepair.html" class="btn-secondary">Book a repair</a>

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
          <a href="phones.html" class="category-card pink">
            <h3>Phones</h3>
            <p>Stay connected, beautifully.</p>
            <strong>Shop phones &rarr;</strong>
          </a>
          <a href="tablets.html" class="category-card blue">
            <h3>Tablets</h3>
            <p>Big screen. Endless possibilities.</p>
            <strong>Shop tablets &rarr;</strong>
          </a>
          <a href="laptops.html" class="category-card green">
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
        <div id="featured"></div>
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
        <a href="repairs.html" class="btn-primary">Explore repairs &rarr;</a>
        <a href="bookARepair.html" class="btn-secondary">Book a repair</a>
      </div>
    </section>
  </main>

  <!-- footer  -->
  <?php include("includes/footer.php"); ?>


  <!-- <script>
    window.onload = function () {

      function displayCard(brand) {
        str = "";
        brand.forEach(function (phone) {
          str +=
            "<div class = 'product-card'>" +
            "<img src = '" + phone.image + "' width = '100%'>"
            + "<div class = 'card-content'>"
            + "<h2>" + phone.name + "</h2>"
            + "<h3>" + "Price: $" + phone.price + "</h3>"
            + "<p>" + phone.specs + "</p>"
            + "</div>" +
            "</div>";
        });

        document.getElementById("featured").innerHTML = str;
      }

      // read the same products.json the phones and tablets pages use:
      // show the first 2 phones and the iPad Air (first tablet)
      $.get("products.json", function (products) {
        displayCard([products.phones[0], products.phones[1], products.tablets[0]]);
      });
    };
  </script> -->
</body>
</html>
