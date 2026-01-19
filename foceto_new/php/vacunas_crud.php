<?php
include 'conexion.php';

// Verifica que todos los campos estén llenos
if (!empty($_POST['realizado_por']) && !empty($_POST['archivo_resultado'])) {

    
    $id_registro = $_POST['id_registro'];
    $id_paciente = $_POST['id_paciente'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
     $resultado = $_POST['resultado'];
    $realizado_por = $_POST['realizado_por'];
    $archivo_resultado = $_POST['archivo_resultado'];
    
    


    // Consulta SQL para insertar en la tabla "medicos"
    $sql = "INSERT INTO vacunasestudios (id_registro, id_paciente, tipo, descripcion, fecha ,resultado,realizado_por,archivo_resultado )
            VALUES ('$id_registro', '$id_paciente', '$tipo', '$descripcion', '$fecha', '$resultado ', ' $realizado_por', '$archivo_resultado')";

    if ($conexion->query($sql)) {
        // Redirige a la página de médicos después de registrar
        header("Location: ../vacunas.html");
        exit();
    } else { 
        echo "Error al registrar: " . $conexion->error;
    }
}
?>
