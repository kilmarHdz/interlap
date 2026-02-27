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
    <title>INTERLAP | Historia Clinica</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/vhistorianew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $usuario = $_SESSION['vsUser'];
                $rolUsuario = $_SESSION['vsRol'];
                $pexistencia = $historiaClinica->obtenerDatosPaciente($conx, $pid);
                $respexistencia = $historiaClinica->obtenerFilasDatosPaciente($conx, $pid);
                if ($respexistencia == 0) {
                    echo "<div class='form-title'><span>Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a></span></div>";
                } else {
                    while ($datosPaciente = $pexistencia->fetch_array()) {

                        $nombre1 = $datosPaciente['nombre1'];
                        $nombre2 = $datosPaciente['nombre2'];
                        $apellido1 = $datosPaciente['apellido1'];
                        $apellido2 = $datosPaciente['apellido2'];
                        $sexo = $datosPaciente['sexo'];

                        $sistemanum = trim($datosPaciente['sistemanum']);
                        $estaturacm0 = trim($datosPaciente['estaturacm0']);
                        $pesoactuallbs0 = trim($datosPaciente['pesoactuallbs0']);
                        $estaturapies = trim($datosPaciente['estaturapies']);
                        $estaturapulgadas = trim($datosPaciente['estaturapulgadas']);
                        $pesoactuallbs = trim($datosPaciente['pesoactuallbs']);
                        $estaturacm = trim($datosPaciente['estaturacm']);
                        $pesoactualkg = trim($datosPaciente['pesoactualkg']);

                        $fechanac = $datosPaciente['fechanac'];
                        $consultapor = $datosPaciente['causaprimeravisita'];
                        $pesoideal = $datosPaciente['pesoideal'];
                        $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];
                    } //primer while
                    $edad = calcage($fechanac);
                    if ($edad == 0) {
                        $mostraredad = "Menos de un año";
                    } else {
                        if ($edad < 0) {
                            $mostraredad = "No definida";
                        } else {
                            $mostraredad = $edad . " Años";
                        }
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>Notas Médicas <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                        </div>
                        <div class="action-buttons">
                            <a href='./index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        </div>
                    </div>
                    <div class="contenedordivs">
                        <div class="izquierdo">
                            <span class="form-title">Historia Cx primera vez</span>
                            <div class="action-buttons">
                                <a href="index.php?acc=vAddHxClinica&pid=<?php echo $pid ?>" class="btn-secondary">AGREGAR NUEVA</a>
                            </div>
                            <?php
                            if ($resexistePrimeraCiru == 0) {
                                $contador = 0;
                                echo "<div class='form-label'>
                                    <span>Historia Clínica no se ha generado para $nombre1 $nombre2 $apellido1 $apellido2</span>
                                </div>";
                            } else {
                                $contador = 1;
                                while ($datosHxClinica = $existePrimeraCiru2->fetch_array()) {
                                    $idHxClinica = $datosHxClinica['id'];
                                    //$primeraciruid = $infoprimeraciru['id'];
                                    $consultaPor = $datosHxClinica['consulta_por'];
                                    $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];
                                    $pa1a = $datosHxClinica['pa1a'];
                                    $pulso1a = $datosHxClinica['pulso1a'];
                                    $fr1a = $datosHxClinica['fr1a'];
                                    $t1a = $datosHxClinica['t1a'];
                                    $complementofisico1a = $datosHxClinica['complementofisico1a'];
                                    $complementodiagnostico1a = $datosHxClinica['complementodiagnostico1a'];
                                    $creadoPor = $datosHxClinica['usuario'];
                                    $estafecha = $datosHxClinica['fecha'];
                                    $antecedentes = $datosHxClinica['antecedentes'];
                                    $plan = $datosHxClinica['plan'];
                                    $observaciones = $datosHxClinica['observaciones'];
                                    $proximacita = $datosHxClinica['proximacita'];

                                    $nomUsuario = $historiaClinica->obtenerNombreUsuario($conx, $usuario);
                                    while ($datosNombre = $nomUsuario->fetch_array()) {
                                        $nombre = $datosNombre['nombre'];
                                        $apellido = $datosNombre['apellido'];
                                        $mostrarNomUsuario = $nombre . " " . $apellido;
                                    }
                                    $fecha2 = fechaok($estafecha);
                            ?>
                                    <div class="inf">
                                        <b><?php echo "$contador - Cx: $consultaPor, $fecha2" ?></b><br>
                                        <a href="index.php?acc=vDetalleHxClinica&id=<?php echo $datosHxClinica['id'] ?>">
                                            <img class='imgSmall' src='./assets/images/buscarr.png' />
                                        </a>
                                        <?php
                                        if ($rolUsuario == 1 || $rolUsuario == 2 || $creadoPor == $usuario) {
                                        ?>
                                            <a href='index.php?acc=vModHxClinica&id=<?php echo $datosHxClinica['id'] ?>'><img src='./assets/images/recetas_modif.png' /></a>
                                            <a href='javascript:void(0);' onclick="borrarHistoria(<?php echo $datosHxClinica['id']; ?>)"><img src='./assets/images/recetas_borrar.png' /></a>
                                        <?php
                                        }
                                        $idImprimir = $datosHxClinica['id'];
                                        echo <<<IMPRIMIR
                                            <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirHxClinica.php?id=$idImprimir', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                            <img src='./assets/images/print.png' border='0'/></a>
                                        IMPRIMIR;
                                        $contador++;
                                        ?>
                                    </div>
                            <?php
                                } //while de primera vez
                            } //else de primera vez
                            ?>
                        </div>
                        <div class="derecho">
                            <?php
                            $checkIngresos = $interconsultas->ingresoegreso($conx, $pid);
                            ?>
                            <span class="form-title">Consultas Subsecuentes e Interconsultas</span>
                            <div class="action-buttons">
                                <a href="./index.php?acc=vAddSubsecuente&pid=<?php echo $pid; ?>" class="btn-primary" onclick="validarExisteHx(<?php echo $contador; ?>)">
                                    AGREGAR SUBSECUENTE
                                </a>
                                <?php
                                if ($checkIngresos == 'n') {
                                ?>
                                    <a href="./index.php?acc=vAddInterconsulta&pid=<?php echo $pid ?>" class="btn-secondary">
                                        AGREGAR INTERCONSULTA
                                    </a>
                                <?php
                                }
                                if ($checkIngresos == 'n') {
                                ?>
                                    <a href="./index.php?acc=vAddEvolucion&pid=<?php echo $pid ?>" class="btn-primary">
                                        AGREGAR EVOLUCIÓN
                                    </a>
                                <?php
                                }
                                ?>
                            </div>
                            <?php
                            if ($ressubsecuentes == 0) {
                                echo "<div class='form-label'><span>No hay Controles para este paciente.</span></div>";
                            } else {
                                $contadorControl = 1;
                                while ($datosControl =  $subsecuentes->fetch_array()) {
                                    $idControl = $datosControl['id'];
                                    $fechaControl = fechaok($datosControl['fecha']);
                                    $tipoControl = $datosControl['tipo_control'];

                                    if ($tipoControl == 'subsecuente') {
                                        $fondo = "recuadroSubsecuente2";
                                        $tipoControl2 = "Subsecuente";
                                    }

                                    if ($tipoControl == 'interconsulta') {
                                        $fondo = "recuadroInterconsulta2";
                                        $tipoControl2 = "Interconsulta";
                                    }

                                    if ($tipoControl == 'evolucion') {
                                        $fondo = "recuadroEvolucion2";
                                        $tipoControl2 = "Evolucion";
                                    }
                            ?>
                                    <div class="<?php echo $fondo ?>">
                                        <div class="flex">
                                            <b><?php echo "<div class='flex2'>$contadorControl - $tipoControl2: $fechaControl</div>" ?></b>
                                            <div class="flex3">
                                                <?php
                                                if ($tipoControl == 'subsecuente') {
                                                    echo "<a href='index.php?acc=vDetalleControl&id=" . $idControl . "'>
                                                        <img class='imgSmall' src='./assets/images/buscarr.png'/>
                                                    </a>";
                                                }
                                                if ($tipoControl == 'interconsulta') {

                                                    echo "<a href='index.php?acc=vDetalleInterconsulta&id=" . $idControl . "'>
                                                        <img class='imgSmall' src='./assets/images/buscarr.png'/>
                                                    </a>";
                                                }

                                                if ($tipoControl == 'evolucion') {

                                                    echo "<a href='index.php?acc=vDetalleEvolucion&id=" . $idControl . "'>
                                                        <img class='imgSmall' src='./assets/images/buscarr.png'/>
                                                    </a>";
                                                }

                                                if ($rolUsuario == 1 || $rolUsuario == 2 || $rolUsuario == 5) {
                                                    if ($tipoControl == 'subsecuente') {
                                                        echo "<a href='index.php?acc=vModSubsecuente&id=" . $idControl . "''>
                                                            <img src='./assets/images/recetas_modif.png'/>
                                                        </a>";
                                                    }

                                                    if ($tipoControl == 'interconsulta') {

                                                        echo "<a href='index.php?acc=vModInterconsulta&id=" . $idControl . "''>
                                                            <img src='./assets/images/recetas_modif.png'/>
                                                        </a>";
                                                    }

                                                    if ($tipoControl == 'evolucion') {

                                                        echo "<a href='index.php?acc=vModEvolucion&id=" . $idControl . "''>
                                                            <img src='./assets/images/recetas_modif.png'/>
                                                        </a>";
                                                    }

                                                    echo "<a href='javascript:void(0);' onclick=borrarControl('" . $idControl . "')>
                                                        <img src='./assets/images/recetas_borrar.png'/>
                                                    </a> ";
                                                }
                                                $idImprimir = $idControl;

                                                if ($tipoControl == 'subsecuente') {
                                                    echo <<<ESTO
                                                        <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirControl.php?id=$idControl', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                        <img src='./assets/images/print.png' border='0'/></a>
                                                    ESTO;
                                                }



                                                if ($tipoControl == 'interconsulta') {
                                                    echo <<<ESTO
                                                    <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirInterconsulta.php?id=$idControl', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                    <img src='./assets/images/print.png' border='0'/></a>
                                                    ESTO;
                                                }
                                                if ($tipoControl == 'evolucion') {
                                                    echo <<<ESTO
                                                    <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirEvolucion.php?id=$idControl', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                    <img src='./assets/images/print.png' border='0'/></a>
                                                    ESTO;
                                                }
                                                $contadorControl++;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                } //while de subsecuente, interconsulta, evolucion
                            }
                            ?>
                        </div>
                    </div>
            <?php
                } //else respexistencia
            } //if principal
            ?>
        </div>
    </div>
</body>

</html>