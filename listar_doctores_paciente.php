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
$paciente_id = $_GET['paciente_id'] ?? '';

if (!$paciente_id) {
    echo json_encode(["success" => false, "message" => "ID del paciente no proporcionado"]);
    exit;
}

try {
    $query = "SELECT DISTINCT doctores.id, usuarios.nombre 
              FROM citas 
              JOIN doctores ON citas.doctor_id = doctores.id
              JOIN usuarios ON doctores.usuario_id = usuarios.id
              WHERE citas.paciente_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $paciente_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $doctores = [];
    while ($row = $result->fetch_assoc()) {
        $doctores[] = $row;
    }

    echo json_encode($doctores);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
