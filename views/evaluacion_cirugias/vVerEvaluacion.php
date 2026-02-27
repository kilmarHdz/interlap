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
    <title>INTERLAP | Ver Evaluacion</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias/vernew.css">
</head>
<!-- funciones php  -->
<?php
function fechaok($estafecha)
{

    $result_day = substr($estafecha, 8, 2);

    $result_month = substr($estafecha, 5, 2);

    $result_year = substr($estafecha, 0, 4);



    if ($result_month == "01") {

        $monthinletters = "Enero";
    }

    if ($result_month == "02") {

        $monthinletters = "Febrero";
    }

    if ($result_month == "03") {

        $monthinletters = "Marzo";
    }

    if ($result_month == "04") {

        $monthinletters = "Abril";
    }

    if ($result_month == "05") {

        $monthinletters = "Mayo";
    }

    if ($result_month == "06") {

        $monthinletters = "Junio";
    }

    if ($result_month == "07") {

        $monthinletters = "Julio";
    }

    if ($result_month == "08") {

        $monthinletters = "Agosto";
    }

    if ($result_month == "09") {

        $monthinletters = "Septiembre";
    }

    if ($result_month == "10") {

        $monthinletters = "Octubre";
    }

    if ($result_month == "11") {

        $monthinletters = "Noviembre";
    }

    if ($result_month == "12") {

        $monthinletters = "Diciembre";
    }



    return $result_day . " de " . $monthinletters . " de " . $result_year;
}
function unresmas($queryfull)
{

    $estaquery = $queryfull;

    while ($esteresultado = mysqli_fetch_array($estaquery)) {

        $resultado = $esteresultado[0];
    }
}
// consultas
$check = mysqli_query($conx, "select * from cirugias where id='$id'");
$rescheck = mysqli_num_rows($check);

$check2 = mysqli_query($conx, "select * from evaluacion where cirugia='$id'");

$rescheck2 = mysqli_num_rows($check2);
?>

<body>
    <div class="contenedor">
        <?php
        if ($rescheck < 1) {
            echo "<div class='form-title'>Lo sentimos, esta Cirugía no está registrada</div>";
        } else {
            if ($rescheck2 < 1) {
                echo "<div class='form-title'>Esta Evaluación ya no existe</div>";
            } else {
                while ($datos = mysqli_fetch_array($check)) {
                    $fechacirugia = $datos['fechacirugia'];
                    $fechabuena = fechaok($fechacirugia);
                    $desde = $datos['desde'];
                    $hasta = $datos['hasta'];
                    $pid = $datos['pid'];
                    $tipodecirugia = $datos['tipodecirugia'];
                    $cirujanoprincipal = $datos['cirujanoprincipal'];
                    $primerayudante = $datos['primerayudante'];
                    $segundoayudante = $datos['segundoayudante'];
                    $anestesiologo = $datos['anestesiologo'];
                    $enfermera = $datos['enfermera'];
                    $hospital = $datos['hospital'];
                } //while
                $nombrecirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$cirujanoprincipal'"), 0);
                if ($primerayudante != "") {
                    $nombreprimer = unresmas(mysqli_query($conx, "select nombre from medicos where login='$primerayudante'"), 0);
                } else {
                    $nombreprimer = "";
                }
                if ($segundoayudante != "") {
                    $nombresegundo = unresmas(mysqli_query($conx, "select nombre from medicos where login='$segundoayudante'"), 0);
                } else {
                    $nombresegundo = "";
                }
                if ($anestesiologo != "") {
                    $nombreanestesiologo = unresmas(mysqli_query($conx, "select nombre from medicos where login='$anestesiologo'"), 0);
                } else {
                    $nombreanestesiologo = "";
                }
                $infopaciente = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2,email,pais from pacientes where pid='$pid'");



                while ($info = mysqli_fetch_array($infopaciente)) {

                    $nombrepaciente = $info['nombre1'] . " " . $info['nombre2'] . " " . $info['apellido1'] . " " . $info['apellido2'];

                    $emailpaciente = $info['email'];

                    $pais = $info['pais'];

                    $paispaciente = substr($pais, 0, 2);
                }



                while ($data = mysqli_fetch_array($check2)) {
                    $b1 = $data['b1'];
                    $b2 = $data['b2'];
                    $b3 = $data['b3'];
                    $b4 = $data['b4'];
                    $b5 = $data['b5'];
                    $b6 = $data['b6'];
                    $b7 = $data['b7'];
                    $b8 = $data['b8'];
                    $b9 = $data['b9'];
                    $b10 = $data['b10'];
                    $b11 = $data['b11'];
                    $b12 = $data['b12'];
                    $b13 = $data['b13'];
                    $b14 = $data['b14'];
                    $b15 = $data['b15'];
                    $b16 = $data['b16'];
                    $b17 = $data['b17'];
                    $b18 = $data['b18'];
                    $b33 = $data['b33'];
                    $b55 = $data['b55'];
                    $b66 = $data['b66'];
                    $b77 = $data['b77'];
                    $b88 = $data['b88'];
                    $b99 = $data['b99'];
                    $c1 = $data['c1'];
                } // del while

                if ($b33 != "") {
                    $mostrarb33 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b33'"), 0);
                } else {
                    $mostrarb33 = "";
                }

                if ($b55 != "") {
                    $mostrarb55 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b55'"), 0);
                } else {
                    $mostrarb55 = "";
                }

                if ($b66 != "") {
                    $mostrarb66 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b66'"), 0);
                } else {
                    $mostrarb66 = "";
                }

                if ($b77 != "") {
                    $mostrarb77 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b77'"), 0);
                } else {
                    $mostrarb77 = "";
                }

                if ($b88 != "") {
                    $mostrarb88 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b88'"), 0);
                } else {
                    $mostrarb88 = "";
                }

                if ($b99 != "") {
                    $mostrarb99 = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b99'"), 0);
                } else {
                    $mostrarb99 = "";
                }

        ?>
                <div class="contenidoarriba">
                    <div class="form-title">EVALUACION DE PROCEDIMIENTOS</div>
                    <div class="paciente">
                        <div class="uno">
                            <span class="form-label">Paciente</span>
                        </div>
                        <div class="uno">
                            <span><?php echo $nombrepaciente; ?></span>
                        </div>
                    </div>
                    <div class="paciente">
                        <div class="uno">
                            <span class="form-label">Fecha de Cirugía</span>
                        </div>
                        <div class="uno">
                            <span><?php echo $fechabuena; ?></span>
                        </div>
                    </div>
                    <div class="paciente">
                        <div class="uno">
                            <span class="form-label">Procedimiento</span>
                        </div>
                        <div class="uno">
                            <span><?php echo $tipodecirugia; ?></span>
                        </div>
                    </div>
                    <div class="paciente">
                        <div class="uno">
                            <span class="form-label">Médico Principal</span>
                        </div>
                        <div class="uno">
                            <span><?php echo $nombrecirujano; ?></span>
                        </div>
                    </div>
                    <div class="paciente">
                        <div class="uno">
                            <span class="form-label">Hospital</span>
                        </div>
                        <div class="uno">
                            <span><?php echo $hospital; ?></span>
                        </div>
                    </div>
                    <br>
                    <div class="form-title small">EVALUACIONES</div>
                    <div class="scroll">
                        <table class="crud2">

                            <tr>

                                <td></td>

                                <td></td>

                                <td><b>Evaluación</b></td>

                            </tr>

                            <tr>

                                <td>Servicio de Enfermería:</td>

                                <td></td>

                                <td><?php echo $b5; ?></td>

                            </tr>

                            <tr>

                                <td>Personal Administrativo:</td>

                                <td></td>

                                <td><?php echo $b7; ?></td>

                            </tr>

                            <tr>

                                <td>Limpieza del centro:</td>

                                <td></td>

                                <td><?php echo $b6; ?></td>

                            </tr>

                            <tr>

                                <td>¿Qué le parecieron los costos de servicios hospitalarios?</td>

                                <td></td>

                                <td><?php echo $b8; ?></td>

                            </tr>

                            <tr>

                                <td>Servicios de Cafetería y alimentos:</td>

                                <td></td>

                                <td><?php echo $b9; ?></td>

                            </tr>

                            <tr>

                                <td>Médico Responsable:</td>

                                <td><b>Dr.</b> <?php echo $nombrecirujano; ?></td>

                                <td><?php echo $b4; ?></td>

                            </tr>

                            <tr>

                                <td>Resultado de la Cirugía:</td>

                                <td></td>

                                <td><?php echo $b10; ?></td>

                            </tr>

                            <tr>

                                <td>Instalaciones del Hospital:</td>

                                <td></td>

                                <td><?php echo $b11; ?></td>

                            </tr>

                            <tr>

                                <td>Atención al usuario:</td>

                                <td></td>

                                <td><?php echo $b12; ?></td>

                            </tr>

                            <tr>

                                <td>Transporte local y conductor:</td>

                                <td></td>

                                <td><?php echo $b17; ?></td>

                            </tr>

                            <tr>

                                <td>Hotel alojamiento/local:</td>

                                <td></td>

                                <td><?php echo $b18; ?></td>

                            </tr>

                        </table>
                    </div>
                    <div class="">
                        <span class="form-label">Comentarios y/o sugerencias</span>
                        <span><?php echo $c1; ?></span>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
</body>

</html>