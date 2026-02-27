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
    <title>INTERLAP | Recordatorio de Staff</title>
    <link rel="stylesheet" href="./assets/css/recordatorios/staffnew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenidoarriba">
            <div class="form-title">
                <span>Recordatorios de Cirugía al Staff Médico</span>
            </div>
        </div>
        <?php
        if (array_key_exists('event_id', $_GET) && $_GET['event_id'] != "") {
            if ($cuantascirugias < 1) {
                echo "<div align='center'>No existe esta Cirugía</div>";
                exit();
            } else {
                while ($datoscirugia = $resultado1->fetch_array()) {
                    $pid = $datoscirugia['pid'];
                    $fechacirugia = $datoscirugia['fechacirugia'];
                    $tipodecirugia = $datoscirugia['tipodecirugia'];
                    $cirujanoprincipal = $datoscirugia['cirujanoprincipal'];
                    $primerayudante = $datoscirugia['primerayudante'];
                    $segundoayudante = $datoscirugia['segundoayudante'];
                    $anestesiologo = $datoscirugia['anestesiologo'];
                    $enfermera = $datoscirugia['enfermera'];
                    $circulante = $datoscirugia['circulante'];
                } // del while
                $nombre1paciente = unresmas(mysqli_query($conx, "select nombre1 from pacientes where pid='$pid'"), 0);
                $apellido1paciente = unresmas(mysqli_query($conx, "select apellido1 from pacientes where pid='$pid'"), 0);
                $nombrepaciente = $nombre1paciente . " " . $apellido1paciente;

                if($cirujanoprincipal == ""){
                    $nombre_cirujano = "-";
                }else{
                    $nombre_cirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$cirujanoprincipal'"), 0);
                }

                if($primerayudante == ""){
                    $nombre_primerayudante = "-";
                }else{
                    $nombre_primerayudante = unresmas(mysqli_query($conx, "select nombre from medicos where login='$primerayudante'"), 0);
                }

                if($segundoayudante == ""){
                    $nombre_segundoayudante = "-";
                }else{
                    $nombre_segundoayudante = unresmas(mysqli_query($conx, "select nombre from medicos where login='$segundoayudante'"), 0);
                }

                if($anestesiologo == ""){
                    $nombre_anestesiologo = "-";
                }else{
                    $nombre_anestesiologo = unresmas(mysqli_query($conx, "select nombre from medicos where login='$anestesiologo'"), 0);
                }

                if($enfermera == ""){
                    $nombre_enfermera = "-";
                }else{
                    $nombre_enfermera = unresmas(mysqli_query($conx, "select nombre from medicos where login='$enfermera'"), 0);
                }

                if($circulante == ""){
                    $nombre_circulante = "-";
                }else{
                    $nombre_circulante = unresmas(mysqli_query($conx, "select nombre from medicos where login='$circulante'"), 0);
                }
        ?>
                <div class="contenidotext">
                    <span class="form-label">
                        <?php
                        $fechacirugia2 = fechanice($fechacirugia);
                        echo "$tipodecirugia de $nombrepaciente el $fechacirugia2";
                        ?>
                    </span>
                    <div class="flex">
                        <span class="form-label">
                            Cirujano:
                        </span>
                        <span>
                            <?php echo $nombre_cirujano; ?>
                        </span>
                    </div>

                    <div class="flex">
                        <span class="form-label">
                            Primer Ayudante:
                        </span>
                        <span>
                            <?php echo $nombre_primerayudante; ?>
                        </span>
                    </div>

                    <div class="flex">
                        <span class="form-label">
                            Segundo Ayudante:
                        </span>
                        <span>
                            <?php echo $nombre_segundoayudante; ?>
                        </span>
                    </div>

                    <div class="flex">
                        <span class="form-label">
                            Anestesiólogo:
                        </span>
                        <span>
                            <?php echo $nombre_anestesiologo; ?>
                        </span>
                    </div>

                    <div class="flex">
                        <span class="form-label">
                            Enfermera(o) Instrumentista:
                        </span>
                        <span>
                            <?php echo $nombre_enfermera; ?>
                        </span>
                    </div>

                    <div class="flex">
                        <span class="form-label">
                            Enfermera(o) Circulante:
                        </span>
                        <span>
                            <?php echo $nombre_circulante; ?>
                        </span>
                    </div>
                    <div class="btn-container">
                        <div class="btn">
                            <input type='button' value='ENVIAR EMAILS' id='botonemails' onclick='enviaremailatodos()' class='new_btn_principal'>
                            <div id="divemails"></div>
                        </div>
                        <div class="btn">
                            <input type='button' value='ENVIAR SMS' id='botonsms' onclick='enviarsmsatodos()' class='new_btn_principal'>
                            <div id="divsms"></div>
                            <input type="hidden" id="event_id" value="<?php echo $event_id; ?>">
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }
        ?>
    </div>
</body>

</html>