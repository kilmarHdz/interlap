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
    <title>INTERLAP | Ver detalle Indicaciones</title>
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/vernew.css">
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {

                if ($numinfo == 0) {
                    echo "<div class='form-title'>No existe este Grupo de Indicaciones</div>";
                } else {
                    while ($datoss = $resultado1->fetch_array()) {

                        $id_grupo = $datoss['id'];

                        $fecha = $datoss['fecha'];

                        $nombre = $datoss['nombre'];

                        $fechayabuena = fechaok($fecha);
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>Grupo de Indicaciones <?php echo $nombre; ?></span>
                        </div>
                        <div class="form-label" align='center'>Grupo del <?php echo $fechayabuena; ?></div>
                    </div>
                    <?php
                    $resultado3 = $obj->ObtenerIndicacionesGrupoID($conx, $id_grupo);

                    $resindicaciones = $obj->ObtenerCantIndicacionesGrupoID($conx, $id_grupo);
                    if ($resindicaciones < 1) {
                        echo "<div class='form-title'>No se han ingresado Indicaciones para este grupo</div>";
                    } else {
                    ?>
                        <div class="contenedortabla">
                            <div class="form-title">Medidas Generales</div>
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>Indicaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'medidas');
                                        while ($datos = $resultado4->fetch_array()) {
                                            $id = $datos['id'];
                                            $indicacion = $datos['nombre'];

                                            echo "<td class='ancho'>";
                                            echo $indicacion;
                                            echo "</td>";
                                        }
                                        ?>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="form-title">Medicamentos</div>
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>Indicaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'medicamento');
                                        while ($datos = $resultado4->fetch_array()) {
                                            $id = $datos['id'];
                                            $indicacion = $datos['nombre'];
                                            echo "<td class='ancho'>";
                                            echo $indicacion;
                                            echo "</td>";
                                        }
                                        ?>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="form-title">Exámenes de Laboratorio</div>
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>Indicaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        $resultado5 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'examen');

                                        while ($datos = $resultado5->fetch_array()) {
                                            $id = $datos['id'];
                                            $indicacion = $datos['nombre'];
                                            echo "<td class='ancho'>";
                                            echo $indicacion;
                                            echo "</td>";
                                        }
                                        ?>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="form-title">Exámenes de Gabinete</div>
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>Indicaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <?php
                                        $resultado6 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'gabinete');
                                        while ($datos = $resultado6->fetch_array()) {
                                            $id = $datos['id'];
                                            $indicacion = $datos['nombre'];
                                            echo "<td class='ancho'>";
                                            echo $indicacion;
                                            echo "</td>";
                                        }
                                        ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    }
                    ?>
            <?php
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>