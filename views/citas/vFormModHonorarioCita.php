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
    <title>INTERLAP | Modificar Honorarios Cita</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {

                $id = trim($_GET['id']);

                $id = (int)($id);



                $pid = trim($_GET['pid']);

                $pid = (int)($pid);



                $idregistro = trim($_GET['idregistro']);

                $idregistro = (int)($idregistro);



                while ($arrayHonorario = $resultado1->fetch_array()) {

                    $idhonorario = $arrayHonorario['id'];

                    $fecha = $arrayHonorario['fecha'];

                    $paciente = $arrayHonorario['nombre'];

                    $formapago = $arrayHonorario['formapago'];

                    $medico = $arrayHonorario['medicoid'];

                    $tipodoc = $arrayHonorario['tipodoc'];

                    $especialidad = $arrayHonorario['especialidad'];

                    $procedimiento = $arrayHonorario['procedimiento'];

                    $monto = $arrayHonorario['monto'];

                    $seguro_medico = $arrayHonorario['seguro_medico'];

                    $por_paciente = $arrayHonorario['porcentaje_paciente'];

                    $por_aseguradora = $arrayHonorario['porcentaje_aseguradora'];

                    $cobrado = $arrayHonorario['entrega'];

                    $tipodoctor = $arrayHonorario['recibe'];

                    $nombre_doctor = $arrayHonorario['nombre_doctor'];
                }



                $pexistencia = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");

                $respexistencia = mysqli_num_rows($pexistencia);



                if ($respexistencia == 0) {

                    echo "<div class='form-title'><span>Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a></span></div>";
                } else { // del if ($respexistencia == "0")

                    $nombrepaciente = mysqli_fetch_assoc($pexistencia);

                    $nombre1 = $nombrepaciente['nombre1'];

                    $nombre2 = $nombrepaciente['nombre2'];

                    $apellido1 = $nombrepaciente['apellido1'];

                    $apellido2 = $nombrepaciente['apellido2'];
                }
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Cargos de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                    </div>
                    <div class="action-buttons">
                        <a href="index.php?acc=vHonorarioCita&id=0&pid=<?php echo $pid ?>&id_evento=<?php echo $event_id ?>" class="btn-primary">REGRESAR</a>
                    </div>
                </div>
                <div class="contenidotodo">
                    <div class="contenedorform">
                        <form name='mod_honorario_cita' id='mod_honorario_cita' action='index.php?acc=update_honorario_cita_paciente' method='POST' class="form2">
                            <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                            <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                            <input type="hidden" name="event_id" id="event_id" value="<?php echo $event_id ?>">
                            <input type="hidden" name="hiddenDoc" id="hiddenDoc" value="<?php echo $medico ?>">

                            <label for="" class="form-label">Fecha</label>
                            <input type="date" name="fechacita" id="fechacita" value="<?php echo $fecha ?>" disabled class="form-input" />

                            <label for="" class="form-label">Paciente</label>
                            <input type="text" name="paciente" id="paciente" value="<?php echo $paciente ?>" disabled class="form-input" />

                            <label for="" class="form-label">Médico</label>
                            <input type="text" name="medico" id="medico" value="<?php echo $nombre_doctor ?>" disabled class="form-input" />

                            <label for="" class="form-label">Especialidad</label>
                            <input type="text" name="especialidad" id="especialidad" value="<?php echo $especialidad ?>" disabled class="form-input" />

                            <label for="" class="form-label">Procedimiento</label>
                            <input type="text" name="proce" id="proce" value="<?php echo $procedimiento ?>" disabled class="form-input" />

                            <label for="" class="form-label">Monto con IVA</label>
                            <input type="text" name="monto" id="monto" value="<?php echo $monto ?>" class="form-input" />

                            <label for="" class="form-label">Seguro Médico</label>
                            <?php
                            $seguro = array();

                            $seguro[0] = "No";

                            $seguro[1] = "Si";



                            $seguro1 = "<select name='seguro_medico' id='seguro_medico' onchange='d1(this)' class='form-select'>";

                            for ($i = 0; $i < 2; $i++) {

                                if ($seguro_medico == $seguro[$i]) {

                                    $seguro1 = $seguro1 . "<option value='" . $seguro[$i] . "' selected>" . $seguro[$i] . "</option>";
                                } else {

                                    $seguro1 = $seguro1 . "<option value='" . $seguro[$i] . "'>" . $seguro[$i] . "</option>";
                                }
                            }

                            $seguro1 = $seguro1 . "</select>";

                            echo $seguro1;
                            ?>

                            <label id="porcentaje1" style="visibility: hidden;" class="form-label">Porcentaje 1 Paciente</label>
                            <?php
                            $pac = array('0', '5', '10', '15', '20', '25', '30', '35', '40', '45', '50', '55', '60', '65', '70', '75', '80', '85', '90', '95', '100');



                            $pac1 = "<select name='paciente1' id='paciente1' style='visibility: hidden;' class='form-select'>";

                            for ($i = 0; $i < 20; $i++) {

                                if ($por_paciente == $pac[$i]) {

                                    $pac1 = $pac1 . "<option value='" . $pac[$i] . "' selected>" . $pac[$i] . "</option>";
                                } else {

                                    $pac1 = $pac1 . "<option value='" . $pac[$i] . "'>" . $pac[$i] . "</option>";
                                }
                            }

                            $pac1 = $pac1 . "</select>";

                            echo $pac1;
                            ?>

                            <label id="por1" style="visibility: hidden;" class="form-label">%</label>
                            <label id="porcentaje2" style="visibility: hidden;" class="form-label">Porcentaje 2 Aseguradora</label>
                            <?php
                            $ase = array('0', '5', '10', '15', '20', '25', '30', '35', '40', '45', '50', '55', '60', '65', '70', '75', '80', '85', '90', '95', '100');



                            $ase1 = "<select name='aseguradora2' id='aseguradora2' style='visibility: hidden;'>";

                            for ($i = 0; $i < 20; $i++) {

                                if ($por_aseguradora == $ase[$i]) {

                                    $ase1 = $ase1 . "<option value='" . $ase[$i] . "' selected>" . $ase[$i] . "</option>";
                                } else {

                                    $ase1 = $ase1 . "<option value='" . $ase[$i] . "'>" . $ase[$i] . "</option>";
                                }
                            }

                            $ase1 = $ase1 . "</select>";

                            echo $ase1;
                            ?>
                            <label id="por2" style="visibility: hidden;" class="form-label">%</label>
                            <input type="hidden" name="idhonorario" id="idhonorario" value="<?php echo $idregistro ?>" class="form-input" />

                            <button type="submit" class="submit-button" id="modhonocitaa" name="modhonocitaa" value="Modificar Hono Cita">Editar</button>
                        </form>
                    </div>
                    <div id="resultado"></div>
                </div>
            <?php
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>