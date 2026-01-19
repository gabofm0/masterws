<?php
include "conexion.php";

if (
    isset($_POST['id_gine']) &&
    isset($_POST['id_paciente']) &&
    isset($_POST['metodo_anticonceptivo_actual']) &&
    isset($_POST['menorquia']) &&
    isset($_POST['menopausia']) &&
    isset($_POST['ciclos_regulares']) &&
    isset($_POST['duracion_ciclo_dias']) &&
    isset($_POST['dolor_mestrual']) &&
    isset($_POST['embarazo']) &&
    isset($_POST['partos']) &&
    isset($_POST['cesareas']) &&
    isset($_POST['abortos']) &&
    isset($_POST['ultima_citologia']) &&
    isset($_POST['notas'])
) {
    $id_gine = $conn->real_escape_string($_POST['id_gine']);
    $id_paciente = $conn->real_escape_string($_POST['id_paciente']);
    $metodo_anticonceptivo_actual = $conn->real_escape_string($_POST['metodo_anticonceptivo_actual']);
    $menorquia = $conn->real_escape_string($_POST['menorquia']);
    $menopausia = $conn->real_escape_string($_POST['menopausia']);
    $ciclos_regulares = $conn->real_escape_string($_POST['ciclos_regulares']);
    $duracion_ciclo_dias = $conn->real_escape_string($_POST['duracion_ciclo_dias']);
    $dolor_mestrual = $conn->real_escape_string($_POST['dolor_mestrual']);
    $embarazo = $conn->real_escape_string($_POST['embarazo']);
    $partos = $conn->real_escape_string($_POST['partos']);
    $cesareas = $conn->real_escape_string($_POST['cesareas']);
    $abortos = $conn->real_escape_string($_POST['abortos']);
    $ultima_citologia = $conn->real_escape_string($_POST['ultima_citologia']);
    $notas = $conn->real_escape_string($_POST['notas']);

    $sql = "INSERT INTO historial_ginecologico (
        id_gine, id_paciente, metodo_anticonceptivo_actual, menorquia, menopausia, ciclos_regulares,
        duracion_ciclo_dias, dolor_mestrual, embarazo, partos, cesareas, abortos, ultima_citologia, notas
    ) VALUES (
        '$id_gine', '$id_paciente', '$metodo_anticonceptivo_actual', '$menorquia', '$menopausia', '$ciclos_regulares',
        '$duracion_ciclo_dias', '$dolor_mestrual', '$embarazo', '$partos', '$cesareas', '$abortos', '$ultima_citologia', '$notas'
    )";

    if ($conn->query($sql) === TRUE) {
        echo "ok";
    } else {
        echo "error";
    }

} else {
    echo "no_data";
}

$conn->close();
?>
