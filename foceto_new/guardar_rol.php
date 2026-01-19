<?php
include "conexion.php";

if (
    isset($_POST['id_rol']) &&
    isset($_POST['nombre']) &&
    isset($_POST['descripcion'])
) {
    $id_rol = $_POST['id_rol'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO roles (id_rol, nombre, descripcion)
            VALUES ('$id_rol', '$nombre', '$descripcion')";

    if ($conn->query($sql) === TRUE) {
        echo "ok";
    } else {
        echo "error";
    }
} else {
    echo "no_data";
}

$conn->close();
?>
