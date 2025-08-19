<?php
$host = 'localhost';
$db = 'dby9ltb2dsdv7u';
$user = 'ux7oqwxcx8vsf';
$pass = 'v3hxvatbehaf';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
