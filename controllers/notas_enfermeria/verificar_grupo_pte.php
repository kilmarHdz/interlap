<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    $query = $_GET['query'];

    // Ejecutar la consulta
    $result = $conx->query($query);

    // Verificar si hubo algún error en la consulta
    if (!$result) {
        die("Error en la consulta: " . $conx->error);
    }

    // Obtener el resultado de la consulta
    $row = $result->fetch_row();
    $count = $row[0];

    // Devolver el resultado como JSON
    header('Content-Type: application/json');
    echo json_encode($count);
?>