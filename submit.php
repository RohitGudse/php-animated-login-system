<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($name !== "" && $email !== "" && $message !== "") {
        // Here you can add mail() or database logic
        $_SESSION['success'] = "✅ Message sent successfully!";
    } else {
        $_SESSION['error'] = "❌ Please fill all fields correctly";
    }
}

header("Location: index.php");
exit;
    