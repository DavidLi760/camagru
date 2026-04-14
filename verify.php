<?php
$pdo = new PDO("mysql:host=localhost;dbname=app", "david", "password123");

$token = $_GET["token"];

$sql = "UPDATE users SET is_verified = 1, verify_token = NULL WHERE verify_token = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token]);

echo "Account verified!";
?>