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
		main {
				max-width: 1000px;
				margin: 0 auto;
				padding: 0 16px;
		}

		section {
				margin-bottom: 3em;
		}

		h1 {
				font-size: clamp(2.5rem, 6vw, 4.5rem);
				font-weight: 800;
				letter-spacing: -0.05em;
		}

		#intro {
				max-width: 650px;
		}

		.repair-hero {
				background-image: linear-gradient(rgb(0 0 0 / .55), rgb(0 0 0 / .55)), url(images/repairs.jpg);
				background-size: cover;
				background-position: center;
				border-radius: 24px;
				padding: 80px 32px;
				margin-top: 24px;
				margin-bottom: 2px;
		}

		.repair-hero h1,
		.repair-hero p {
				color: #fff;
				margin: 0 0 16px;
				padding: 0;
		}

		#price-list {
				width: 100%;
				border-collapse: collapse;
				text-align: left;
		}

		#price-list th,
		#price-list td {
				padding: 8px 6px;
		}

		#steps {
				padding-left: 1.5em;
				line-height: 1.8;
		}

		#bookRepair {
				margin: 0 0 1.5em;
				text-align: left;
		}

		#price-list th {
				border-bottom: 2px solid #171a1c;
		}

		#price-list td {
				border-bottom: 1px solid rgb(0 0 0 / .1);
		}

		#bookRepair a {
				text-decoration: none;
				margin-top: 24px;
		}

		.section-heading h2 {
				padding: 0;
		}

		#book-container {
				max-width: 1000px;
				margin: 40px auto;
				padding: 0 20px;
				box-sizing: border-box;
		}

		.form-card {
				display: grid;
				max-width: 700px;
				background-color: #ffff;
				box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
				border: 1px solid #e5e5e5;
				border-radius: 18px;
				padding: 40px;
		}

		.form-card label {
				display: block;
				font-weight: 600;
				margin-top: 20px;
				margin-bottom: 10px;

				font-size: 15px;
		}

		.form-card input[type="text"],
		.form-card select,
		.form-card textarea {
				width: 100%;
				padding: 10px;
				border: 1px solid #dddddd;
				border-radius: 15px;

				font-family: "Manrope", sans-serif;
				font-size: 15px;
				box-sizing: border-box;

		}

		.form-card textarea {
				resize: none;
				height: 200px !important;
		}

		.error-msg {
				color: #ef846c;
				font-size: 15px;
				margin-top: 5px;
		}

		.submit-btn {
				display: inline-block;
				padding: 12px 22px;
				margin: 0 10px 10px 0;
				border: 1px solid #ff5d3a;
				background-color: #ff5d3a;
				border-radius: 999px;

				color: #ffff;
				font-size: 25px;
				font-family: "Manrope", sans-serif;

				transition: background 0.5s;
				cursor: pointer;
		}

		.book-hero {
				background-image: linear-gradient(rgb(0 0 0/ .55), rgb(0 0 0/ .55)), url(images/repair.jpg);
				background-size: cover;
				background-position: center;
				border-radius: 24px;
				padding: 60px 32px;
				margin: 30px auto;
				max-width: 1100px;

		}

		.book-hero h1 {
				font-weight: 800;
				color: #fff;
		}

		.book-hero p {
				color: #fff;
		}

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

			<div id="thank-you"></div>

				<form id="repairForm" name="repairForm" onsubmit="return validate()">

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