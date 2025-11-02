<?php
session_start();
require_once 'db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: register.php');
exit;
}
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
gender = trim($_POST['gender'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';


if (!$firstname || !$lastname || !$gender || !$email || !$password) {
die('All fields are required.');
}

// check if email exists
$stmt = $mysqli->prepare('SELECT user_id FROM users WHERE user_email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
$stmt->close();
die('Email already registered. <a href="login.php">Login</a>');
}
$stmt->close();


$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $mysqli->prepare('INSERT INTO users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?, ?, ?, ?, ?)');
$ins->bind_param('sssss', $firstname, $lastname, $gender, $email, $hash);
if ($ins->execute()) {
$ins->close();
// Redirect to login page after successful registration
header('Location: login.php');
exit;
} else {
die('Registration failed: ' . $mysqli->error);
}