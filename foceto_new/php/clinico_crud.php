<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['medicamentos_actuales']) && !empty($_POST['notas'])) {

    $id_historial = $_POST['id_historial'];
    $id_paciente = $_POST['id_paciente'];
    $grupo_sanguineo = $_POST['grupo_sanguineo'];
    $alergias = $_POST['alergias'];
    $enfermedades_cronicas = $_POST['enfermedades_cronicas'];
    $cirujias = $_POST['cirujias'];
    $antecedentes_familiares = $_POST['antecedentes_familiares'];
    $medicamentos_actuales = $_POST['medicamentos_actuales'];
    $notas = $_POST['notas'];

    
    $sql = "INSERT INTO historial_clinico (id_historial, id_paciente, grupo_sanguineo, alergias, enfermedades_cronicas, cirujias, antecedentes_familiares, medicamentos_actuales, notas)
     VALUES ('$id_historial', '$id_paciente', '$grupo_sanguineo', '$alergias', '$enfermedades_cronicas','$cirujias', '$antecedentes_familiares', '$medicamentos_actuales', '$notas')";

    if ($conexion->query($sql)) {
        header("Location: ../historial_clinico.html");
        exit();
    } else {
        echo "Error al registrar el historial: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_historial y id_paciente.";
}
?>





































