<?php
include "conexion.php";

if (
    isset($_POST['id_paciente']) &&
    isset($_POST['id_medico']) &&
    isset($_POST['fecha']) &&
    isset($_POST['hora']) &&
    isset($_POST['motivo']) &&
    isset($_POST['estado']) &&
    isset($_POST['recordatorio_en'])
) {
    $id_paciente = $conn->real_escape_string($_POST['id_paciente']);
    $id_medico = $conn->real_escape_string($_POST['id_medico']);
    $fecha = $conn->real_escape_string($_POST['fecha']);
    $hora = $conn->real_escape_string($_POST['hora']);
    $motivo = $conn->real_escape_string($_POST['motivo']);
    $estado = $conn->real_escape_string($_POST['estado']);
    $recordatorio_en = $conn->real_escape_string($_POST['recordatorio_en']);

    $sql = "INSERT INTO citas (
        id_paciente, id_medico, fecha, hora, motivo, estado, recordatorio_en
    ) VALUES (
        '$id_paciente', '$id_medico', '$fecha', '$hora', '$motivo', '$estado', '$recordatorio_en'
    )";

    if ($conn->query($sql) === TRUE) {
        $id_cita = $conn->insert_id;
        echo json_encode(["status" => "ok", "id_cita" => $id_cita]);
    } else {
        echo json_encode(["status" => "error", "error" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "no_data"]);
}

$conn->close();
?>
