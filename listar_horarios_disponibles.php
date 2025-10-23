<?php
header('Content-Type: application/json');

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'psicapp');

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Error en la conexión a la base de datos']));
}

// Validar el parámetro doctor_id
if (!isset($_GET['doctor_id']) || empty($_GET['doctor_id'])) {
    echo json_encode(['success' => false, 'message' => 'Falta el parámetro doctor_id']);
    exit;
}

$doctor_id = intval($_GET['doctor_id']);

// Consultar horarios disponibles
$sql = "SELECT id, fecha, hora_inicio, hora_fin FROM horarios_disponibles WHERE doctor_id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('i', $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

$horarios = [];

while ($row = $result->fetch_assoc()) {
    $horarios[] = $row;
}

if (count($horarios) > 0) {
    echo json_encode(['success' => true, 'horarios' => $horarios]);
} else {
    echo json_encode(['success' => false, 'message' => 'No hay horarios disponibles']);
}

$stmt->close();
$conexion->close();
?>
