<?php
$servername = "sql100.infinityfree.com"; 
$username = "if0_41739207";
$password = "motoguardPH2026"; 
$dbname = "if0_41739207_motoguard_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>