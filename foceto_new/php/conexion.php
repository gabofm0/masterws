<?php
$conexion=new mysqli("localhost","root","","act_proyecto");
if($conexion->connect_error){
    die("error en la conexion:" .$conexion->connect_error);
} 
?>
