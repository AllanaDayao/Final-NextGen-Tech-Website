<?php
// start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="keywords" content="NextGen Tech, contact us, Medford electronics, support">
  <title>NextGen Tech | Contact</title>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- nav bar -->
  <?php include("includes/header.php"); ?>

  <!-- contact page container -->
  <main class="contact-page">
    <!-- top intro text -->
    <section class="contact-hero">
      <h1>Contact Us<span class="orange">.</span></h1>
      <p>Questions about a device, order, or repair? Send us a note or stop by our Medford shop.</p>
    </section>

    <div class="contact-grid">
      <!-- contact form card -->
      <div class="form-card">
        <!-- confirmation prompt shown after message is sent -->
        <div id="sentPrompt" style="display: none;">
          <p id="sentMessage" class="thank-you-msg">Message sent.</p>
          <p>Would you like to send another message?</p>
          <button type="button" class="submit-btn" onclick="resetContactForm()">Send Another Message</button>
        </div>

        <!-- form -->
        <form id="contactForm" onsubmit="return submitContact()">
          <!-- name field -->
          <div class="form-group">
            <label for="contactName">Name</label>
            <input type="text" id="contactName" name="name" placeholder="Full name">
            <div id="cNameError" class="error-msg"></div>
          </div>

          <!-- email field -->
          <div class="form-group">
            <label for="contactEmail">Email</label>
            <input type="text" id="contactEmail" name="email" placeholder="you@example.com">
            <div id="cEmailError" class="error-msg"></div>
          </div>

          <!-- message textarea -->
          <div class="form-group">
            <label for="contactMessage">Message</label>
            <textarea id="contactMessage" name="message" placeholder="How can we help?"></textarea>
            <div id="cMessageError" class="error-msg"></div>
          </div>

          <input type="submit" value="Send Message" class="submit-btn">
        </form>
      </div>

      <!-- store details sidebar -->
      <aside class="contact-info-box">
        <h2>Store Details</h2>
        <p><strong>Address:</strong> 123 Electric Street, Medford, MA</p>
        <p><strong>Phone:</strong> (555) 123-4567</p>
        <p><strong>Email:</strong> support@nextgentech.example</p>
        <p><strong>Hours:</strong> Mon–Sat, 9:00 AM – 7:00 PM</p>
        <p>
          <a href="repairs.php#book-container" class="btn-primary">Book a repair</a>
        </p>
      </aside>
    </div>
  </main>

  <!-- footer -->
  <?php include("includes/footer.php"); ?>

  <!-- js for form validation and sending message without leaving page -->
  <script>
    // resets form so user can send another message
    function resetContactForm() {
      const form = document.getElementById("contactForm");
      form.reset();
      document.getElementById("cNameError").innerHTML = "";
      document.getElementById("cEmailError").innerHTML = "";
      document.getElementById("cMessageError").innerHTML = "";
      document.getElementById("sentPrompt").style.display = "none";
      form.style.display = "block";
    }

    function submitContact() {
      let ok = true;

      // clear errors
      document.getElementById("cNameError").innerHTML = "";
      document.getElementById("cEmailError").innerHTML = "";
      document.getElementById("cMessageError").innerHTML = "";

      // checks if name text box is filled
      const nameVal = document.getElementById("contactName").value.trim();
      if (nameVal === "") {
        document.getElementById("cNameError").innerHTML = "Please enter your name.";
        ok = false;
      }

      // checks if email text box is filled and valid
      const emailVal = document.getElementById("contactEmail").value.trim();
      if (emailVal === "" || emailVal.indexOf("@") === -1 || emailVal.indexOf(".") === -1) {
        document.getElementById("cEmailError").innerHTML = "Please enter a valid email.";
        ok = false;
      }

      // checks if message textarea is filled
      const msgVal = document.getElementById("contactMessage").value.trim();
      if (msgVal === "") {
        document.getElementById("cMessageError").innerHTML = "Please enter a message.";
        ok = false;
      }

      if (!ok) return false;

      const form = document.getElementById("contactForm");

      // sends form data to process_contact.php in the background
      fetch("process_contact.php", {
        method: "POST",
        body: new FormData(form)
      })
        .then(function (r) {
          if (!r.ok) {
            throw new Error("HTTP " + r.status);
          }
          return r.text();
        })
        .then(function (text) {
          const clean = text.trim();
          // hides form and shows message sent prompt if saved
          if (clean.startsWith("ok:")) {
            form.style.display = "none";
            document.getElementById("sentMessage").textContent = clean.slice(3).trim() || "Message sent.";
            document.getElementById("sentPrompt").style.display = "block";
          } else {
            const errText = clean.startsWith("error:") ? clean.slice(6).trim() : clean;
            document.getElementById("cMessageError").textContent = errText || "Could not send message.";
          }
        })
        .catch(function (err) {
          document.getElementById("cMessageError").textContent = "Could not send message (" + err.message + ").";
        });

      return false;
    }
  </script>
</body>
</html>