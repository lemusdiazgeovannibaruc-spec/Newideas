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
$doctor_id = $_GET['doctor_id'];
$paciente_id = $_GET['paciente_id'];

if (!$doctor_id || !$paciente_id) {
    echo json_encode(["success" => false, "message" => "IDs no proporcionados"]);
    exit;
}

$query = "SELECT contenido, fecha
          FROM mensajes
          WHERE (doctor_id = ? AND paciente_id = ?)
             OR (doctor_id = ? AND paciente_id = ?)
          ORDER BY fecha ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("iiii", $doctor_id, $paciente_id, $paciente_id, $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$mensajes = [];
while ($row = $result->fetch_assoc()) {
    $mensajes[] = $row;
}

echo json_encode(["success" => true, "mensajes" => $mensajes]);
$stmt->close();
$conn->close();
