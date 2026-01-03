<?php
// 1. Start session and connect to database
session_start();
include 'db.php';

// 2. Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// 3. Get student_id from session (make sure you set this in login.php)
$student_id = $_SESSION['student_id'];

// 4. Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $grade = $_POST['grade'];

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO grades (student_id, subject, grade) VALUES (?, ?, ?)");

    // ✅ Debug line to catch SQL errors
    if (!$stmt) {
        die("❌ SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sss", $student_id, $subject, $grade);
    $stmt->execute();

    echo "✅ Grade saved successfully!";
}
?>

<!-- 5. HTML form -->
<!DOCTYPE html>
<html>
<head>
    <title>Add Grade</title>
</head>
<body>
    <h2>Add Grade</h2>
    <form method="POST">
        Subject: <input type="text" name="subject" required><br>
        Grade: <input type="text" name="grade" required><br>
        <input type="submit" value="Save Grade">
    </form>
</body>
</html>
