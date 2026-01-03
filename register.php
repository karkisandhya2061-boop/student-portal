<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration</h2>

<form method="POST">
    Student ID:<br>
    <input type="text" name="student_id" required><br><br>

    Name:<br>
    <input type="text" name="name" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $name       = trim($_POST['name']);
    $password   = $_POST['password'];

    // Check if Student ID exists
    $check_sql = "SELECT * FROM students WHERE student_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo "❌ Error: Student ID already exists. Please use a different ID.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $insert_sql = "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("sss", $student_id, $name, $hashed_password);

        if ($insert_stmt->execute()) {
            echo "✅ Registration successful! You can now <a href='login.php'>Login</a>";
        } else {
            echo "❌ Error: " . $insert_stmt->error;
        }
    }
}
?>
</body>
</html>
