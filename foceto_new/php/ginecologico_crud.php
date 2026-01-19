<?php
include 'conexion.php';

// Verifica que algunos campos obligatorios estén llenos
// Puedes ajustar cuáles campos son obligatorios según tu lógica
if (!empty($_POST['ultima_citologia']) && !empty($_POST['notas'])) {

    $id_gine = $_POST['id_gine'];
    $id_paciente = $_POST['id_paciente'];
    $metodo_anticonceptivo_actual = $_POST['metodo_anticonceptivo_actual'];
    $menorquia = $_POST['menorquia'];
    $menopausia = $_POST['menopausia'];
    $ciclos_regulares = $_POST['ciclos_regulares'];
    $duracion_ciclo_dias = $_POST['duracion_ciclo_dias'];
    $dolor_mestrual = $_POST['dolor_mestrual'];
    $embarazo = $_POST['embarazo'];
    $partos = $_POST['partos'];
    $cesareas = $_POST['cesareas'];
    $abortos = $_POST['abortos'];
    $ultima_citologia = $_POST['ultima_citologia'];
    $notas = $_POST['notas'];

    // Consulta SQL para insertar en la tabla "ginecologia"
    $sql = "INSERT INTO historial_ginecologico (id_gine, id_paciente, metodo_anticonceptivo_actual, menorquia, menopausia, ciclos_regulares, duracion_ciclo_dias, dolor_mestrual, embarazo, partos, cesareas, abortos, ultima_citologia, notas) 
    VALUES ('$id_gine', '$id_paciente', '$metodo_anticonceptivo_actual', '$menorquia', '$menopausia','$ciclos_regulares', '$duracion_ciclo_dias', '$dolor_mestrual', '$embarazo', '$partos','$cesareas', '$abortos', '$ultima_citologia', '$notas')";

    if ($conexion->query($sql)) {
        // Redirige a la página principal de ginecología
        header("Location: ../historial_ginecologico.html");
        exit();
    } else { 
        echo "Error al registrar: " . $conexion->error;
    }
} else {
    echo "Por favor ingresa los campos obligatorios.";
}
?>
