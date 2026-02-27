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
    <title>INTERLAP | Ubicacion de habitaciones</title>
    <script type='text/javascript' src='./assets/js/habitaciones/dataTableConfig_ubi.js'></script>

    <script type="text/javascript" src="./assets/js/habitaciones/eliminar_ubicacion.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Ubicaciones de Habitaciones</div>
            <div class="action-buttons">
                <a href="index.php?acc=vHabitaciones" class="btn-primary">Volver a Habitaciones</a>

                <a href="index.php?acc=vFormAddUbicacion" class="btn-secondary">Agregar Ubicación</a>
            </div>
            <div class="contenedortable">
                <table class="crud display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        while ($datos = $resultado1->fetch_array()) {

                            $id = $datos['id'];

                            $ubicacion = $datos['ubicacion'];



                            echo "<tr>";

                            echo "<td>" . $contador . "</td>";

                            echo "<td>";

                            echo $ubicacion;

                            echo "</td>";

                            echo "<td>";

                            echo "<a href='index.php?acc=vFormModUbicacion&id=" . $datos['id'] . "'><img src='./assets/images/editmini.png'/></a>";



                            $recon = $obj->ObtenerCantHabitacionesUbicacion($conx, $id);

                            if ($recon == 0) {

                                echo "<a href='javascript:void(0);' onclick=borrar_ubicacion_hab('" . $contador . "','" . $datos['id'] . "')><img src='./assets/images/trash.png'/></a> ";
                            }

                            echo "</td>";

                            echo "</tr>";



                            $contador++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>