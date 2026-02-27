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
    <title>INTERLAP | Agregar grupo signos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/signos_vitales/add_grupo_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php

            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($resExitenciaPaciente == 0) {
                    echo "<div class='form-label'>Lo sentimos, no existe este paciente.<br></div>";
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
                        $nombrecompleto = "$nombre1 $nombre2 $apellido1 $apellido2";
                    }
            ?>
                    <div class="form-title">
                        Agregar Grupo de Signos para <b><?php echo $nombrecompleto ?></b>
                    </div>
                    <div class="action-buttons">
                        <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href='./index.php?acc=vGruposSignos&pid=<?php echo $pid ?>' class="btn-secondary">INDICE DE GRUPOS</a>
                    </div>
                    <?php
                    date_default_timezone_set("America/El_Salvador");
                    $fechaHoy = date("Y-m-d");
                    $getCirugias = $signosVitales->obtenerCirugiasPaciente($conx, $pid);
                    $resGetCirugias = $signosVitales->obtenerFilasCirugiasPaciente($conx, $pid);
                    if ($resGetCirugias < 1) {
                        $estaCirugia = "";
                    } else {
                        $estaCirugia = unresmas($getCirugias, 0);
                    }
                    ?>

                    <div class="contenedorform">
                        <form action="" method="POST" class="formulario">

                            <label class="form-label">Fecha: </label>
                            <input class="form-input" id="fechacirugia" name="fechacirugia" type="text" onclick='scwShow(this,event);' value="<?php echo $fechaHoy ?>" readonly />

                            <label class="form-label">Motivo: </label>
                            <input type='text' class='form-input' name='tipodecirugia' id='tipodecirugia' value="<?php echo $estaCirugia ?>">

                            <label class="form-label">Habitación</label>
                            <select name="habitacion" id="habitacion" class="form-select">
                                <?php
                                for ($i = 0; $i < count($ids); $i++) {
                                    if ($id_hab == $ids[$i]) {
                                        echo "<option value='" . $ids[$i] . "' selected>" . $numeros[$i] . "</option>";
                                    } else {
                                        echo "<option value='" . $ids[$i] . "'>" . $numeros[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>

                            <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                            <input type="button" value="Agregar Grupo" name="addboton" id="addboton" class="submit-button" onclick="guardarGrupoSignos();">
                        </form>
                    </div>
                    <div id="recetadiv" style="color:#ffffff;"></div>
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