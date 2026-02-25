<?php
session_start();

// ✅ Access rule
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}

// ✅ Get username from GET > cookie > session
if (isset($_GET['user'])) {
    $username = $_GET['user'];
} elseif (isset($_COOKIE['name'])) {
    $username = $_COOKIE['name'];
} else {
    $username = $_SESSION['name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h2>
    <p>Email (Session): <?php echo htmlspecialchars($_SESSION['email']); ?></p>
    <p>Name from cookie : <?php echo isset($_COOKIE['name']) ? htmlspecialchars($_COOKIE['name']) : "Cookie not set"; ?></p>

    <br>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>