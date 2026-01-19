<?php
include 'conexion.php';
if (!empty($_POST['correo']) && !empty($_POST['activo'])){
    $id_usuario = $_POST['id_usuario'];
    $nombre_usuario = $_POST['nombre_usuario'];
    $nombre_completo = $_POST['nombre_completo'];
    $correo = $_POST['correo'];
    $pasword_hash = $_POST['pasword_hash'];
    $id_rol = $_POST['id_rol'];
    $activo = $_POST['activo'];
    


$sql = "INSERT INTO usuarios (id_usuario, nombre_usuario, nombre_completo, correo, pasword_hash, id_rol, activo)
VALUES ('$id_usuario', '$nombre_usuario', '$nombre_completo', '$correo', '$pasword_hash', '$id_rol', '$activo')";

if ($conexion->query($sql)){
    header ("location: ../usuarios.html");
} else { 
echo "error al regritrar".$conexion->error;
 }
}
?>
