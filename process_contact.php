<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "error:Invalid request.";
    exit;
}

require_once "includes/db.php";

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $message === "") {
    echo "error:Please fill out all fields.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "ok:Message sent.";
} else {
    echo "error:Could not save message.";
}

$stmt->close();
$conn->close();