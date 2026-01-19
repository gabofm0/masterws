<?php
include "conexion.php";

if (
    isset($_POST['id_paciente']) &&
    isset($_POST['tipo']) &&
    isset($_POST['descripcion']) &&
    isset($_POST['fecha']) &&
    isset($_POST['resultado']) &&
    isset($_POST['realizado_por']) &&
    isset($_POST['archivo_resultado'])
) {

    $id_paciente= $_POST['id_paciente'];
    $tipo= $_POST['tipo'];
    $descripcion= $_POST['descripcion'];
    $fecha= $_POST['fecha'];
    $resultado= $_POST['resultado'];
    $realizado_por= $_POST['realizado_por'];
    $archivo= $_POST['archivo_resultado'];

    $sql = "INSERT INTO vacunasestudios(id_paciente, tipo, descripcion, fecha, resultado, realizado_por, archivo_resultado)
        VALUES('$id_paciente','$tipo','$descripcion','$fecha','$resultado','$realizado_por','$archivo')";

    if ($conn->query($sql) === TRUE) {
        echo "ok";
    } else {
        echo "ERROR MYSQL: " . $conn->error;
    }

} else {
    echo "no_data";
}

$conn->close();
?>
