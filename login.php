<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=secure_site", "root", "");

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user['username'];
    header("Location: dashboard.php");
} else {
    echo "ناوی بەکارهێنەر یان وشەی نهێنی هەڵەیە.";
}
?>