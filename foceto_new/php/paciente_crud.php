<?php
include 'conexion.php';



if (!empty($_POST['telefono']) && !empty($_POST['direccion'])){

    $id_paciente = $_POST['id_paciente'];
    $nombre = $_POST['nombre'];
    $apellido_p = $_POST['apellido_p'];
    $apellido_m = $_POST['apellido_m'];
    $curp = $_POST['curp'];
    $fecha_nac = $_POST['fecha_nac'];
    $genero = $_POST['genero'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    $sql = "INSERT INTO pacientes (id_paciente, nombre, apellido_p, apellido_m, curp, fecha_nac, genero, telefono, direccion)
    VALUES ('$id_paciente', '$nombre', '$apellido_p', '$apellido_m', '$curp', '$fecha_nac', '$genero', '$telefono', '$direccion')";

    if ($conexion->query($sql)) {
        header("Location: ../paciente.html");
    } else {
        echo "Error al registrar: " . $conexion->error;
    }
}
?>
