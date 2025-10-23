<?php
header('Content-Type: application/json');
include 'conexion.php';

$email = $_GET['email'] ?? null;

if (!$email) {
    echo json_encode(["success" => false, "message" => "Correo no proporcionado"]);
    exit;
}

// Mensaje de depuración
error_log("Correo recibido: " . $email);

$query = "SELECT doctores.id AS doctor_id 
          FROM usuarios 
          INNER JOIN doctores ON usuarios.id = doctores.usuario_id 
          WHERE usuarios.email = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($doctor_id);
$stmt->fetch();

if ($doctor_id) {
    echo json_encode(["success" => true, "doctor_id" => $doctor_id]);
} else {
    // Mensaje de depuración
    error_log("No se encontró un doctor para el correo: " . $email);
    echo json_encode(["success" => false, "message" => "No se encontró un doctor con ese correo"]);
}

$stmt->close();
$conexion->close();
?>
