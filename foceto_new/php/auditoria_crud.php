<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['id_log']) && !empty($_POST['id_usuario']) && !empty($_POST['accion']) && !empty($_POST['fecha_hora'])) {

    $id_log = $_POST['id_log'];
    $id_usuario = $_POST['id_usuario'];
    $accion = $_POST['accion'];
    $detalles = $_POST['detalles'];
    $fecha_hora = $_POST['fecha_hora'];

    // Consulta SQL para insertar en la tabla "logs"
    $sql = "INSERT INTO auditoria (id_log, id_usuario, accion, detalles, fecha_hora) 
            VALUES ('$id_log', '$id_usuario', '$accion', '$detalles', '$fecha_hora')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de logs
        header("Location: ../auditoria.html");
        exit();
    } else {
        echo "Error al registrar el log: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_log, id_usuario, accion y fecha_hora.";
}
?>
