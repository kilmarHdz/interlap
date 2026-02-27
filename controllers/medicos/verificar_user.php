<?php
    require_once("../../models/conexion-latin1.php");

    // Obtener el nombre de usuario desde el parámetro GET
    $user = $_GET['user'];

    // Ejecutar la consulta SQL
    $query = "SELECT login FROM medicos WHERE login='$user' UNION SELECT login FROM usuarios WHERE login='$user'";
    $resultado = mysqli_query($conx, $query);

    // Obtener el número de filas devuelto por la consulta
    $numFilas = mysqli_num_rows($resultado);

    // Devolver el número de filas como respuesta
    echo $numFilas;
?>