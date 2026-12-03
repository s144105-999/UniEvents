<?php
//Procedural MySQLi Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "unievents";

//Create DB connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());}

//Form input sanitization function (Week 9 Slide 34)
function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;}
?>