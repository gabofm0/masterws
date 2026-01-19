<?php
include 'conexion.php';

// Verifica que todos los campos estén llenos
if (!empty($_POST['nombre']) && !empty($_POST['especialidad']) && !empty($_POST['telefono']) && !empty($_POST['correo'])) {
    
    $id_medico = $_POST['id_medico'];
    $nombre = $_POST['nombre'];
    $especialidad = $_POST['especialidad'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    // Consulta SQL para insertar en la tabla "medicos"
    $sql = "INSERT INTO medicos (id_medico, nombre, especialidad, telefono, correo)
            VALUES ('$id_medico', '$nombre', '$especialidad', '$telefono', '$correo')";

    if ($conexion->query($sql)) {
        // Redirige a la página de médicos después de registrar
        header("Location: ../medicos.html");
        exit();
    } else { 
        echo "Error al registrar: " . $conexion->error;
    }
}
?>
