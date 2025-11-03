<?php
// db.php - update credentials via env variables
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PNAME') ?: 'group4_shareride_db';


$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_error) {ASSWORD') ?: 'rootpassword';
$dbname = getenv('DB_
die('DB connection error: ' . $mysqli->connect_error);
}
// set charset
$mysqli->set_charset('utf8mb4');