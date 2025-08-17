<?php
// $urlApi = "http://localhost:3000/apiServices.php";
$urlApi = "https://spacecoffee.io.vn/vkuesports/apiServices.php";
$servername = "localhost";
$username = "kqeajdjc_qlcf";
$password = "Conghoang1@";
$dbname = "kqeajdjc_qlcf";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if (!$conn->set_charset("utf8mb4")) {
    
} else {
    
}

?>