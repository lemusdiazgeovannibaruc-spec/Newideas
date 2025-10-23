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

// Obtener los datos enviados desde la aplicación
$input = file_get_contents("php://input");
$data = json_decode($input, true);

$doctor_id = $data['doctor_id'] ?? null;
$paciente_id = $data['paciente_id'] ?? null;
$fecha = $data['fecha'] ?? null;
$hora_inicio = $data['hora_inicio'] ?? null;
$hora_fin = $data['hora_fin'] ?? null;

// Validar datos obligatorios
if (!$doctor_id || !$paciente_id || !$fecha || !$hora_inicio || !$hora_fin) {
    echo json_encode(["success" => false, "message" => "Faltan datos obligatorios"]);
    exit();
}

// Verificar si el horario ya está reservado
$sql_check = "SELECT * FROM citas WHERE doctor_id = ? AND fecha = ? AND hora_inicio = ? AND hora_fin = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("isss", $doctor_id, $fecha, $hora_inicio, $hora_fin);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "El horario ya está reservado."]);
    exit();
}

// Insertar la cita en la base de datos
$sql_insert_cita = "INSERT INTO citas (doctor_id, paciente_id, fecha, hora_inicio, hora_fin) VALUES (?, ?, ?, ?, ?)";
$stmt_insert_cita = $conn->prepare($sql_insert_cita);
$stmt_insert_cita->bind_param("iisss", $doctor_id, $paciente_id, $fecha, $hora_inicio, $hora_fin);

if ($stmt_insert_cita->execute()) {
    // Eliminar el horario de la tabla horarios_disponibles
    $sql_delete_horario = "DELETE FROM horarios_disponibles WHERE doctor_id = ? AND fecha = ? AND hora_inicio = ? AND hora_fin = ?";
    $stmt_delete_horario = $conn->prepare($sql_delete_horario);
    $stmt_delete_horario->bind_param("isss", $doctor_id, $fecha, $hora_inicio, $hora_fin);
    if ($stmt_delete_horario->execute()) {
        echo json_encode(["success" => true, "message" => "Cita creada y horario eliminado exitosamente"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al eliminar el horario disponible"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Error al crear la cita"]);
}

// Cerrar conexiones
$stmt_check->close();
$stmt_insert_cita->close();
$conn->close();
?>
