<?php
header('Content-Type: application/json; charset=utf-8');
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
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos: " . $conn->connect_error]);
    exit;
}

// Verificar que el método sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    http_response_code(405);
    exit;
}

// Validar los datos recibidos
if (!isset($_POST['paciente_id']) || !isset($_POST['doctor_id']) || !isset($_POST['nota'])) {
    echo json_encode(['success' => false, 'message' => 'Parámetros faltantes']);
    http_response_code(400);
    exit;
}

// Sanitizar y asignar los datos
$paciente_id = intval($_POST['paciente_id']);
$doctor_id = intval($_POST['doctor_id']);
$nota = $conn->real_escape_string($_POST['nota']);

// Insertar la nota en la base de datos
$stmt = $conn->prepare("INSERT INTO notas (paciente_id, doctor_id, nota, fecha_creacion) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $paciente_id, $doctor_id, $nota);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Nota guardada correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al guardar la nota: ' . $stmt->error]);
    http_response_code(500);
}

$stmt->close();
$conn->close();
?>
