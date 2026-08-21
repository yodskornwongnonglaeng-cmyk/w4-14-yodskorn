
<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);


$con = mysqli_connect("localhost","root","","bit25_w4_db") ;



$username = $_POST["username"];
$password = $_POST["password"];



session_start();

$query = "SELECT * FROM USERS


WHERE username = '$username'
AND password = '$password'";

$result = mysqli_query($con,$query);

// LOGIN ถูก



if(mysqli_num_rows($result) > 0 ){
$user = mysqli_fetch_assoc($result) ;

 $_SESSION["fname"] = $user ["fname"];
 header("location:index.php");
exit;

}else{

// login run 
header("location:login.php");
exit;

}
