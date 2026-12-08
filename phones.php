<!DOCTYPE html>
<html lang="en">

<head>
    <title>Phones</title>
    <!--JQuery CDN-->
    <script src="https://code.jquery.com/jquery-4.0.0.js"
        integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style type="text/css">
    #phone-page {
        width: 100%;
        margin: auto;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    #phone-showcase {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
    }

    .phone-hero {
        background-image: linear-gradient(rgb(0 0 0/ .55), rgb(0 0 0/ .55)), url(images/phones.jpg);
        background-size: cover;
        background-position: center;
        border-radius: 24px;
        padding: 60px 32px;
        margin: 30px auto;
        max-width: 1000px;

    }

    .phone-hero h1 {
        font-weight: 800;
        color: #fff;
    }

    .phone-hero p {
        color: #fff;
    }

    .btn-primary {
        margin-left: 15px !important;
    }
    </style>
</head>

<body>
    <!--  nav bar  -->
    <?php include("includes/header.php"); ?>

    <!-- Phone page container-->
    <div id="phone-page" class="card-container">

        <!-- Intro section -->
        <section class="phone-hero">
            <h1>Phones<span style="color: #ff5d3a;">.</span></h1>
            <p>
                Discover cutting-edge smartphones featuring powerful professional camera systems, all-all intelligent
                batteries, and lightning fast 5G connectivity across top global brands.
            </p>

        </section>
        <!-- button to book a laptop repair-->
        <div id="bookRepair">
            <a href="bookARepair.html" class="btn-primary">Book a Phone Repair</a>
        </div>
        <hr>

        <div class="filter-group">
            <h2>Explore the Range</h2>
            <h3>Filter our lastest phones by manufacturer and compare pricing and specifications</h3>

            <button class="filter-btn">All</button>
            <button class="filter-btn">Apple</button>
            <button class="filter-btn">Samsung</button>
            <button class="filter-btn">Google</button>
        </div>

        <hr>

        <!-- container with phone cards -->
        <div id="phone-showcase"></div>

        <!-- footer  -->
        <?php include("includes/footer.php"); ?>


        <!-- event handling for buttons
      <script>
        window.onload = function () {

          // separates all phones into categories
          allPhones = [];
          apple = [];
          google = [];
          samsung = [];
          
          // function to display each phone's card based on brand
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

            document.getElementById("phone-showcase").innerHTML = str;
          }

          $.get("products.json", function (phones) {
            allPhones = phones.phones;

            // each phone is pushed to its corresponding brand array 
            allPhones.forEach(function (phone) {

              if (phone.brand == "Apple") {
                apple.push(phone);
              } else if (phone.brand == "Samsung") {
                samsung.push(phone);
              } else if (phone.brand == "Google") {
                google.push(phone);
              }
            });

            // display all phones by default
            displayCard(allPhones)
          });


          // adding event listeners to filter buttons
          filterBtn = document.querySelectorAll(".filter-btn");
          filterBtn.forEach(function (button) {

            button.addEventListener("click", function () {
              // get seletected brand 
              selectedBrand = this.innerText;

              // display the phones
              if (selectedBrand == "All") {
                displayCard(allPhones);
              } else if (selectedBrand == "Apple") {
                displayCard(apple);
              } else if (selectedBrand == "Google") {
                displayCard(google);
              } else if (selectedBrand == "Samsung") {
                displayCard(samsung);
              }
            });
          });
        };
      </script> -->
    </div>
</body>

</html>