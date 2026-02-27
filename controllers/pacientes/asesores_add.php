<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php

// Conexión a la base de datos
$mysqli = new mysqli("db", "root", "root", "bariatr5_interlap");

// Término de búsqueda proporcionado por el usuario
$term = $_GET['term'];

// Consulta a la base de datos utilizando LIKE para buscar coincidencias parciales
$sql = "SELECT * FROM usuarios WHERE admin='s' AND login != 'admin' AND nombre LIKE '%{$term}%' ORDER BY nombre ASC";

// Ejecutar la consulta y obtener los resultados
$resultado = $mysqli->query($sql);

// Crear un array con los resultados
$resultados = array();
while ($fila = $resultado->fetch_assoc()) {
    $resultados[] = array(
        'id' => $fila['id'],
        'value' => $fila['nombre']
    );
}

// Cerrar la conexión y liberar los resultados
$resultado->close();
$mysqli->close();

// Devolver los resultados en formato JSON
echo json_encode($resultados);
?>