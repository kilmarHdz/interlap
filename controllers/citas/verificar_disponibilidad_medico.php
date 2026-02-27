<?php
require_once(__DIR__ . "/../../models/conexion-latin1.php");

$data = json_decode(file_get_contents("php://input"), true);

$medico = $data['medico'] ?? '';
$desde = $data['desde'] ?? '';
$hasta = $data['hasta'] ?? '';

if (!$medico || !$desde || !$hasta) {
    http_response_code(400);
    echo json_encode(["error" => "Faltan datos"]);
    exit;
}

$stmt = $conx->prepare("
    SELECT COUNT(*) AS numRows 
    FROM events 
    WHERE medico = ? 
      AND ((tipo = 'Cita' AND modo = 'Presencial') OR tipo = 'Cirugia')
      AND start_date < ? AND end_date > ?
      AND realizada != 's'
");
$stmt->bind_param("sss", $medico, $hasta, $desde);

$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

echo json_encode(["numRows" => $row['numRows']]);
