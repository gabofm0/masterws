<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['id_consulta']) && !empty($_POST['id_cita']) && !empty($_POST['id_paciente']) && !empty($_POST['id_medico'])) {

    $id_consulta = $_POST['id_consulta'];
    $id_cita = $_POST['id_cita'];
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha = $_POST['fecha'];
    $motivo_consulta = $_POST['motivo_consulta'];
    $signos_vitales = $_POST['signos_vitales'];
    $examen_fisico = $_POST['examen_fisico'];
    $diagnostico = $_POST['diagnostico'];
    $tratamiento = $_POST['tratamiento'];
    $receta = $_POST['receta'];

    // Consulta SQL para insertar en la tabla "consultas"
    $sql = "INSERT INTO consultas (id_consulta, id_cita, id_paciente, id_medico, fecha, motivo_consulta, signos_vitales, examen_fisico, diagnostico, tratamiento, receta ) 
        VALUES ( '$id_consulta', '$id_cita', '$id_paciente', '$id_medico', '$fecha', '$motivo_consulta', '$signos_vitales', '$examen_fisico', '$diagnostico', '$tratamiento', '$receta')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de consultas
        header("Location: ../consultas.html");
        exit();
    } else {
        echo "Error al registrar la consulta: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_consulta, id_cita, id_paciente, id_medico.";
}
?>


















