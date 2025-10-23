<?php
// Conexión a la base de datos
$mysqli = new mysqli("localhost", "root", "", "psicapp");

// Verificar conexión
if ($mysqli->connect_error) {
    die("Error en la conexión: " . $mysqli->connect_error);
}

// Obtener el término de búsqueda
$searchTerm = $_GET['search'];

// Consulta para buscar doctores por especialidad o ubicación
$query = $mysqli->prepare("SELECT d.id, u.nombre, d.especialidad, d.ubicacion 
                           FROM doctores d 
                           JOIN usuarios u ON d.usuario_id = u.id 
                           WHERE d.especialidad LIKE CONCAT('%', ?, '%') 
                              OR d.ubicacion LIKE CONCAT('%', ?, '%')");
$query->bind_param("ss", $searchTerm, $searchTerm);
$query->execute();
$result = $query->get_result();

$doctores = [];
while ($row = $result->fetch_assoc()) {
    $doctores[] = $row;
}

echo json_encode(["success" => true, "doctores" => $doctores]);

$mysqli->close();
?>
