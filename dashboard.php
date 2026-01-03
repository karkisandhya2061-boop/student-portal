<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo ($theme == 'dark') ? '#222' : '#fff'; ?>;
            color: <?php echo ($theme == 'dark') ? '#fff' : '#000'; ?>;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .nav-links a {
            margin-right: 15px;
            text-decoration: none;
            color: <?php echo ($theme == 'dark') ? '#0af' : 'blue'; ?>;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?></h2>

<div class="nav-links">
    <a href="add_grade.php">Add Grade</a> |
    <a href="view_grades.php">View Grades</a> |
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
