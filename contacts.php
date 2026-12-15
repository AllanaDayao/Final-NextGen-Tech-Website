<?php
if (session_status === PHP_SESSION_NONE) {
    session.start();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="keywords" content="NextGen Tech, about us, contact, Medford electronics, phone repair">
        <title>NextGen Tech | Contacts</title>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css" />

        <style type="text/css">
            #contacts-page {
                width: 100%;
                margin: auto;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            #stats-showcase {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }
            .about-intro {
                display: flex;
                align-items: center;
                padding: 60px 20px;
            }

            .about-text { width: 50%; }

            .about-image {
                height: 400px;
                margin-left: auto;
                border-radius: 24px;
            }

            @media (max-width: 500px) {
                .about-intro { flex-direction: column; }
                .about-text, .about-image { width: 100%; }
            }
        </style>
    </head>

    <body>
    <!--  nav bar  -->
    <?php include("includes/header.php"); ?>

   <main class = "contact-page"> 
    <section class = "contact-hero">
        <h1>Contact Us<span class = "orange">.</span></h1>
        <p>Questions about our products, order, or repair? Send us a email or strop
            by our Medford location. </P>
    </section>

    <form action="process_contact.php" method="post" onsubmit="return validateContact();" id="contactForm">
        <div id="thank-you" class="thank-you"></div>

        <label>Name</label>
        <input type="text" name="name" id="cname" placeholder="Your name">
        <div id="cnameError" class="error-msg"></div>
        <br>

        <label>Email</label>
        <input type="text" name="email" id="cemail" placeholder="you@example.com">
        <div id="cemailError" class="error-msg"></div>
        <br>

        <label>Message</label>
        <textarea id="cmessage" name="message" placeholder="Write your message here..."></textarea>
        <div id="cmessageError" class="error-msg"></div>
        <br>

        <input type="submit" value="Send Message" class="submit-btn">
    </form>
</div>
</main>

    <!-- footer  -->
    <?php include("includes/footer.php"); ?>

    <!-- js for form, similar to form.js validate() -->
    <script>
    function validateContact() {
                isValid = true;

                document.getElementById("cnameError").innerHTML = "";
                document.getElementById("cemailError").innerHTML = "";
                document.getElementById("cmessageError").innerHTML = "";

                nameVal = document.getElementById("cname").value.trim();
                emailVal = document.getElementById("cemail").value.trim();
                msgVal = document.getElementById("cmessage").value.trim();

                if (nameVal === "") {
                    document.getElementById("cnameError").innerHTML = "Please enter your name";
                    isValid = false;
                }

                if (emailVal === "" || emailVal.indexOf("@") === -1 || emailVal.indexOf(".") === -1) {
                    document.getElementById("cemailError").innerHTML = "Please enter a valid email";
                    isValid = false;
                }

                if (msgVal === "") {
                    document.getElementById("cmessageError").innerHTML = "Please enter a message";
                    isValid = false;
                }

                return isValid;
            }
  </script>
</html>
</body>
