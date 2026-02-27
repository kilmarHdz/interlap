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
    <title>INTERLAP | Grupo de signos vitales</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/signos_vitales/grupos_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($resExitenciaPaciente == 0) {
                    echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una<br /></div";
                } else {
                    while ($datosPaciente = $existenciaPaciente->fetch_array()) {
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
                    }
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
            <div class="form-title">
                Signos Vitales de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2"; ?></b>
            </div>
            <div class="action-buttons">
                <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>

                <a href='./index.php?acc=vAddGrupoSignos&pid=<?php echo $pid ?>' class="btn-secondary">NUEVO GRUPO</a>

                <a href='./index.php?acc=vPesoAltura&pid=<?php echo $pid ?>&proced=0' class="btn-primary">REGISTRO DE PESO</a>
            </div>
            <?php
            $getGruposSignos = $signosVitales->obtenerGruposSignos($conx, $pid);
            $resGetGruposSignos = $signosVitales->obtenerFilasGruposSignos($conx, $pid);

            if ($resGetGruposSignos == 0) {
                echo "<div class='form-title'><b>Sin Grupos de Signos Vitales</b></div><br/>";
            } else {
                echo "<div class='form-label' align='center'>Mostrando " . $resGetGruposSignos . " Grupos de Signos Vitales para este paciente</div>";
                $contadorr = $resGetGruposSignos;
            ?>
                <div class="contenedorinfo">
                    <?php
                    while ($datosGruposSignos = $getGruposSignos->fetch_array()) {
                        $idGrupo = $datosGruposSignos['id'];
                        $fechaGrupo = $datosGruposSignos['fechacirugia'];
                        $tipoCirugia = $datosGruposSignos['tipodecirugia'];

                        $fechaFormato = fechaok($fechaGrupo);

                        $habitacion = $datosGruposSignos['habitacion'];
                        if($habitacion != ""){
                            $resultado1 = $signosVitales->ObtenerNumeroHabitacion($conx, $habitacion);
                            $numero_hab = "";
                            while ($data = $resultado1->fetch_array()) {
                                $numero_hab = $data['numero'];
                            }

                            if($numero_hab == ""){
                                $numero_hab = $habitacion;
                            }else{
                                $numero_hab = $numero_hab;
                            }
                        }else{
                            $numero_hab = "";
                        }
                        $datos = <<<datos
                            <div class='segundo'>
                                <form method="post" action="views/signos_vitales/vSignosPDF.php" target="_blank">
                                    <input type="hidden" name="proced" id="proced" value="$idGrupo">
                                    <div style='font-size:16px;'>
                                        <a href='./index.php?acc=vDetalleGrupoSignos&proced=$idGrupo'>$contadorr- Grupo de Signos del $fechaFormato</a>
                                        <input type="image" src="./assets/images/pdfmini.png" value="GENERAR PDF">
                                    </div>
                                </form>
                                <div class="tipocirugia">
                                    <label class='form-label'>$tipoCirugia</label>
                                </div>
                                <div class="habitacion">
                                    <label class='form-label'>Habitacion: $numero_hab</label>
                                </div>
                            </div>
                        datos;
                        echo $datos;
                        $contadorr--;
                    }
                    ?>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

</body>

</html>