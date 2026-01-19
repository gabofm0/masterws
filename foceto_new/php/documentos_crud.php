<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['fecha_subida']) && !empty($_POST['ruta_archivo'])){

    $id_documento = $_POST['id_documento'];
    $id_paciente = $_POST['id_paciente'];
    $id_consulta = $_POST['id_consulta'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $ruta_archivo = $_POST['ruta_archivo'];
    $fecha_subida = $_POST['fecha_subida'];

    // Consulta SQL para insertar en la tabla "documentos"
    $sql = "INSERT INTO documentospaciente (id_documento, id_paciente, id_consulta, tipo, descripcion, ruta_archivo, fecha_subida) 
    VALUES ('$id_documento', '$id_paciente', '$id_consulta', '$tipo', '$descripcion', '$ruta_archivo', '$fecha_subida')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de documentos
        header("Location: ../documentos.html");
        exit();
    } else {
        echo "Error al registrar: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_documento, id_paciente, id_consulta.";
}
?>
