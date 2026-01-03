<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle dropdown theme selection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    setcookie("theme", $theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php");
    exit();
}

// Handle toggle via link (e.g., preference.php?toggle=1)
if (isset($_GET['toggle'])) {
    $current_theme = $_COOKIE['theme'] ?? 'light';
    $new_theme = ($current_theme === 'light') ? 'dark' : 'light';
    setcookie("theme", $new_theme, time() + (30 * 24 * 60 * 60), "/");
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
</head>
<body>

<h2>Select Theme</h2>

<form method="POST">
    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <br><br>
    <button type="submit">Save Theme</button>
</form>

<br>
<h3>Or</h3>
<a href="preference.php?toggle=1">Toggle Theme Automatically</a>

</body>
</html>
