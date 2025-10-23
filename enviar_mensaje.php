<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$password = "";
$dbname = "psicapp";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos: " . $conn->connect_error]);
    exit();
}

// Captura de datos JSON del cuerpo de la solicitud
$data = json_decode(file_get_contents('php://input'), true);

$doctor_id = $data['doctor_id'] ?? null;
$paciente_id = $data['paciente_id'] ?? null;
$contenido = $data['contenido'] ?? null;

// Depuración
file_put_contents('log.txt', "Datos recibidos: " . print_r($data, true), FILE_APPEND);

if (!$doctor_id || !$paciente_id || !$contenido) {
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    exit;
}

$query = "INSERT INTO mensajes (doctor_id, paciente_id, contenido, fecha) VALUES (?, ?, ?, NOW())";

$stmt = $conn->prepare($query);
$stmt->bind_param("iis", $doctor_id, $paciente_id, $contenido);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Mensaje enviado"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al enviar mensaje"]);
}

$stmt->close();
$conn->close();
