<?php
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // ✅ Validation
    if (empty($name) || empty($email)) {
        $error = "Both fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // ✅ Save in session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // ✅ Save name in cookie (7 days)
        setcookie("name", $name, time() + 86400*7, "/");

        // ✅ Redirect to dashboard with GET
        header("Location: dashboard.php?user=" . urlencode($name));
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log in</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" placeholder="Your Name"><br><br>

        <label>Email:</label><br>
        <input type="text" name="email" placeholder="Your Email"><br><br>

        <button type="submit">Submit</button>
    </form>
</div>
</body>
</html>