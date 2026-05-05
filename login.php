<?php
session_start();

$conn = new mysqli("localhost", "root", "", "your_database_name");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$valid_email = "dhruti@gmail.com";
$valid_password = "dhruti123";


$email = $_POST['email'];
$password = $_POST['password'];

if ($email === $valid_email && $password === $valid_password) {
    
    $_SESSION['user'] = $email;
    $_SESSION['name'] = "Dhruti";
    $_SESSION['id'] = "101";

 
    setcookie("user", $email, time() + 3600);

   
    header("Location: home.php");
    exit();
} else {
    echo "<h3 style='color:red; text-align:center;'>Invalid credentials. <a href='login.html'>Try again</a></h3>";
}
?>
