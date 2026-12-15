<?php
// CS20 Final Project: repairs.php
session_start();
require "includes/db.php";

$message = "";

// the form was submitted: save the booking
if (isset($_POST["problem"])) {
    $name = $conn->real_escape_string(trim($_POST["name"]));
    $email = $conn->real_escape_string(trim($_POST["emailAdd"]));
    $device = $conn->real_escape_string($_POST["Devices"]);
    $repair = $conn->real_escape_string($_POST["repair"]);
    $urgency = $conn->real_escape_string($_POST["urgency"]);
    $description = $conn->real_escape_string(trim($_POST["problem"]));

    // logged in: link the booking to the user so it shows on account.php
    if (isset($_SESSION["user_id"])) {
        $userId = (int)$_SESSION["user_id"];
    } else {
        $userId = "NULL";
    }

    $sql = "INSERT INTO repair_bookings (user_id, name, email, device, repair, urgency, description)
            VALUES ($userId, '$name', '$email', '$device', '$repair', '$urgency', '$description')";
    if ($conn->query($sql)) {
        $message = "Thank you! Your repair request has been submitted.";
    } else {
        $message = "Something went wrong. Please try again.";
    }
}
?>
<!-- CS20 Midterm Project: Repairs.html -->

<!DOCTYPE html>
<html lang="en">

<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="keywords" content="phone repair, tablet repair, laptop repair, screen replacement, battery replacement">
		<title>Repairs</title>
		<script src="https://code.jquery.com/jquery-4.0.0.js"
				integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
		<link rel="stylesheet" href="style.css">
		<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;800&display=swap" rel="stylesheet">
		<script src="form.js"></script>
		
		<style>

		@media (max-width: 500px) {
				#price-list {
						font-size: 14px;
				}

				.repair-hero {
						padding: 48px 20px;
				}
		}
		</style>
</head>

<body>
	<!--  nav bar  -->
	<?php include("includes/header.php"); ?>

	<main>
		<!-- hero + h1 + intro para-->
		<section id="page-intro" class="repair-hero">
			<h1>Repairs<span style="color: #ff5d3a;">.</span></h1>
				<p id="intro">
					Cracked screen? Dying battery? Our technicians fix phones, tablets, and laptops in-store,
					most repairs done the same day. Every repair starts with a free diagnosis, comes with a
					90-day warranty on parts, and you approve the price before we touch anything.
				</p>
		</section>

		<!-- price list as a table -->
		<section>
			<div class="section-heading">
				<h2>Prices</h2>
			</div>
			<table id="price-list">
				<thead>
					<tr>
						<th>Device</th>
						<th>Repair</th>
						<th>Price</th>
						<th>Time</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</section>
		<!-- steps of the repair process as an ol  -->
		<section>
				<div class="section-heading">
					<h2>How Repairs Work</h2>
				</div>
					<ol id="steps">
						<li>Bring your device in, no appointment needed.</li>
						<li>We diagnose it for free, usually within 30 minutes.</li>
						<li>You approve the quote before any work starts.</li>
						<li>Pick it up, usually the same day.</li>
					</ol>
		</section>


		<div id="book-container">
			<section class="book-hero">
				<h1>Book A Repair<span style="color: #ff5d3a;">.</span></h1>
				<p>Lets get it fixed</p>

				<p> Tell us a little about your device.</p>
			</section>

		<div class="form-card">

			<div id="thank-you"><?php echo $message; ?></div>

				<form id="repairForm" name="repairForm" method="post" action="repairs.php" onsubmit="return validate()">

					<!--Name field-->
					<label>Name</label>
					<input type="text" name='name' id='the_name' placeholder="Full name">
					<div id="nameError" class="error-msg"></div>
					<br />

					<!--Email field-->
					<label type="text">Email: </label>
					<input type="text" name="emailAdd" id="email" placeholder="you@example.com">
					<div id="emailError" class="error-msg"></div>
					<br />

					<!--Device type dropdown-->
					<label type="text">Device Type</label>
					<select name="Devices" id="selectDevice">
					<option value=" ">Select A Device</option>
					<option value="Phones">Phones</option>
					<option value="Laptops">Laptops</option>
					<option value="Tablets">Tablets</option>
					</select>
					<div id="deviceError" class="error-msg"></div>
					<br />

					<!--Repair type dropdown-->
					<label type="text">Repair</label>
					<select name="repair" id="selectRepair">
					<option value=" ">Select A Repair</option>
					<option value="Screen replacement">Screen replacement</option>
					<option value="Battery replacement">Battery replacement</option>
					<option value="Charging port">Charging port</option>
					<option value="Back glass">Back glass</option>
					<option value="Keyboard replacement">Keyboard replacement</option>
					<option value="Diagnostics">Diagnostics</option>
					</select>
					<div id="repairError" class="error-msg"></div>
					<br />

					<!--Urgency radio buttons-->
					<label type="text">Urgency</label>
					<label>
					<input type="radio" name="urgency" value="rush">Rush
					</label>
					<label type="text">
					<input type="radio" name="urgency" value="standard">Standard
					</label>
					<div id="urgencyError" class="error-msg"></div>
					<br />

					<!--Checkbox-->
					<label type="text">
					<input type="checkbox" name="checkBackUp" value="back_up">Back up my data?
					</label>
					<br />

					<!--describe text area-->
					<label type="text">Describe the problem</label>
					<textarea id="problem" name="problem" style="height: 200px"></textarea>
					<div id="describeError" class="error-msg"></div>
					<br />

					<!--Submit button-->
					<input type="submit" value="Submit" class="submit-btn">
					</form>
				</div>
		</div>
	</main>

		<!-- footer  -->
		<?php include("includes/footer.php"); ?>

		<script>
		// populates the prices table
		$.getJSON("repairs.json", function(repairs) {
				let output = "";

				for (let item of repairs) {
						let price = "$" + item.price;
						if (item.price === 0) {
								price = "Free";
						}

						output += "<tr><td>" + item.device + "</td><td>" + item.repair + "</td><td>" +
								price + "</td><td>" + item.time + "</td></tr>"
				}
				$("#price-list tbody").html(output);
		})
		</script>
</body>

</html>