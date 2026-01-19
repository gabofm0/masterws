<?php
include 'conexion.php';

// Verifica que los campos obligatorios estén llenos
if (!empty($_POST['medicamento_actuales']) && !empty($_POST['notas'])) {

    $id_andro = $_POST['id_andro'];
    $id_paciente = $_POST['id_paciente'];
    $problemas_fertilidad = $_POST['problemas_fertilidad'];
    $etc_previas = $_POST['etc_previas'];
    $probelmas_prostata = $_POST['probelmas_prostata']; 
    $medicamento_actuales = $_POST['medicamento_actuales'];
    $notas = $_POST['notas'];

    // Consulta SQL para insertar en la tabla "andrologia"
    $sql = "INSERT INTO historialandrologico (id_andro, id_paciente, problemas_fertilidad, etc_previas, probelmas_prostata,
  medicamento_actuales, notas)
    VALUES ( '$id_andro', '$id_paciente', '$problemas_fertilidad', '$etc_previas', '$probelmas_prostata', '$medicamento_actuales', '$notas')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de andrología
        header("Location: ../andrologico.html");
        exit();
    } else {
        echo "Error al registrar los datos de andrología: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios: id_andro e id_paciente.";
}
?>

