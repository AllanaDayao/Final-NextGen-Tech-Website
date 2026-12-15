<?php
// start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "error:Invalid request.";
    exit;
}

// load database connection
require_once "includes/db.php";

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $message === "") {
    echo "error:Please fill out all fields.";
    exit;
}

// insert message into contact_messages table
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
if (!$stmt) {
    echo "error:Prepare failed (" . $conn->error . ").";
    exit;
}

$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "ok:Message sent.";
} else {
    echo "error:Could not save message (" . $stmt->error . ").";
}

$stmt->close();
$conn->close();