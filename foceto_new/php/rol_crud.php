<?php
include 'conexion.php';
if (!empty($_POST['nombre']) && !empty($_POST['descripcion'])){
    $id_rol = $_POST['id_rol'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
   

$sql = "INSERT INTO roles (id_rol, nombre, descripcion)
VALUES ('$id_rol', '$nombre', '$descripcion')";

if ($conexion->query($sql)){
    header ("location: ../roles.html");
} else { 
echo "error al regritrar".$conexion->error;
 }
}
?>
