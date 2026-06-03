<?php
$servername = "localhost";
$username = "admin";     // sesuaikan username MySQL kamu
$password = "admin123";         // sesuaikan password MySQL kamu (default kosong)
$dbname = "modul6";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (mysqli_connect_errno()) {
    die("Connection failed: " . mysqli_connect_error());
}
?>