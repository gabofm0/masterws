<?php
include "conexion.php";

if (
    isset($_POST['id_paciente']) &&
    isset($_POST['id_consulta']) &&
    isset($_POST['tipo']) &&
    isset($_POST['descripcion']) &&
    isset($_POST['ruta_archivo']) &&
    isset($_POST['fecha_subida'])
) {
    $id_paciente = $conn->real_escape_string($_POST['id_paciente']);
    $id_consulta = $conn->real_escape_string($_POST['id_consulta']);
    $tipo = $conn->real_escape_string($_POST['tipo']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $ruta_archivo = $conn->real_escape_string($_POST['ruta_archivo']);
    $fecha_subida = $conn->real_escape_string($_POST['fecha_subida']);

    $sql = "INSERT INTO documentos (
        id_paciente, id_consulta, tipo, descripcion, ruta_archivo, fecha_subida
    ) VALUES (
        '$id_paciente', '$id_consulta', '$tipo', '$descripcion', '$ruta_archivo', '$fecha_subida'
    )";

    if ($conn->query($sql) === TRUE) {
        $id_documento = $conn->insert_id;
        echo json_encode(["status" => "ok", "id_documento" => $id_documento]);
    } else {
        echo json_encode(["status" => "error", "error" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "no_data"]);
}

$conn->close();
?>
