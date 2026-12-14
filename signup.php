<?php

// CS20 Final Project: signup.php

session_start();
require "includes/db.php";

$error = "";

if (isset($_POST["email"])) { // only runs when the sign-up form has been submitted
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($name == "" || $email == "" || $password == "") {
        $error = "Please fill in every field.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        // escape the text so quotes can't break the SQL
        $safeName = $conn->real_escape_string($name);
        $safeEmail = $conn->real_escape_string($email);

        // check the email isn't already registered
        $sql = "SELECT id FROM users WHERE email = '$safeEmail'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $error = "That email is already registered.";
        } else {

            // use php's password_hash to scramble the password before saving it
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password_hash)
                    VALUES ('$safeName', '$safeEmail', '$hash')";
            $conn->query($sql);

            // log them straight in
            $_SESSION["user_id"] = $conn->insert_id;
            $_SESSION["name"] = $name;
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="NextGen Tech, sign up, create account">
  <title>NextGen Tech | Sign Up</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .auth-page {
        max-width: 420px;
        margin: 48px auto;
        padding: 0 16px;
    }
    .auth-page form {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 16px;
    }
    .auth-page .field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-weight: 600;
    }
    .auth-page input {
        padding: 12px;
        border: 1px solid rgb(0 0 0 / .2);
        border-radius: 10px;
        font: inherit;
    }
    .auth-page input:focus {
        outline: none;
        border-color: #ff5d3a;
    }
    .auth-page .error {
        color: #c0392b;
        background: #fdecea;
        padding: 10px 14px;
        border-radius: 8px;
    }
</style>
</head>
<body>
  <?php include("includes/header.php"); ?>

  <main class="auth-page">
    <h1>Create an account</h1>

    <?php if ($error != "") { echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; } ?>

    <form method="post" action="signup.php">
      <label class="field">Name
        <input type="text" name="name" required>
      </label>
      <label class="field">Email
        <input type="email" name="email" required>
      </label>
      <label class="field">Password
        <input type="password" name="password" minlength="8" required>
      </label>
      <button type="submit" class="btn-primary">Sign up</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in</a></p>
  </main>

  <?php include("includes/footer.php"); ?>
</body>
</html>