<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "act_proyecto";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("conexion_error");
}
?>
