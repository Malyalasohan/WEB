<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: templates/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="static/styles.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p>This is your home page. Enjoy your stay!</p>
    <div class="image-container">
        <img src="static/home1.jpg" alt="Image 1">
        <img src="static/home2.jpg" alt="Image 2">
        <img src="static/home3.jpg" alt="Image 3">
    </div>
    <p><a href="auth/logout.php">Logout</a></p>
</div>
</body>
</html>
