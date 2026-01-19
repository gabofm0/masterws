<?php
include 'conexion.php';
if (!empty($_POST['tipo']) && !empty($_POST['descripcion'])){
    $id_metodos = $_POST['id_metodos'];
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
   

$sql = "INSERT INTO metodosanticonceptivos (id_metodos, nombre, tipo, descripcion)
VALUES ('$id_metodos', '$nombre','$tipo','$descripcion')";

if ($conexion->query($sql)){
    header ("location: ../metodos.html");
} else { 
echo "error al regritrar".$conexion->error;
 }
}
?>
