<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['id_cita']) && !empty($_POST['id_paciente']) && !empty($_POST['id_medico']) && !empty($_POST['fecha']) && !empty($_POST['hora'])) {

    $id_cita = $_POST['id_cita'];
    $id_paciente = $_POST['id_paciente'];
    $id_medico = $_POST['id_medico'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $motivo = $_POST['motivo'];
    $estado = $_POST['estado'];
    $recordatorio_en = $_POST['recordatorio_en'];

    // Consulta SQL para insertar en la tabla "citas"
    $sql = "INSERT INTO citas ( id_cita, id_paciente, id_medico, fecha, hora, motivo, estado, recordatorio_en
) VALUES ('$id_cita', '$id_paciente', '$id_medico', '$fecha', '$hora', '$motivo', '$estado', '$recordatorio_en')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de citas
        header("Location: ../citas.html");
        exit();
    } else {
        echo "Error al registrar la cita: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_cita, id_paciente, id_medico, fecha y hora.";
}
?>
