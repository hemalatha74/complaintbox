<?php

$conn = mysqli_connect("localhost","root","","admin");

if(!$conn){
die("Database connection failed");
}

if(isset($_POST['LOGIN'])){

$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT * FROM admin WHERE username='$username' AND password='$password'";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

header("Location: ad.html");
exit();

}
else{

echo "<script>alert('Invalid Username or Password'); window.location.href='admin_login.html';</script>";

}

}

?>