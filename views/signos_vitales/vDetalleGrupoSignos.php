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
    <title>INTERLAP | Detalles </title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/ingreso_egreso/highslide.js'></script>
    <script type="text/javascript">
        /* hs.graphicsDir = './assets/highslide/graphics'; */
        hs.outlineType = 'rounded-white';
        hs.wrapperClassName = 'no-footer no-move';
        hs.allowSizeReduction = false;
        hs.showCredits = false;
        hs.preserveContent = false;
        hs.align = 'center';
        hs.lang = {
            closeText: 'CERRAR',
            loadingText: 'Cargando...'
        };
    </script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/signos_vitales/detalle_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('proced', $_GET) && $_GET['proced'] != "") {
                $idGrupoSignos = trim($_GET['proced']);

                $idGrupoSignos = (int)($idGrupoSignos);



                if ($numInfoGrupo == 0) {
                    echo "<div class='form-title'>No existe este Grupo<br /></div>";
                } else {

                    while ($datosGrupoSignos = $infoGrupo->fetch_array()) {

                        $pid = $datosGrupoSignos['pid'];

                        $fechaGrupoSignos = $datosGrupoSignos['fechacirugia'];

                        $tipoCirugia = $datosGrupoSignos['tipodecirugia'];

                        $habitacion = $datosGrupoSignos['habitacion'];



                        $fechaFormato = fechaok($fechaGrupoSignos);
                    }



                    $existenciaPaciente = $signosVitales->obtenerDatosPaciente($conx, $pid);



                    while ($datosPaciente = $existenciaPaciente->fetch_array()) {

                        $nombre1 = $datosPaciente['nombre1'];

                        $nombre2 = $datosPaciente['nombre2'];

                        $apellido1 = $datosPaciente['apellido1'];

                        $apellido2 = $datosPaciente['apellido2'];

                        $fechanac = $datosPaciente['fechanac'];
                    }
                    $nombrePaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">Grupo de Signos de <b><?php echo $nombrePaciente ?></b></div>
                        <div class="form-label" align='center'>Grupo del <?php echo $fechaFormato ?></div>
                        <div class="form-label" align='center'>Habitación:
                            <?php
                            if ($habitacion != "") {
                                $resultado1 = $signosVitales->ObtenerNumeroHabitacion($conx, $habitacion);
                                $numero_hab = "";
                                while ($data = $resultado1->fetch_array()) {
                                    $numero_hab = $data['numero'];
                                }

                                if ($numero_hab == "") {
                                    $numero_hab = $habitacion;
                                } else {
                                    $numero_hab = $numero_hab;
                                }
                            } else {
                                $numero_hab = "";
                            }

                            echo $numero_hab;
                            ?>
                        </div>
                        <div class="action-buttons">
                            <a href="views/signos_vitales/vAddSigno.php?id=<?php echo $idGrupoSignos ?>" class="btn-primary"
                                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })">NUEVO REGISTRO</a>
                            <a href='./index.php?acc=vGruposSignos&pid=<?php echo $pid ?>' class="btn-secondary">Regresar a Índice de Grupos</a>
                            <a href='index.php?acc=vPesoAltura&pid=<?php echo $pid ?>&proced=<?php echo $idGrupoSignos ?>' class="btn-primary">Registro de Peso</a>
                        </div>
                    </div>
                    <div class="contenidotodo">
                        <?php
                        $getSignos = $signosVitales->obtenerSignosGrupo($conx, $idGrupoSignos);
                        $resGetSignos = $signosVitales->obtenerFilasSignosGrupo($conx, $idGrupoSignos);
                        if ($resGetSignos < 1) {
                            echo "<div align='center' class='form-title'>Sin Registros de Signos Vitales</div><br />";
                        } else {
                            echo <<<FORM
                                <form method="post" action="views/signos_vitales/vSignosPDF.php" target="_blank">
                                    <input type="hidden" name="proced" id="proced" value="$idGrupoSignos">
                                    <b>SIGNOS VITALES</b> <input type="image" src="./assets/images/pdfmini.png" value="GENERAR PDF">
                                </form> 
                            FORM;
                        ?>
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Pulso</th>
                                        <th>TA</th>
                                        <th>FR</th>
                                        <th>SAT 02</th>
                                        <th>TEMP</th>
                                        <th>DRENO</th>
                                        <th>DIURESIS</th>
                                        <th>HGT</th>
                                        <th>Usuario</th>
                                        <th class="acc">ACCIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $counter = 1;

                                    while ($datosSignos = $getSignos->fetch_array()) {
                                        $signoID = $datosSignos['id'];
                                        $fechaSigno = $datosSignos['fecha'];
                                        $horaSigno = $datosSignos['hora'];
                                        $pulso = $datosSignos['pulso'];
                                        $ta = $datosSignos['ta'];
                                        $ta2 = $datosSignos['ta2'];
                                        $fr = $datosSignos['fr'];
                                        $sat02 = $datosSignos['sat02'];
                                        $temp = $datosSignos['temp'];
                                        $dreno = $datosSignos['dreno'];
                                        $diuresis = $datosSignos['diuresis'];
                                        $hgt = $datosSignos['hgt'];
                                        $otro1 = $datosSignos['otro1'];
                                        $otro2 = $datosSignos['otro2'];
                                        $otro3 = $datosSignos['otro3'];
                                        $usuarioSignos = $datosSignos['usuario'];

                                        $fechaFormatoSigno = fechaok($fechaSigno);
                                        $horaFormatoSigno = substr($horaSigno, 0, 5);
                                        // echo "<tr>";
                                        // echo "<td colspan='9' class='grande'>
                                        //     <span style='color: #990000;'>$counter- Signos Vitales del $fechaFormatoSigno a las $horaFormatoSigno Hrs. por $usuarioSignos</span>
                                        // </td>";
                                        // echo "<td colspan='8' class='pequeno'>
                                        //     <span style='color: #990000;'>$counter- Signos Vitales del $fechaFormatoSigno a las $horaFormatoSigno Hrs. por $usuarioSignos</span>
                                        // </td>";
                                        echo "<tr>";
                                        //aca puedo simplificar la funcion para traer de una vez el nombre y asi evitarme recorrer con foreach, REVISAR DESPUES.
                                        $mediconame = $signosVitales->selectMedicos($conx, $usuarioSignos);
                                        if ($mediconame > 0) {
                                            foreach ($mediconame as $datosmedico) {
                                                $nombremedico = $datosmedico['nombre'];
                                            }
                                        } else {
                                            $nombremedico = '';
                                        }

                                        // Verificar que $nombremedico no esté vacío antes de hacer explode
                                        if (!empty($nombremedico)) {
                                            $nombres = explode(" ", $nombremedico);
                                        } else {
                                            $nombres = [''];
                                        }
                                        $nn = "Dr. " . $nombres[0] . ' ' . (isset($nombres[2]) ? $nombres[2] : '');
                                        $usuarioConectado = $_SESSION['vsUser'];
                                        if ($usuarioConectado == "admin" || $usuarioConectado == "drarias") {
                                            echo "<a href='javascript: void(0);' onclick=borrarSigno('$counter','$signoID') class='acc'><img src='./assets/images/trash.png' border='0'></a>";
                                        }
                                        echo "</tr>";
                                        echo <<<table
                                            <tr>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$fechaSigno - $horaFormatoSigno</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$pulso lpm</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$ta/$ta2 mm. Hg.</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$fr rpm</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$sat02 %</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$temp °C</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$dreno ml</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$diuresis ml</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2">$hgt mg/dL</div>
                                                </td>
                                                <td valign="top" class="estatabla">
                                                    <div align="center" class="textoazul2 cursiva-gris">$nn</div>
                                                </td>
                                                <td valign="top" class="acc">
                                                    <a href='javascript:void(0);' onclick=borrarSigno('$idGrupoSignos','$signoID')>
                                                        <img src='./assets/images/trash.png'>
                                                    </a>
                                                </td>
                                            </tr>
                                        table;
                                        $counter++;
                                    }
                                    ?>
                                </tbody>
                            </table>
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
</body>

</html>