<?php

require_once(__DIR__ . "/../../models/conexion-latin1.php");



$query = $_GET['query'];



if (array_key_exists('query', $_GET)) {
    // Ejecutar la consulta

    $result = $conx->query($query);



    // Verificar si hubo algún error en la consulta

    if (!$result) {

        die("Error en la consulta: " . $conx->error);
    }



    // Obtener la cantidad de registros

    $numRows = $result->num_rows;



    // Crear un array con la cantidad de registros

    $response = array(

        "numRows" => $numRows

    );



    // Devolver la respuesta como JSON

    header('Content-Type: application/json');

    echo json_encode($response);
}else{
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>
