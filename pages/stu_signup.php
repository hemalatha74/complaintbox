<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "admin");

if (!$conn) {
    die("Database connection failed");
}

// Signup logic
if (isset($_POST["SIGNUP"])) {

    $stuid = $_POST["stuid"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];

    // Student ID check (A23, A24, A25 only)
    $year = substr($stuid, 0, 3);

    if ($year != "A23" && $year != "A24" && $year != "A25") {
        echo "Invalid Student Register ID";
        exit;
    }

    if (!ctype_alnum($stuid)) {
        echo "Student ID must contain letters and numbers only";
        exit;
    }

    // Username check
    if (!ctype_alpha($username)) {
        echo "Username must contain only alphabets";
        exit;
    }

    // Password check
    if (strlen($password) < 8 || !ctype_alnum($password)) {
        echo "Password must be minimum 8 characters (letters & numbers only)";
        exit;
    }

    // Email check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid Email";
        exit;
    }

    // Insert query
    $q = "INSERT INTO signup (stuid, username, password, email)
          VALUES ('$stuid','$username','$password','$email')";

    if (mysqli_query($conn, $q)) {
        echo "SIGNUP SUCCESSFUL";
    } else {
        echo "STUDENT ID ALREADY EXISTS";
    }
}
?>