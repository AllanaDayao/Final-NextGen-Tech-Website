<?php

// CS20 Final Project: login.php

session_start();
require "includes/db.php";

$error = "";

if (isset($_POST["email"])) { // only runs when the login form has been submitted
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // escape the email so quotes can't break the SQL
    $safeEmail = $conn->real_escape_string($email);

    $sql = "SELECT id, name, password_hash FROM users WHERE email = '$safeEmail'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    // check the typed password against the stored hash
    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="NextGen Tech, log in, account">
  <title>NextGen Tech | Log In</title>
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
    <h1>Log in</h1>

    <?php if ($error != "") { echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; } ?>

    <form method="post" action="login.php">
      <label class="field">Email
        <input type="email" name="email" required>
      </label>
      <label class="field">Password
        <input type="password" name="password" required>
      </label>
      <button type="submit" class="btn-primary">Log in</button>
    </form>

    <p>New here? <a href="signup.php">Create an account</a></p>
  </main>

  <?php include("includes/footer.php"); ?>
</body>
</html>