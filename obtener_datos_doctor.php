<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";
$password = "";
$dbname = "psicapp";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión: " . $conn->connect_error]);
    exit();
}

// Recibir el ID del doctor desde el frontend
$doctor_id = $_GET['doctor_id'];

$consulta = "SELECT nombre, foto_perfil FROM usuarios WHERE id = ? AND rol = 'doctor'";
$stmt = $conn->prepare($consulta);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (!empty($row['foto_perfil'])) {
        echo json_encode([
            "success" => true,
            "nombre" => $row['nombre'],
            "foto_perfil" => $row['foto_perfil'] // Foto en Base64
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Foto de perfil no disponible"
        ]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Doctor no encontrado"]);
}


$stmt->close();
$conn->close();
?>
