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
    <title>INTERLAP | Indicaciones Conjuntas</title>
    <script type="text/javascript" src="./assets/js/indicaciones_auto/borrar_indicacion_conjunta.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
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
                            <span>Grupo de indicaciones <b><?php echo $nombre ?></b></span>
                        </div>
                        <div class="form-label" align='center'>
                            <span class="form-label">Grupo del <?php echo $fechayabuena; ?></span>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=vIndicacionesConjuntas' class="btn-primary">Regresar a Indicaciones Con.</a>
                        </div>
                    </div>
                    <div class="contenidoabajo">
                        <?php
                        $resultado3 = $obj->ObtenerIndicacionesGrupoID($conx, $id_grupo);
                        $resindicaciones = $obj->ObtenerCantIndicacionesGrupoID($conx, $id_grupo);
                        if ($resindicaciones < 1) {
                            echo <<<CONTENT
                                <div class='action-buttons'>
                                    <a onclick=window.location='index.php?acc=vFormAddIndicacionesCon&id=$id_grupo' class='btn-secondary'>AGREGAR INDICACIONES</a>
                                </div>
                                <div class='form-title'>No se han ingresado Indicaciones Conjuntas para este Grupo.</div><br />
                            CONTENT;
                        } else {
                        ?>
                            <div class="action-buttons">
                                <a onclick="window.location='index.php?acc=vFormAddIndicacionesCon&id=<?php echo $id_grupo ?>'" class="btn-secondary">NUEVA INDICACION</a>
                            </div>
                            <div class="contenidomas">
                                <div class="form-title">
                                    <span>Medidas Generales</span>
                                </div>
                                <div class="contenedortable">
                                    <table class="crud">
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'medidas');

                                            while ($datos = $resultado4->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['nombre'];



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5 || $rol == 6) {

                                                    echo <<<ACC
                   
                                                               <a href='index.php?acc=vFormModIndicacionConjunta&id=$id&proced=$id_grupo'><img src='./assets/images/editmini.png'/></a>
                   
                                                               <a href='javascript: void(0);' onclick=borrar_indicacion_conjunta('$id')><img src='./assets/images/trash.png'/></a>
                                                           ACC;
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <br>
                                    <div class="form-title">
                                        <span>Medicamentos</span>
                                    </div>
                                    <table class="crud">
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'medicamento');

                                            while ($datos = $resultado4->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['nombre'];



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5) {

                                                    echo <<<ACC
                
                                                                    <a href='index.php?acc=vFormModIndicacionConjunta&id=$id&proced=$id_grupo'><img src='./assets/images/editmini.png'/></a>
                
                                                                    <a href='javascript: void(0);' onclick=borrar_indicacion_conjunta('$id')><img src='./assets/images/trash.png'/></a>
                
                                                                ACC;
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <br>
                                    <div class="form-title">
                                        <span>Exámenes de Laboratorio</span>
                                    </div>
                                    <table class="crud">
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado5 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'examen');

                                            while ($datos = $resultado5->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['nombre'];



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5) {

                                                    echo <<<ACC
            
                                                                <a href='index.php?acc=vFormModIndicacionConjunta&id=$id&proced=$id_grupo'><img src='./assets/images/editmini.png'/></a>
            
                                                                <a href='javascript: void(0);' onclick=borrar_indicacion_conjunta('$id')><img src='./assets/images/trash.png'/></a>
            
                                                            ACC;
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <br>
                                    <div class="form-title">
                                        <span>Exámenes de Gabinete</span>
                                    </div>
                                    <table class="crud">
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado6 = $obj->ObtenerIndicacionesGrupoTipo($conx, $id_grupo, 'gabinete');

                                            while ($datos = $resultado6->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['nombre'];



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5) {

                                                    echo <<<ACC
            
                                                                <a href='index.php?acc=vFormModIndicacionConjunta&id=$id&proced=$id_grupo'><img src='./assets/images/editmini.png'/></a>
            
                                                                <a href='javascript: void(0);' onclick=borrar_indicacion_conjunta('$id')><img src='./assets/images/trash.png'/></a>
            
                                                            ACC;
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- contenedortable -->
                            </div>
                        <?php
                        }
                        ?>
                    </div>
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