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
    <title>INTERLAP | Notas de Enfermería</title>
    <script type="text/javascript" src="./assets/js/notas_enfermeria/borrar_grupo_notas.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/notas_enfermeria/notas_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<label class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></label>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="form-title">
                        Notas de Enfermería de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b>
                    </div>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 725, objectHeight: 375 } )"
                            class="btn-primary">VER EXPEDIENTE
                        </a>
                        <a href="index.php?acc=vFormAddGrupoNotas&pid=<?php echo $pid ?>" class="btn-secondary">NUEVO GRUPO</a>
                    </div>
                    <?php
                    if ($resgetcuestionarios == 0) {
                        echo "<div class='form-title'><b>Sin Grupos de Notas de Enfermería</b></div><br/>";
                    } else {
                        echo "<div class='form-label' align='center'>Mostrando " . $resgetcuestionarios . " Grupo(s) de Notas de Enfermería para este paciente</div><br/>";
                        $contadorr = $resgetcuestionarios;
                        ?>
                        <div class="contenedorinfo">
                            <?php
                            while ($datoss = $resultado2->fetch_array()) {
                                $idcirugia = $datoss['id'];
                                $fechacirugia = $datoss['fechacirugia'];
                                $tipodecirugia = $datoss['tipodecirugia'];
                                $fechayabuena = fechaok($fechacirugia);

                                $habitacion = $datoss['habitacion'];
                                $datos = <<<DATOS
                                <div class='segundo'>
                                    <form method="post" action="views/notas_enfermeria/vNotasPDF.php" target="_blank">
                                        <input type="hidden" name="proced" id="proced" value="$idcirugia">
                                        <div style='font-size:16px;'><a href='index.php?acc=vGrupoNotas&proced=$idcirugia'>$contadorr- Grupo de Notas del $fechayabuena</a>
                                            <a href='index.php?acc=vFormModGrupoNotas&id=$idcirugia'><img src='./assets/images/editmini.png'/></a>
                                            <input type="image" src="./assets/images/pdfmini.png" value="GENERAR PDF">
                                            <a href='javascript: void(0);' onclick=borrar_grupo_notas('$contadorr','$idcirugia')>
                                                <img src='./assets/images/trash.png'/>
                                            </a>
                                        </div>
                                    </form>
                                    <div class="tipocirugia">
                                        <label class='form-label'>$tipodecirugia</label>
                                    </div>
                                    <div class="habitacion">
                                        <label class='form-label'>Habitacion: $habitacion</label>
                                    </div>
                                </div>
                                DATOS;
                                echo $datos;
                                $contadorr--;
                            }
                            ?>
                        </div>
                        <?php
                    }
                    ?>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>