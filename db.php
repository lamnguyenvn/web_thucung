<?php
$host = "103.139.203.43";
$user = "sql_nhom65_itimi";
$pass = "d4d0b70e80ab78";
$db   = "sql_nhom65_itimi";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>