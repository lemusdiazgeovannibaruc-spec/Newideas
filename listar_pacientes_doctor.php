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

// Validar el parámetro doctor_id
$doctor_id = $_GET['doctor_id'] ?? null;

if (!$doctor_id) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "ID del doctor no proporcionado"]);
    exit;
}

// Consulta para obtener los pacientes relacionados con el doctor
$query = "
    SELECT usuarios.id AS paciente_id, usuarios.nombre AS paciente_nombre, usuarios.email AS paciente_email
    FROM usuarios
    INNER JOIN citas ON usuarios.id = citas.paciente_id
    WHERE citas.doctor_id = ?
    AND usuarios.rol = 'paciente'
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $pacientes = [];

    while ($row = $result->fetch_assoc()) {
        $pacientes[] = $row;
    }

    echo json_encode(["success" => true, "pacientes" => $pacientes]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al ejecutar la consulta: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
