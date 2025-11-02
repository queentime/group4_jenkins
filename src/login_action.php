<?php
session_start();
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: login.php');
exit;
}
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
if (!$email || !$password) {
die('Please provide email and password.');
}


$stmt = $mysqli->prepare('SELECT user_id, user_password FROM users WHERE user_email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($user_id, $hash);
if ($stmt->fetch()) {
if (password_verify($password, $hash)) {
// success
$_SESSION['user_id'] = $user_id;
header('Location: home.php');
exit;
}
}
$stmt->close();
// failed
header('Location: login.php');
exit;