<?php
include "conexion.php";

if (
    isset($_POST['id_historial']) &&
    isset($_POST['id_paciente']) &&
    isset($_POST['grupo_sanguineo']) &&
    isset($_POST['alergias']) &&
    isset($_POST['enfermedades_cronicas']) &&
    isset($_POST['cirujias']) &&
    isset($_POST['antecedentes_familiares']) &&
    isset($_POST['medicamentos_actuales']) &&
    isset($_POST['notas'])
) {
    $id_historial = $conn->real_escape_string($_POST['id_historial']);
    $id_paciente = $conn->real_escape_string($_POST['id_paciente']);
    $grupo_sanguineo = $conn->real_escape_string($_POST['grupo_sanguineo']);
    $alergias = $conn->real_escape_string($_POST['alergias']);
    $enfermedades_cronicas = $conn->real_escape_string($_POST['enfermedades_cronicas']);
    $cirujias = $conn->real_escape_string($_POST['cirujias']);
    $antecedentes_familiares = $conn->real_escape_string($_POST['antecedentes_familiares']);
    $medicamentos_actuales = $conn->real_escape_string($_POST['medicamentos_actuales']);
    $notas = $conn->real_escape_string($_POST['notas']);

    $sql = "INSERT INTO historial_clinico (
        id_historial, id_paciente, grupo_sanguineo, alergias, enfermedades_cronicas, cirujias, antecedentes_familiares, medicamentos_actuales, notas
    ) VALUES (
        '$id_historial', '$id_paciente', '$grupo_sanguineo', '$alergias', '$enfermedades_cronicas', '$cirujias', '$antecedentes_familiares', '$medicamentos_actuales', '$notas'
    )";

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
