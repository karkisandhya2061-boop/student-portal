<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Student Login</h2>

<form method="POST">
    Student ID:<br>
    <input type="text" name="student_id" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password   = $_POST['password'];

    // Debugging line to confirm what Student ID is being used
    echo "Trying to log in with: " . htmlspecialchars($student_id) . "<br>";

    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Debugging line to show how many rows were found
    echo "Rows found: " . $result->num_rows . "<br>";

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_name'] = $row['name'];
            $_SESSION['student_id'] = $student_id;

            header("Location: dashboard.php");
            exit();
        } else {
            echo "❌ Wrong Password";
        }
    } else {
        echo "❌ Student ID not found";
    }
}
?>
</body>
</html>
