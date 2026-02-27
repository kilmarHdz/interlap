<?php
$servername = "localhost";  // Nombre del servidor de la base de datos
$username = "root";      // Nombre de usuario de la base de datos
$password = "";   // Contraseña de la base de datos
$dbname = "bariatr5_interlap2023";      // Nombre de la base de datos

// Crear una conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$menus = "select * from menu_items where id_parent is null";
$result = $conn->query($menus);

// Mostrar resultados
if ($result->num_rows > 0) {
    foreach ($result as $row) {
        $id_menu = $row['id'];
        echo $row['nombre'] . "<br>";
        $submenus = "select * from menu_items where id_parent = '$id_menu'";
        $result2 = $conn->query($submenus);
        foreach ($result2 as $row2){
            echo "-->".$row2['nombre']."<br />";
        }
    }
} else {
    echo "No se encontraron resultados.";
}

// Cerrar la conexión
$conn->close();
?>
