<!DOCTYPE html>
  <head lang="en">
    <title>Tablet</title>
    <!--JQuery CDN-->
    <script
      src="https://code.jquery.com/jquery-4.0.0.js"
      integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U="
      crossorigin="anonymous"
    ></script>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel = "stylesheet" href = "style.css">

    <style type = "text/css">
      #tablet-page {
        width: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      #tablet-showcase{
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        
      }
      .tablet-hero {
        background-image: linear-gradient(rgb(0 0 0/ .55), rgb( 0 0 0/ .55)), url(images/tablets.jpg);
        background-size: cover;
        background-position: center;
        border-radius: 24px;
        padding: 60px 32px;
        margin: 30px auto;
        max-width: 1100px;
        width: 70%;
        height: 230px;
      
      }
      .tablet-hero h1 {
        font-weight: 800;
        color: #fff;
      }
      .tablet-hero p {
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
    <div id="tablet-page" class="card-container">

      <!-- Intro section with filter buttons -->
      <section class="tablet-hero">
        <h1>Tablets<span style="color: #ff5d3a;">.</span></h1>
        <p>
          Power, portability, and creativity in your hands.
        </p>
        <!-- button to book a laptop repair-->
        
      </section>
      <div id="bookRepair">
        <a href="bookARepair.html" class="btn-primary">Book a Tablet Repair</a>
      </div>
      <hr>

      <div class="filter-group">
          <h2>Explore the Range</h2>
          <h3>From creative digital canvases to immersive media streaming devices, find the 
            ideal tablet for you.
          </h3>

          <button class="filter-btn">All</button>
          <button class="filter-btn">Under $500</button>
          <button class="filter-btn">$500 and Up</button>
      </div>
      
     <hr>

      <!-- container with phone cards -->
      <div id="tablet-showcase"></div>

      <!-- footer  -->
      <?php include("includes/footer.php"); ?>



      <!-- event handling for buttons
      <script>
        window.onload = function () {

          // separates all phones into categories
          allTablets = [];
          under500 = [];
          above500 = [];
          
          // function to display each phone's card
          function displayCard(brand) {
            str = "";
            brand.forEach(function (tablet) {
              str +=
                "<div class = 'product-card'>" +
                "<img src = '" + tablet.image + "' width = '100%'>"
                + "<div class = 'card-content'>" 
                + "<h2>" + tablet.name + "</h2>"
                + "<h3>" + "Price: $" + tablet.price + "</h3>"
                + "<p>" + tablet.specs + "</p>" 
                + "</div>" +
                "</div>";
            });

            document.getElementById("tablet-showcase").innerHTML = str;
          }

          $.get("products.json", function (tablets) {
            allTablets = tablets.tablets;

            // each tablet is pushed to its corresponding categories w/o
            allTablets.forEach(function (tablet) {

              if (tablet.price < 500) {
                under500.push(tablet);
              } else if (tablet.price >= 500) {
                above500.push(tablet);
              }
            });

            // display all tabelts by default
            displayCard(allTablets)
          });


          // adding event listeners to filter buttons
          filterBtn = document.querySelectorAll(".filter-btn");
          filterBtn.forEach(function (button) {

            button.addEventListener("click", function () {
              // get seletected button
              selectedBtn = this.innerText;

              // display the tablet
              if (selectedBtn == "All") {
                displayCard(allTablets);
              } else if (selectedBtn  == "Under $500") {
                displayCard(under500);
              } else if (selectedBtn  == "$500 and Up") {
                displayCard(above500);
              } 

            });
          });
        };
      </script> -->
    </div>
  </body>
</html>
