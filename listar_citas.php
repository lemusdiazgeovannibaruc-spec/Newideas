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
$doctor_id = $_GET['doctor_id'] ?? null;

if (!$doctor_id) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

$query = "SELECT c.fecha, c.hora_inicio, c.hora_fin, u.nombre AS paciente_nombre 
          FROM citas c 
          INNER JOIN usuarios u ON c.paciente_id = u.id 
          WHERE c.doctor_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$citas = [];
while ($row = $result->fetch_assoc()) {
    $citas[] = $row;
}

echo json_encode(["success" => true, "citas" => $citas]);
$stmt->close();
$conn->close();
