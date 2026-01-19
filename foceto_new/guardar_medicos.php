<?php
include "conexion.php";

if (
    isset($_POST['id_medico']) &&
    isset($_POST['nombre']) &&
    isset($_POST['especialidad']) &&
    isset($_POST['telefono']) &&
    isset($_POST['correo'])
) {
    $id_medico = $conn->real_escape_string($_POST['id_medico']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $especialidad = $conn->real_escape_string($_POST['especialidad']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $correo = $conn->real_escape_string($_POST['correo']);

    $sql = "INSERT INTO medicos (id_medico, nombre, especialidad, telefono, correo)
            VALUES ('$id_medico', '$nombre', '$especialidad', '$telefono', '$correo')";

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
