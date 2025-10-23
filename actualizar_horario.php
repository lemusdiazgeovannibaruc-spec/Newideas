<?php
header('Content-Type: application/json');

$id = $_POST['id'];
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];

$conn = new mysqli("localhost", "root", "", "psicapp");

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Error de conexión a la base de datos."]));
}

$stmt = $conn->prepare("UPDATE horarios SET fecha = ?, hora_inicio = ?, hora_fin = ? WHERE id = ?");
$stmt->bind_param("sssi", $fecha, $hora_inicio, $hora_fin, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "No se pudo actualizar el horario."]);
}

$stmt->close();
$conn->close();
?>
