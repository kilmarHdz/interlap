<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Habitaciones</title>
    <script type='text/javascript' src='./assets/js/habitaciones/dataTableConfig_esp.js'></script>
    <script type="text/javascript" src="./assets/js/habitaciones/eliminar_habitacion.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Habitaciones</h2>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vFormAddHabitacion" class="btn-primary">Agregar Habitación</a>
                <a href="index.php?acc=vUbicacionesHabitaciones" class="btn-secondary">Ubicaciones de Habitación</a>
            </div>
            <table class="crud display">
                <thead>
                    <tr>
                        <th>ID</th>

                        <th>Ubicación</th>

                        <th>Número</th>

                        <th>Estado</th>

                        <th>Tipo</th>

                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $contador = 1;
                    while ($datos1 = $resultado1->fetch_array()) {

                        $id = $datos1['id'];

                        $nombre = $datos1['numero'];

                        $ubicacion = $datos1['ubicacion'];

                        $estado = $datos1['estado'];

                        $tipo = $datos1['tipo'];

                        echo "<tr>";

                        echo "<td>" . $contador . "</td>";

                        echo "<td>";

                        echo $ubicacion;

                        echo "</td>";

                        echo "<td>";

                        echo $nombre;

                        echo "</td>";



                        echo "<td>";

                        if ($estado == "Disponible") {

                            echo "<label style='color: #4DE138;'><b>" . $estado . "</b></label>";
                        } else {

                            echo "<label style='color: #E13838;'><b>" . $estado . "</b></label>";
                        }



                        echo "</td>";
                        echo "<td>" . ucfirst($tipo) . "</td>";
                        echo "<td>";

                        echo "<a href='index.php?acc=vFormModHabitacion&id=" . $datos1['id'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_habitacion('" . $contador . "','" . $datos1['id'] . "')><img src='./assets/images/trash.png'/></a> ";

                        echo "</td>";

                        echo "</tr>";



                        $contador++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>