<?php
include "conexion.php";

if (
    isset($_POST['id_metodos']) &&
    isset($_POST['nombre']) &&
    isset($_POST['tipo']) &&
    isset($_POST['descripcion'])
) {
    $id_metodos = $conn->real_escape_string($_POST['id_metodos']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);

    $sql = "INSERT INTO metodosanticonceptivos (id_metodos, nombre, tipo, descripcion)
            VALUES ('$id_metodos', '$nombre', '$tipo', '$descripcion')";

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
