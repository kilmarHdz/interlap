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
    <title>INTERLAP | Honorarios Citas</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/honorarioscitasnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                if ($respexistencia == 0) {
                    echo "<div class='form-title><span>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></span></div>";
                } else {
                    $nombrepaciente = $resultado2->fetch_array();

                    $nombre1 = $nombrepaciente['nombre1'];

                    $nombre2 = $nombrepaciente['nombre2'];

                    $apellido1 = $nombrepaciente['apellido1'];

                    $apellido2 = $nombrepaciente['apellido2'];
                }
                $total = 0;
                $hoy = date("Y-m-d");
                $paciente = "paciente ficticio";
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>REGISTRO DE HONORARIOS - PACIENTES INGRESADOS</span>
                    </div>
                    <div class="form-label" align='center'>
                        <span>Cargos de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                        <br>
                        <span>Procedimiento: Cita</span>
                    </div>
                    <div class="action-buttons">
                        <a href="index.php?acc=vCitas&pid=<?php echo $pid ?>" class="btn-primary">REGRESAR</a>
                    </div>
                </div>
                <div class="contenidotodo">
                    <table class="crud">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Especialidad</th>
                                <th>Tratamiento</th>
                                <th>Seguro Médico</th>
                                <th>Monto</th>
                                <th>Agregado Por</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($countHonorarios > 0) {

                                while ($row = $resultado1->fetch_array()) {

                                    $idregistro = $row['id'];

                                    $fecha = $row['fecha'];

                                    $paciente = $row['nombre'];

                                    $medico = $row['medicoid'];

                                    $nombredoctor = $row['nombre_doctor'];

                                    $especialidad = $row['especialidad'];

                                    $procedimiento = $row['procedimiento'];

                                    $monto = number_format((float)$row['monto'], 2, '.', '');

                                    $entrega = $row['seguro_medico'];

                                    $agregado_por = $row['agregado_por'];

                                    $por_paciente = $row['porcentaje_paciente'];

                                    $por_aseguradora = $row['porcentaje_aseguradora'];

                                    $total = $total + $monto;

                            ?>
                                    <tr>
                                        <td><?php echo $fecha ?></td>
                                        <td>
                                            <?php
                                            $showNombre = explode(" ", $paciente);
                                            echo $showNombre[0] . " " . $showNombre[2];
                                            ?>
                                        </td>
                                        <td>
                                            <?php echo $nombredoctor ?>
                                        </td>
                                        <td><?php echo $especialidad ?></td>
                                        <td><?php echo $procedimiento ?></td>
                                        <td>
                                            <?php echo $entrega; ?>
                                        </td>
                                        <td>$ <?php echo $monto ?></td>
                                        <td><?php echo $agregado_por ?></td>
                                        <td><?php echo <<<esto
                                                    <a href="index.php?acc=vFormModHonorarioCita&idregistro=$idregistro&pid=$pid&id=$id&id_evento=$event_id">Editar</a>
                                                esto;
                                            ?>
                                        </td>
                                    </tr>
                            <?php
                                } //while
                                $total = number_format((float)$total, 2, '.', '');
                            } else {
                                echo <<<esto2
                                    <tr>

                                        <td align="center" colspan="8" class="">No hay registros de honorarios para esta cuenta</td>

                                    </tr>
                                esto2;
                            }

                            ?>
                            <tr>

                                <td colspan="6" align="right" class=""><span style="text-decoration:bold;">Total:</span></td>

                                <td align="center" class="">$<?php echo $total ?></td>

                            </tr>
                        </tbody>
                    </table>
                    <div id="resultado"></div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>