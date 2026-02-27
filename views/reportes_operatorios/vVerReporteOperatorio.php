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
    <title>INTERLAP | Ver Reporte Operatorio</title>
    <script type="text/javascript" src="./assets/js/reportes_operatorios/reportes_operatorios.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/reportes_operatorios/vernew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                if ($resinfodelcontrol == 0) {
                    echo "<div class='form-title'>No existe este Reporte </div>";
                    exit();
                } else {
                    while ($datosdelcontrol = $resultado1->fetch_array()) {
                        $id = $datosdelcontrol['id'];
                        $id_cirugia = $datosdelcontrol['id_cirugia'];
                        $pid = $datosdelcontrol['pid'];
                        $fecha_cirugia = $datosdelcontrol['fecha'];
                        $fecha2 = $datosdelcontrol['fecha_reporte'];
                        $fecha2_un_dia_antes = date('Y-m-d', strtotime($fecha2 . ' -1 day'));
                        $hora_reporte = $datosdelcontrol['hora'];
                        $fecha_reporte = $datosdelcontrol['fecha_reporte'];
                        $esteuser = $datosdelcontrol['usuario'];
                        $cirujano = $datosdelcontrol['cirujano'];
                        $primer_ayudante = $datosdelcontrol['primer_ayudante'];
                        $segundo_ayudante = $datosdelcontrol['segundo_ayudante'];
                        $nombre_anestesiologo = $datosdelcontrol['anestesiologo'];
                        $instrumentista = $datosdelcontrol['instrumentista'];
                        $anestesiadesdee = $datosdelcontrol['anestesiadesdee'];
                        $anestesiahastaa = $datosdelcontrol['anestesiahastaa'];
                        $operatoriodesdee = $datosdelcontrol['operatoriodesdee'];
                        $operatoriohastaa = $datosdelcontrol['operatoriohastaa'];
                        $otracirugia = $datosdelcontrol['otracirugia'];
                        $codigo = $datosdelcontrol['codigo'];
                        $postoperatorio = $datosdelcontrol['postoperatorio'];
                        $hallazgo = $datosdelcontrol['hallazgo'];
                        $tecnica = $datosdelcontrol['tecnica'];
                        $drenajes = $datosdelcontrol['drenajes'];
                        $especimenes = $datosdelcontrol['especimenes'];
                        $habitacion = $datosdelcontrol['habitacion'];
                        $registro = $datosdelcontrol['registro'];
                        $observaciones = $datosdelcontrol['observaciones'];
                        $dxpreopnew = $datosdelcontrol['dxpreopnew'];
                        $preoperatorio = $datosdelcontrol['preoperatorio'];
                    }
                    $resultado2 = $obj->ObtenerUserLogin($conx, $esteuser);
                    $resnombreusuario = $obj->ObtenerCantUserLogin($conx, $esteuser);

                    if ($resnombreusuario > 0) {
                        while ($esteusuario = $resultado2->fetch_array()) {
                            $nombre = $esteusuario['nombre'];
                            $apellido = $esteusuario['apellido'];
                            $mostrarusuario = $nombre . " " . $apellido;
                        }
                    } else {
                        $mostrarusuario = "";
                    }
                    $resultado3 = $obj->ObtenerDatosPaciente($conx, $pid);
                    $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);
                    if ($respexistencia == 0) {
                        echo "<div class='form-title'>Lo sentimos, no existe este paciente</div>";
                    } else {
                        while ($info = $resultado3->fetch_array()) {

                            $nombre1 = $info['nombre1'];

                            $nombre2 = $info['nombre2'];

                            $apellido1 = $info['apellido1'];

                            $apellido2 = $info['apellido2'];

                            $fechanac = $info['fechanac'];

                            $sistemanum = $info['sistemanum'];

                            $estaturacm0 = $info['estaturacm0'];

                            $pesoactuallbs0 = $info['pesoactuallbs0'];

                            $estaturapies = $info['estaturapies'];

                            $estaturapulgadas = $info['estaturapulgadas'];

                            $pesoactuallbs = $info['pesoactuallbs'];

                            $estaturacm = $info['estaturacm'];

                            $pesoactualkg = $info['pesoactualkg'];

                            $pesoideal = $info['pesoideal'];

                            $porcentajedegrasa = $info['porcentajedegrasa'];

                            $nuevocuestionarioid = $info['nuevocuestionarioid'];
                        }
                        $edad = calcage($fechanac);
                        if ($edad == 0) {
                            $mostraredad = "Menos de 1 año";
                        } else {
                            if ($edad < 0) {
                                $mostraredad = "No def.";
                            } else {
                                $mostraredad = $edad . " Años";
                            }
                        }

                        if ($sistemanum == "sistnum0") {
                            $estatm = $estaturacm0 / 100;
                            $estatcuad = $estatm * $estatm;
                            $pesoact = $pesoactuallbs0 / (2.2);
                            $imcc = $pesoact / $estatcuad;
                            $imcc = number_format($imcc, 1, '.', '');
                        }

                        if ($sistemanum == "sistnum1") {
                            $cuantaspulgadas = $estaturapies * 12;
                            $alturatotal = $cuantaspulgadas + $estaturapulgadas;
                            $estaturacuad = $alturatotal * $alturatotal;
                            $imcc = $pesoactuallbs / $estaturacuad * 703;
                            $imcc = number_format($imcc, 1, '.', '');
                        }

                        if ($sistemanum == "sistnum2") {
                            $estatm = $estaturacm / 100;
                            $estatcuad = $estatm * $estatm;
                            $imcc = $pesoactualkg / $estatcuad;
                            $imcc = number_format($imcc, 1, '.', '');
                        }

                        $resultado4 = $obj->ObtenerComplementoDiagnostico($conx, $pid);
                        $resversiexiste = $obj->ObtenerCantComplementoDiagnostico($conx, $pid);
            ?>
                        <div class="contenidoarriba" align='center'>
                            <label class="form-title">Ver Detalle Reporte Operatorio <b>Id #<?php echo $id ?> - Cirugía</b></label>
                            <label class="form-label"><?php echo "$nombre1 $nombre2 $apellido1 $apellido2 - $mostraredad" ?></label>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=vReportes_Operatorios&pid=<?php echo $pid ?>' class="btn-primary">VER REPORTE OP.</a>
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-secondary">VER EXPEDIENTE</a>
                        </div>
                        <div class="fecha" align='center'>
                            <label class="form-label">Reporte del <?php echo fechaok($fecha_reporte) . "Por <b>$mostrarusuario ($esteuser)</b>" ?> </label>
                        </div>
                        <div class="contenidotodo">

                            <?php
                            if ($resversiexiste == 0) {

                                $complementodiagnostico1acirugia = "";
                            } else {

                                while ($datos1acirugia = $resultado4->fetch_array()) {

                                    $complementodiagnostico1acirugia = $datos1acirugia['complementodiagnostico1a'];
                                }
                            }



                            if ($nuevocuestionarioid != "") {

                                $resultado5 = $obj->ObtenerDatosCuestionario($conx, $nuevocuestionarioid);

                                $resdatoscuestionario = $obj->ObtenerCantDatosCuestionario($conx, $nuevocuestionarioid);



                                if ($resdatoscuestionario == 0) {
                                } else {

                                    while ($datos = $resultado5->fetch_array()) {

                                        $diabetes = trim($datos['diabetes']);

                                        $hipertension = trim($datos['hipertension']);

                                        $grasas = trim($datos['grasas']);

                                        $articulares = trim($datos['articulares']);

                                        $ronca = trim($datos['ronca']);

                                        $seduerme = trim($datos['seduerme']);
                                    }
                                }
                            } else {

                                $diabetes = "";

                                $hipertension = "";

                                $grasas = "";

                                $articulares = "";

                                $ronca = "";

                                $seduerme = "";
                            }
                            ?>
                            <div class="contenidoextra">
                                <div class="botonesnew">
                                    <?php
                                    if ($rol == 1 || $rol == 9 || $user == $esteuser) {
                                        echo <<<ESTEENLACE
                                        <a href="index.php?acc=vFormModReporteOperatorio&id=$id&id_cirugia=$id_cirugia"><img src='./assets/images/recetas_modif.png'/></a>
                                    ESTEENLACE;
                                    }
                                    echo <<<imprimir
                                    <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReporteO&id=$id&id_cirugia=$id_cirugia', 'impresterepcirugiaa',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                        <img src='./assets/images/print.png' border='0'/>
                                    </a>
                                    <form method="post" action="views/reportes_operatorios/vReportePDF.php" target="_blank">

                                        <input type="hidden" name="id" id="id" value="$id">

                                        <input type="hidden" name="tiempoan" id="tiempoan">

                                        <input type="hidden" name="tiempoop" id="tiempoop">

                                        <input type="submit" value="PDF" class=submit-button>

                                    </form>
                                imprimir;
                                    ?>
                                </div>
                                <?php
                                // $vercirugiafecha = unresmas(mysqli_query($conx, "select max(fechacirugia) from cirugias where pid='$pid'"), 0);
                                // $resultado6 = $obj->ObtenerCirugiaID($conx, $vercirugiafecha, $pid);
                                // $resvercirugiaid = $obj->ObtenerCantCirugiaID($conx, $vercirugiafecha, $pid);

                                $id_cirugia = $_GET['id_cirugia'];
                                $datos_cirugia = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                                $resvercirugiaid = mysqli_num_rows($datos_cirugia);
                                $tipodecirugia = null;

                                if ($datos_cirugia && $datos_cirugia->num_rows > 0) {
                                    while ($fila = $datos_cirugia->fetch_array()) {
                                        $tipodecirugia = $fila['tipodecirugia'];
                                    }
                                }

                                if (empty($tipodecirugia) || empty($id_cirugia)) {
                                    $sql = "SELECT tipodecirugia, hospital 
                                            FROM cirugias 
                                            WHERE pid= '$pid' AND fechacirugia BETWEEN '$fecha2_un_dia_antes' AND '$fecha2'
                                            ORDER BY id DESC 
                                            LIMIT 1";
                                    $rescirugia = mysqli_query($conx, $sql);

                                    if ($rescirugia && $fila2 = $rescirugia->fetch_array()) {
                                        $tipodecirugia = $fila2['tipodecirugia'];
                                        $hospital = $fila2['hospital'];
                                    } else {
                                        $tipodecirugia = "-";
                                    }
                                    $resvercirugiaid = mysqli_num_rows($rescirugia);
                                }
                                if ($resvercirugiaid == 0) {
                                } else {
                                    // $cirugiaid = unresmas($resultado6, 0);   

                                    $resultado7 = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                                    while ($datoscirugia = $resultado7->fetch_array()) {
                                        $fechacirugia = $datoscirugia['fechacirugia'];
                                        $fechabuena = fechaok($fechacirugia);
                                        $desde = $datoscirugia['desde'];
                                        $hasta = $datoscirugia['hasta'];
                                        $tipodecirugia = $datoscirugia['tipodecirugia'];
                                        $cirujanoprincipal = $datoscirugia['cirujanoprincipal'];
                                        $primerayudante = $datoscirugia['primerayudante'];
                                        $segundoayudante = $datoscirugia['segundoayudante'];
                                        $anestesiologo = $datoscirugia['anestesiologo'];
                                        $enfermera = $datoscirugia['enfermera'];
                                        $hospital = $datoscirugia['hospital'];
                                    }
                                ?>
                                    <div class="primero">
                                        <div class="divspar">
                                            <div class="prueba">
                                                <span class="form-label"><span class="textazul">Cirujano:</span> <?php echo $cirujano ?></span>
                                                <span class="form-label"><span class="textazul">1er ayudante:</span> <?php echo $primer_ayudante ?></span>
                                                <span class="form-label"><span class="textazul">2o ayudante:</span> <?php echo $segundo_ayudante ?></span>
                                                <span class="form-label"><span class="textazul">Anestesiólogo:</span> <?php echo $nombre_anestesiologo ?></span>
                                            </div>
                                            <div class="prueba">
                                                <span class='form-label'><span class="textazul">Fecha de la Cirugía:</span> <?php echo fechaok($fecha_cirugia) ?></span>
                                                <span class="form-label"><span class="textazul">Hospital:</span> <?php echo $hospital ?></span>
                                                <b><span class="textazul">Tiempo de Anestesia: </span></b><span id="tiempoanestesia"></span>

                                                <span class="form-label"><span class="textazul">H. Inicio:</span> <?php echo $anestesiadesdee ?> <span class="textazul">H. Final:</span> <?php echo $anestesiahastaa ?></span>

                                                <b><span class="textazul">Tiempo Operatorio: </span></b><span id="tiempooperatorio"></span>
                                                <span class="form-label"><span class="textazul">H. Inicio: </span><?php echo $operatoriodesdee ?> <span class="textazul">H. Final: </span><?php echo $operatoriohastaa ?></span>
                                                <?php
                                                echo <<<esto
                                                    <input type="hidden" name="anestesiadesdee" id="anestesiadesdee" value="$anestesiadesdee" class='form-label'>

                                                    <input type="hidden" name="anestesiahastaa" id="anestesiahastaa" value="$anestesiahastaa" class='form-label'>

                                                    <input type="hidden" name="operatoriodesdee" id="operatoriodesdee" value="$operatoriodesdee" class='form-label'>

                                                    <input type="hidden" name="operatoriohastaa" id="operatoriohastaa" value="$operatoriohastaa" class='form-label'>
                                                esto;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="segundo">
                                        <div class="divblock">
                                            <div class="prueba">
                                                <span class="form-label"><span class="textazul">Preoperatorio:</span> <?php echo "$preoperatorio $dxpreopnew" ?></span>
                                                <?php
                                                if ($resvercirugiaid > 0) {
                                                    echo "<div class='form-label'><span class='textazul'>Operación practicada:</span> $tipodecirugia + $otracirugia<br /></div>";
                                                }
                                                ?>
                                                <span class="form-label"><span class="textazul">Código:</span> <?php echo $codigo ?></span>
                                                <span class="form-label"><span class="textazul">Diagnóstico Post-Operatorio:</span> <?php echo $postoperatorio ?></span>
                                            </div><br>
                                            <div class="prueba">
                                                <span class="form-label"><span class="textazul">Hallazgos Operatorios:</span> <?php echo $hallazgo ?></span>

                                                <span class="form-label"><span class="textazul">Drenajes:</span> <?php echo $drenajes ?> - <span class="textazul">Especímenes remitidos al Lab.</span> <?php echo $especimenes ?></span>

                                                <span class="form-label"><span class="textazul">Descripción de técnicas Quirúrgicas:</span> <?php echo $tecnica ?></span>

                                                <span class="form-label"><span class="textazul">Nombre del Paciente:</span> <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></span>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="divspar">
                                            <div class="prueba">
                                                <span class="form-label"><span class="textazul">No. de habitacion:</span> <?php echo $habitacion ?></span>
                                                <span class="form-label">
                                                    <span class="textazul">Fecha del Reporte:</span>
                                                    <?php echo fechaok($fecha_reporte) ?> Hora del Reporte <?php echo $hora_reporte ?>
                                                </span>
                                                <span class="form-label"><span class="textazul">No. de Registro:</span> <?php echo $registro ?></span>
                                                <span class="form-label"><span class="textazul">Observaciones Adicionales (Uso Interno)</span> <?php echo $observaciones ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
            <?php
                    }
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
    <script>
        minutosanestesia2();

        minutosoperatorio2();
    </script>
</body>

</html>