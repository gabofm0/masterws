<?php
include "conexion.php";

if (
    isset($_POST['nombre_usuario']) &&
    isset($_POST['nombre_completo']) &&
    isset($_POST['correo']) &&
    isset($_POST['pasword_hash'])
) {
    $nombre_usuario = $conn->real_escape_string($_POST['nombre_usuario']);
    $nombre_completo = $conn->real_escape_string($_POST['nombre_completo']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $pasword_hash = password_hash($_POST['pasword_hash'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre_usuario, nombre_completo, correo, pasword_hash)
            VALUES ('$nombre_usuario', '$nombre_completo', '$correo', '$pasword_hash')";

    if($conn->query($sql) === TRUE){
        $id_usuario = $conn->insert_id; // obtenemos el ID auto_increment
        echo json_encode(["status"=>"ok","id_usuario"=>$id_usuario]);
    } else {
        echo json_encode(["status"=>"error","error"=>$conn->error]);
    }
} else {
    echo json_encode(["status"=>"no_data"]);
}

$conn->close();
?>
