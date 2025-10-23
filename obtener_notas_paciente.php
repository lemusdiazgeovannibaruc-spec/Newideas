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
// Verificar que el método sea GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    http_response_code(405);
    exit;
}

// Validar el parámetro paciente_id
if (!isset($_GET['paciente_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID del paciente no proporcionado']);
    http_response_code(400);
    exit;
}

$paciente_id = intval($_GET['paciente_id']);

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'psicapp');

if ($conexion->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error de conexión con la base de datos']);
    http_response_code(500);
    exit;
}

// Consultar las notas del paciente
$stmt = $conexion->prepare("SELECT nota, fecha_creacion FROM notas WHERE paciente_id = ?");
$stmt->bind_param("i", $paciente_id);
$stmt->execute();
$result = $stmt->get_result();

$notas = [];
while ($row = $result->fetch_assoc()) {
    $notas[] = $row;
}

$stmt->close();
$conexion->close();

// Enviar respuesta JSON
echo json_encode(['success' => true, 'notas' => $notas]);
?>
