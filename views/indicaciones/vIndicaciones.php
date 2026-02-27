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
    <title>INTERLAP | Indicaciones</title>
    <script type="text/javascript" src="./assets/js/indicaciones/indicaciones.js"></script>

    <script type="text/javascript" src="./assets/js/indicaciones/borrar_grupo_indicaciones.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/indicaciones_new2.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div align='center' class="form-title">Indicaciones Médicas de <?php echo "<b>$nombre1 $nombre2 $apellido1 $apellido2</b>"; ?></div>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        <a href='index.php?acc=vFormAddGrupoIndicaciones&pid=<?php echo $pid ?>' class="btn-secondary">NUEVAS INDICACIONES</a>
                        <a href='javascript: void(0);' onclick="clonar_grupo_indicaciones('<?= htmlspecialchars($pid, ENT_QUOTES) ?>');" class="btn-primary">
                            COPIAR ULTIMAS INDICACIONES
                        </a>
                    </div>
                    <?php
                    if ($resgetcuestionarios == 0) {
                        echo "<div><b>Sin Grupos de Indicaciones</b></div><br/>";
                    } else {
                        echo "<div align='center' class='form-title'>
                            Mostrando " . $resgetcuestionarios . " Grupos de Indicaciones para este paciente
                        </div><br/>";
                        $contadorr = $resgetcuestionarios;
                        while ($datoss = $resultado2->fetch_array()) {
                            $idcirugia = $datoss['id'];
                            $fechacirugia = $datoss['fechacirugia'];
                            $tipodecirugia = $datoss['tipodecirugia'];
                            $fechayabuena = fechaok($fechacirugia);
                            $estecirujano = $datoss['cirujanoprincipal'];

                            if ($estecirujano != "") {
                                $nombrecirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$estecirujano'"), 0);
                            } else {
                                $nombrecirujano = "";
                            }
                            $btn = '';
                            $btn2 = '';
                            //modificar
                            if ($rol == 1 || $rol == 2 || $rol == 10 || $rol == 5) {
                                $btn = <<<DEL
                                    <a href='index.php?acc=vFormModGrupoIndicaciones&id=$idcirugia'>
                                        <img src='./assets/images/editmini.png'/>
                                    </a>
                                DEL;
                            }
                            //eliminar
                            if ($rol == 1 || $rol == 2 || $rol == 10) {

                                $btn2 = <<<DEL
                                    <a href='javascript: void(0);' onclick=borrar_grupo_indicaciones_medicas('$contadorr','$idcirugia')><img src='./assets/images/trash.png'/></a>
                                DEL;
                            }
                    ?>
                            <div class="contenedor-form">
                                <form method="post" action="./views/indicaciones/vIndicacionesPDF.php" target="_blank">
                                    <div class="form-info">
                                        <input type="hidden" name="proced" id="proced" value="<?php echo $idcirugia ?>">
                                        <a href='index.php?acc=vGrupoIndicaciones&proced=<?php echo $idcirugia ?>' style="text-decoration: none;"><?php echo "$contadorr- Indicaciones del $fechayabuena" ?></a>
                                        <?php echo $btn ?>
                                        <input type="image" src="./assets/images/pdfmini.png" value="GENERAR PDF" width="25px" height="25px">
                                        <?php echo $btn2 ?>
                                        <label class="form-label">Motivo: <?php echo $tipodecirugia ?></label>
                                        <label class="form-label">Médico: <?php echo $nombrecirujano ?></label>
                                    </div>
                                </form>
                            </div>
                    <?php
                            $contadorr--;
                        }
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