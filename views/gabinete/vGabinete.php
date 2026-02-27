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
    <title>INTERLAP | Gabinete</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/gabinete/borrar_orden_gabinete.js"></script>
    <script type="text/javascript" src="./assets/js/gabinete/search_estudios_gab.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/gabinete/gabinetenew.css">
      
<script>
    // Función para abrir un iframe responsivo con highslide
    function openResponsiveHighslide(element, options) {
        // Calcular tamaño basado en la ventana actual
        const screenWidth = window.innerWidth;
        const screenHeight = window.innerHeight;

        // Ajustar el tamaño a porcentajes de la pantalla
        const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
        const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

        // Abrir el iframe con los nuevos valores
        return hs.htmlExpand(element, {
            objectType: options.objectType || 'iframe',
            width: width,
            height: height
        });
    }
</script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
                    if ($resver == 0) {
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                <span>No hay Estudios de Gabinete para <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                                <a href='index.php?acc=vFormAddEstudioGabinete&pid=<?php echo $pid ?>' class="btn-secondary">AGREGAR ESTUDIO GAB.</a>
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                <span>Estudios de Gabinete para <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                                <a href='index.php?acc=vFormAddEstudioGabinete&pid=<?php echo $pid ?>' class="btn-secondary">AGREGAR ESTUDIO GAB.</a>
                            </div>
                        </div>
                        <?php
                        echo <<<SEARCH
                            <div class="container">
                                Buscar: <input type="text" class="my-input" name="search_estudio" id="search_estudio" size="30" onkeyup="lookup_search_estudio(this.value, $pid);" onblur="fill_search_estudio(this.value);" />
                                <div class="suggestionsBox" id="suggestions_search_estudio" style="display: none;">
                                    <div class="suggestionList" id="autoSuggestionsList_search_estudio">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        SEARCH;
                        $contador = $resver;
                        while ($datos = $resultado2->fetch_array()) {
                            $fecha = $datos['fecha'];
                            $ordenid = $datos['ordenid'];
                            $datosclinicos = $datos['datosclinicos'];
                            $esteuser = $datos['usuario'];
                            $resultado3 = $obj->ObtenerNombreUser($conx, $esteuser);
                            $resnombreusuario = $obj->ObtenerCantNombreUser($conx, $esteuser);

                            if ($resnombreusuario > 0) {
                                while ($esteusuario = $resultado3->fetch_array()) {
                                    $nombre = $esteusuario['nombre'];
                                    $apellido = $esteusuario['apellido'];
                                    $mostrarusuario = $nombre . " " . $apellido;
                                }
                            } else {
                                $mostrarusuario = "";
                            }
                            $resultado4 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);
                            $resultado5 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);
                            $cantdatosexamen = $obj->ObtenerCantExamenesOrdenGabinete($conx, $ordenid);
                            if ($cantdatosexamen < 1) {
                                echo "<div class='form-label'><span>Esta Orden no posee ningún Estudio</span></div>";
                            } else {
                                while ($data = $resultado4->fetch_array()) {
                                    $examen = $data['examen'];
                                    $resultado = $data['resultado'];
                                    $texto = $data['texto'];
                                    $vc = $data['vc'];
                                    $vt = $data['vt'];
                                    $fev1 = $data['fev1'];
                                    $fev1vc = $data['fev1vc'];
                                    $fe = $data['fe'];
                                    $fa = $data['fa'];
                                    $mv = $data['mv'];
                                    $pv = $data['pv'];
                                    $hp = $data['hp'];
                                }
                                $fecha2 = fechaok($fecha);
                                echo "<div class='primero'>";
                                    echo "<div>";
                                    echo "<b>$contador - $examen - $fecha2</b>";
                                    echo "<b> Estudio ID: $ordenid</b><br/> ";
                                    echo "<b class='cursiva-gris' style='margin-right: 150px;'>Dr. $mostrarusuario</b>";
                                    echo " <img src='./assets/img/searchbar.png' id='buttshow" . $contador . "' onclick=\"cambio_gabs('estadiv" . $contador . "')\" class='' style='cursor: pointer; width: 20px; height: 20px;'> ";                                    
                                    if ($rol == 1 || $rol == 4 || $user == "griselb") {
                                        echo " <a href='index.php?acc=vFormModGabinete&ordenid=" . $ordenid . "'><img src='./assets/images/recetas_modif.png'/></a>";
                                    }
                                    if ($rol == 1 || $rol == 4 || $user == "griselb") {
                                        echo " <a href='#' onclick=borrar_orden_gabinete('" . $contador . "','" . $ordenid . "')><img src='./assets/images/recetas_borrar.png'/></a> ";
                                    }
                                    echo <<<print
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirOrdenGabinete&ordenid=$ordenid', 'impordrayx',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')">
                                                    <img src='./assets/images/print.png' border='0'/>
                                                </a>
                                            print;
                                    if($rol == 1 || $rol == 4 || $user == "griselb"){
                                        echo '<a href="./views/gabinete/img.php?pid=' . $pid . '&ordenid='.$ordenid.'" onclick="return openResponsiveHighslide(this, { objectType: \'iframe\', minWidth: 850, minHeight: 500 })"><img src="./assets/images/exp_fotos.png" style="cursor: pointer; width: 30px; height: 30px;"/></a>';
                                        $imagenes_icon = "<a href='index.php?acc=vImagenesGabinete&pid=$pid&ordenid=$ordenid'><img src='./assets/img/iconos-exp/imagenes.png' border='0' style='cursor: pointer; width: 30px; height: 30px;'></a>";
                                        echo $imagenes_icon;
                                    }
                                    echo "</div>";
                                echo "</div>";
                                echo <<<contenido
                                    <div id='estadiv$contador' class='oculto'>
                                        <div class='contenedorinfo'>
                                            <u class='form-label'>Datos Clínicos del paciente en este Estudio:</u>
                                            $datosclinicos
                                            <br>
                                            <b>Examen: </b>
                                contenido;
                                while ($data = $resultado5->fetch_array()) {
                                    $examen = $data['examen'];
                                    $resultado = $data['resultado'];
                                    $texto = $data['texto'];
                                    $vc = $data['vc'];
                                    $vt = $data['vt'];
                                    $fev1 = $data['fev1'];
                                    $fev1vc = $data['fev1vc'];
                                    $fe = $data['fe'];
                                    $fa = $data['fa'];
                                    $mv = $data['mv'];
                                    $pv = $data['pv'];
                                    $hp = $data['hp'];
                                    if ($examen == "Espirometria") {
                                        echo "<b>" . $examen . "</b> <u>Nota:</u> " . $texto . "<br />";
                                        echo "<u>Detalle:</u> " . $resultado . "<br />";
                                        echo "<u>VT</u> <b>" . $vt . "</b> - <u>VC</u> <b>" . $vc . "</b> - <u>FEV1</u> <b>" . $fev1 . "</b> - <u>FEV1/VC</u> <b>" . $fev1vc . "</b><br /><br />";
                                    }else {
                                        if ($examen == "Ecocardiograma") {
                                            echo "<b>" . $examen . "</b> <u>Nota:</u> " . $texto . "<br />";
                                            echo "<u>Problemas valvulares:</u> " . $pv . "<br />";
                                            echo "<u>Hipertensión pulmonar:</u> " . $hp . "<br />";
                                            echo "<u>Detalle:</u> " . $resultado . "<br />";
                                            echo "<u>Fracción de eyección:</u> <b>" . $fe . " %</b> - <u>Fracción de acortamiento</u> <b>" . $fa . " %</b> - <u>Masa Ventricula Izquierda:</u> <b>" . $mv . " </b>g/m2<br /><br />";
                                        } else {
                                            echo "<b>" . $examen . "</b><br />";
                                            echo "<u>Nota:</u> " . $texto . "<br />";
                                            echo "<u>Resultado:</u> " . $resultado . "<br /><br />";
                                        }
                                    }//if de examenes
                                }
                                echo <<<contenido
                                        </div>
                                    </div>
                                contenido;
                                $contador = $contador - 1;
                            }
                        }
                        ?>
            <?php
                    }
                }
            }else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>