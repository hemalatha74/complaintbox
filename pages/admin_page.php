<?php
$conn = mysqli_connect("localhost", "root", "", "admin");

if (!$conn) {
    die("Database connection failed");
}

if (isset($_POST["LOGIN"])) {

    if (!isset($_POST["username"], $_POST["password"])) {
        die("Form data missing");
    }

    $username = $_POST["username"];
    $password = $_POST["password"];

    $q = "SELECT * FROM admin 
          WHERE username='$username' AND password='$password'";

    $res = mysqli_query($conn, $q);

    if (mysqli_num_rows($res) == 1) {
        header("Location: admin_page.html");
        exit();
    } else {
        echo "INVALID ADMIN USERNAME OR PASSWORD";
    }
}
?>