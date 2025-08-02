<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ku">
<head>
  <meta charset="UTF-8">
  <title>داشبۆرد</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>سڵاو، <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
    <a href="logout.php">دەرچوون</a>
  </div>
</body>
</html>