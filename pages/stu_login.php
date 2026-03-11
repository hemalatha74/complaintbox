<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "admin");

if (!$conn) {
    die("Database connection failed");
}

if (isset($_POST["LOGIN"])) {

    $stuid = $_POST["stuid"];
    $password = $_POST["password"];

    $q = "SELECT * FROM signup 
          WHERE stuid='$stuid' AND password='$password'";

    $res = mysqli_query($conn, $q);

    if (mysqli_num_rows($res) == 1) {

        $row = mysqli_fetch_assoc($res);

        $_SESSION['stuid'] = $row['stuid'];
        $_SESSION['email'] = $row['email'];

        header("Location: stu_page.php");
        exit;

    } else {
        echo "Invalid Student ID or Password";
    }
}
?>