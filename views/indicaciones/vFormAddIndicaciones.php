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
    <title>INTERLAP | Agregar Indicaciones</title>

    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/indicaciones/add_indicaciones.js"></script>
    <script type="text/javascript" src="./assets/js/indicaciones/search_exams.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/addindicaciones_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('proced', $_GET) && $_GET['proced'] != "") {
                if ($numinfo == 0) {
                    echo "<div class='form-title'>No existe este Procedimiento<br /></div>";
                    exit();
                } else {
                    while ($datoss = $resultado1->fetch_array()) {

                        $pid = $datoss['pid'];

                        $fechacirugia = $datoss['fechacirugia'];

                        $tipodecirugia = $datoss['tipodecirugia'];

                        $fechayabuena = fechaok($fechacirugia);

                        $estecirujano = $datoss['cirujanoprincipal'];

                        $habitacion = $datoss['habitacion'];
                    }



                    $resultado2 = $obj->ObtenerPacienteID($conx, $pid);

                    while ($info = $resultado2->fetch_array()) {

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];

                        $fechanac = $info['fechanac'];
                    }

                    $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";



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



                    if ($estecirujano != "") {

                        $mostrarcirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$estecirujano'"), 0);
                    } else {

                        $mostrarcirujano = "";
                    }
            ?>
                    <div class="contenedor2">
                        <div class="form-title">
                            Agregar Indicaciones de <?php echo $nombrepaciente ?>
                        </div>
                        <div class="form-label" align='center'>Grupo de Indicaciones del <?php echo $fechayabuena ?></div>
                        <div class="action-buttons">
                            <?php
                            $rol = $_SESSION['vsRol'];
                            if ($rol == 5 || $rol == 6) {
                            ?>
                                <a href="index.php?acc=vVerIndicacionesConjuntas&proced=<?php echo $proced; ?>&pid=<?php echo $pid; ?>" class='btn-primary'
                                    onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 550, objectHeight: 250 } )">
                                    AGREGAR INDICACIONES PREGUARDADAS
                                </a>
                                <a href="index.php?acc=vIndicaciones&pid=<?php echo $pid; ?>" class="btn-secondary">ÍNDICE DE INDICACIONES</a>
                            <?php
                            } else {
                            ?>
                                <a href='index.php?acc=vGrupoIndicaciones&proced=<?php echo $proced ?>' class="btn-primary">Indicaciones Médicas de este Grupo</a>
                            <?php
                            }
                            ?>
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        </div>

                        <div class="todo">
                            <div class="informacionpaciente">
                                <label class='form-label'>
                                    Paciente: <?php echo $nombrepaciente ?>
                                </label>
                                <label class='form-label'>
                                    Edad: <?php echo $mostraredad ?>
                                </label>
                                <label class='form-label'>
                                    Médico: <?php echo $mostrarcirujano ?>
                                </label>
                                <label class='form-label'>
                                    Motivo: <?php echo $tipodecirugia ?>
                                </label>
                            </div><br>


                            <div class="contenidoform">
                                <form method="POST">

                                    <div class="contenido">
                                        <div class="form-label"><b>Medidas generales y terapias</b></div>
                                        <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputMedida"
                                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMedidas(); }">

                                        <button type="button" class="btnazulmas" onclick="agregarDatoMedidas()">+</button>
                                        <br />
                                        <label class="form-label"><b>Lista de medidas generales y terapias</b></label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosMedida" style="list-style:none;"></ul>
                                        </div>
                                    </div><br />

                                    <div class="contenido">

                                        <div class="form-label"><b>Liquidos IV, medicamentos y transfusiones</b></div>

                                        <input type="text" autocomplete="off" class="form-input" name="" id="datoInputMeds"
                                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMeds(); }">
                                        <button type="button" class="btnazulmas" onclick="agregarDatoMeds()">+</button>
                                        <br />
                                        <label class="form-label"><b>Lista de liquidos IV, medicamentos y transfusiones</b></label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosMeds" style="list-style:none;"></ul>
                                        </div>
                                    </div><br />

                                    <div class="contenido">

                                        <div class="form-label"><b>Exámenes de Laboratorio</b></div>

                                        <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputExamen" onkeyup="lookup_list_exmas_pte(this.value);" onblur="fill_list_exmas_pte(this.value);"
                                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoExamenes(); }">



                                        <div class="suggestionsBox" id="suggestions_list_exmas" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_list_exmas">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <br />
                                        <label class="form-label"><b>Lista de exámenes</b></label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosExamen" style="list-style:none;"></ul>
                                        </div>
                                    </div><br />

                                    <div class="contenido">
                                        <div class="form-label"><b>Exámenes de Gabinete</b></div>
                                        <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputGabinete" onkeyup="lookup_list_exmas_gab_pte(this.value);" onblur="fill_list_exmas_gab_pte(this.value);"
                                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete(); }">

                                        <br />
                                        <div id="ExamenGabinete" style="display: none;">

                                            <br>
                                            <br>
                                            <b id="ExamenGab"></b>
                                            <br>
                                            <br>
                                            <input type="text" autocomplete="off" class="form-input" size="74" name="" id="ExamenGabineteEspecifico"
                                                placeholder="Especifique"
                                                onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete1(); }">
                                            <button type="button" class="btnazulmas" onclick="agregarDatoGabinete1()">+</button>

                                            <br>
                                            <br>
                                        </div>
                                        <div class="suggestionsBox" id="suggestions_list_exmas_gab" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_list_exmas_gab">
                                                &nbsp;
                                            </div>
                                        </div>

                                        <label class="form-label"><b>Lista de exámenes gabinete</b></label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosGabinete" style="list-style:none;"></ul>
                                        </div>
                                    </div><br />

                                    <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $proced ?>">

                                    <input type="hidden" name="user" id="user" value="<?php echo $user ?>">

                                    <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                                    <input type="button" value="Agregar Indicaciones" name="modboton" id="modboton" class="submit-button" onclick="enviarDatosIndicaciones()">


                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>