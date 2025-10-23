<?php
header('Content-Type: application/json');
include 'conexion.php';

// Obtener datos de la solicitud
$input = file_get_contents("php://input");
$data = json_decode($input, true);

$doctor_id = $data['doctor_id'] ?? null;
$fecha = $data['fecha'] ?? null;
$hora_inicio = $data['hora_inicio'] ?? null;
$hora_fin = $data['hora_fin'] ?? null;

if (!$doctor_id || !$fecha || !$hora_inicio || !$hora_fin) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

// Insertar el horario en la tabla
$query = "INSERT INTO horarios_disponibles (doctor_id, fecha, hora_inicio, hora_fin) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($query);
$stmt->bind_param("isss", $doctor_id, $fecha, $hora_inicio, $hora_fin);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Horario agregado exitosamente"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al agregar el horario"]);
}

$stmt->close();
$conexion->close();
?>
