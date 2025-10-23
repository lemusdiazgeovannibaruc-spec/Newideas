<?php
header('Content-Type: application/json; charset=utf-8');

// Configuración de errores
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

// Validar parámetro paciente_id
$paciente_id = $_GET['paciente_id'] ?? null;

if (!$paciente_id) {
    echo json_encode(["success" => false, "message" => "ID del paciente no proporcionado"]);
    exit();
}

try {
    // Consulta para obtener doctores relacionados con el paciente
    $query = "
        SELECT DISTINCT doctores.id, usuarios.nombre 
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

    // Enviar respuesta JSON
    if (empty($doctores)) {
        echo json_encode(["success" => true, "doctores" => [], "message" => "No se encontraron doctores asociados"]);
    } else {
        echo json_encode(["success" => true, "doctores" => $doctores]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error al procesar la solicitud: " . $e->getMessage()]);
} finally {
    $stmt->close();
    $conn->close();
}
?>
