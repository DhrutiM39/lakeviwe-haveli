<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
    <p>Your ID: <?php echo $_SESSION['id']; ?></p>
    <p>Email: <?php echo $_SESSION['user']; ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>
