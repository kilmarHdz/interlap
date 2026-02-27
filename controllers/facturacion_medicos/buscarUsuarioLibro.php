<style>
    .lista-usuarios {
        list-style-type: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        width: 300px;
    }

    .lista-usuarios li {
        padding: 8px;
        cursor: pointer;
    }
</style>
<?php
require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mLibros.php");
$obj = new mLibros();

if (isset($_POST['usuario'])) {
    $query = $_POST['usuario'];
    $result = $obj->buscarUsuarioLibroContProcesadas($conx, $query);
    if (mysqli_num_rows($result) > 0) {
        echo "<ul class='lista-usuarios'>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<li onclick=\"seleccionarUsuarioLibroContProcesadas('" . $row['login'] . "', '" . $row['nombre'] . "')\">" . $row['login'] . " - " . $row['nombre'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No se encontraron usuarios.</p>";
    }
}
