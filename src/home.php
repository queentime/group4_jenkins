<?php
session_start();
if (empty($_SESSION['user_id'])) {

echo "<p>You are not logged in. <a href='login.php'>Login</a> or <a href='register.php'>Register</a></p>";
exit;
}
echo "<h1>Well logged in</h1>";