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
    <title>INTERLAP | Ver Citas</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/citas/borrar_cita.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/citasnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];
                if ($respexistencia == 0) {
                    echo "<div class='form-title'><span>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></span></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>Citas - Cirugías de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=exp&pid=<?php echo $pid; ?>' class="btn-primary">VER EXPEDIENTE</a>
                            <a href='index.php?acc=vFormAddCita&pid=<?php echo $pid; ?>' class="btn-secondary">AGREGAR CITA</a>
                        </div>
                        <div class="form-label" align='center'>
                            <?php echo "<span>Mostrando $resver Citas</span>"; ?>
                        </div>
                    </div>
                    <div class="contenidotodo">
                        <?php
                        if ($resver == 0) {
                            echo "<div class='form-title'>No hay Citas programadas</div><br/>";
                        } else {
                            // echo "<div class='form-label' align='center'><span>Mostrando $resver Citas</span></div>";
                            $contador = $resver;
                            while ($datos = $resultado2->fetch_array()) {
                                $fechainicio = substr($datos['start_date'], 0, 10);
                                $horainicio = substr($datos['start_date'], 11, 5);
                                $horafin = substr($datos['end_date'], 11, 5);
                                $medico = $datos['medico'];
                                $modo = $datos['modo'];
                                $motivo = $datos['motivo'];
                                $id_evento = $datos['event_id'];
                                if ($medico != "") {
                                    $estemedico = unresmas(mysqli_query($conx, "select nombre from medicos where login='$medico'"), 0);
                                } else {
                                    $estemedico = "";
                                }
                        ?>
                                <div class="tarjetas">
                                    <?php
                                    $fecha2 = fechaok($fechainicio);
                                    ?>
                                    <div class="contenido">
                                        <span class="form-label"><?php echo "$contador - $fecha2" ?></span>
                                        <span class="form-label cursiva-gris"><?php echo "Dr(a). $estemedico" ?></span>
                                        <span class="form-label"><?php echo "$horainicio - $horafin" ?></span>
                                        <span class="form-label">Tipo: <?php echo $modo ?></span>
                                        <?php
                                        if ($datos['realizada'] == "n") {
                                            echo "Status: Pendiente de Asistencia";
                                        } else {
                                            echo "Status: Asistió";
                                        }
                                        if ($motivo != "") {
                                            echo "<br />" . strtoupper($motivo);
                                        }
                                        if ($datos['realizada'] == "n") {
                                        ?>
                                            <div class="btn">
                                                <a href='index.php?acc=vFormModCita&event_id=<?php echo $id_evento ?>'><img src='./assets/images/recetas_modif.png' /></a>
                                                <a href='javascript:void(0);' onclick="borrar_cita('<?php echo $contador; ?>','<?php echo $id_evento; ?>')">
                                                    <img src='./assets/images/recetas_borrar.png' />
                                                </a>
                                                <a href='index.php?acc=vFormAddHonorarioCita&cita=<?php echo $id_evento ?>'
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })"
                                                    class="btn-asistencia">Asistió</a>
                                            </div>
                                        <?php
                                        } else {
                                            echo "<div class='btn'>";
                                                echo "<a href='#' onclick=borrar_cita('" . $contador . "','" . $datos['event_id'] . "')><img src='./assets/images/recetas_borrar.png'/></a>
                                                <a href='index.php?acc=vHonorarioCita&id=0&pid=$pid&id_evento=$id_evento'><img src='./assets/images/dc.png' border='0' width='25' height='25' /></a>";
                                            echo "</div>";
                                        }
                                        ?>
                                    </div>
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>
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

</html>