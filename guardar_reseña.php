<?php
header('Content-Type: application/json; charset=utf-8');

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexión a la base de datos
$host = "localhost";
$user = "root";
$password = "";
$dbname = "psicapp";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos: " . $conn->connect_error]);
    exit();
}
$data = json_decode(file_get_contents("php://input"), true);

$paciente_id = $data['paciente_id'];
$doctor_id = $data['doctor_id'];
$calificacion = $data['calificacion'];
$comentario = $data['comentario'] ?? '';

if (empty($paciente_id) || empty($doctor_id) || empty($calificacion)) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

$sql = "INSERT INTO reseñas (paciente_id, doctor_id, calificacion, comentario) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiis", $paciente_id, $doctor_id, $calificacion, $comentario);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Reseña guardada exitosamente"]);
} else {
    echo json_encode(["success" => false, "message" => "Error al guardar la reseña"]);
}

$stmt->close();
$conn->close();
?>
