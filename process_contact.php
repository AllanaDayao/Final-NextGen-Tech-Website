<?php
session_start()
?>

<!DOCTYPE HTML>
<html lang = "en">
    <head>
        <title>Process Contact"Email</title>
        <link rel = "stylesheet" href ="stye.css">
    </head> 

    <body>
    <?php include("header.php"); ?>

        <main class="processOrder-container">
            <?php
            // establish connection info (update to match your database if needed)
            
            $server = "localhost";
            $userid = "uyrh9g97gwj7u";
            $pw = "@zdb${z$1b$1";
            $db = "db4h9juowda47s"; 

            $conn = new mysqli($server, $userid, $pw);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $conn->select_db($db);

            $name = $_POST["name"];
            $email = $_POST["email"];
            $message = $_POST["message"];

            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $message);

            if ($stmt->execute()) {
                echo "<h1>Message Sent</h1>";
                echo "<p class='thank-you'>Thank you! Your message has been saved.</p>";
                echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
                echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
                echo "<p><strong>Message:</strong> " . htmlspecialchars($message) . "</p>";
            } else {
                echo "<h1>Error</h1>";
                echo "<p class='error-msg'>Could not save your message: " . htmlspecialchars($conn->error) . "</p>";
            }

            $stmt->close();
            $conn->close();
            ?>

            <br>
            <a href="contacts.php" class="submit-btn">Send Another Message</a>
    </main>


 </body>