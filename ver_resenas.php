<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0); // Deshabilitar errores en producción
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
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos"]);
    exit();
}
$doctor_id = $_GET['doctor_id'] ?? null;

if (!$doctor_id) {
    echo json_encode(["success" => false, "message" => "Falta el ID del doctor"]);
    exit;
}

$query = "SELECT r.calificacion, r.comentario, u.nombre AS paciente_nombre
          FROM reseñas r
          INNER JOIN usuarios u ON r.paciente_id = u.id
          WHERE r.doctor_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$reseñas = [];
while ($row = $result->fetch_assoc()) {
    $reseñas[] = $row;
}

echo json_encode($reseñas);

$stmt->close();
$conn->close();
?>