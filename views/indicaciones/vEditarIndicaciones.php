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
    <title>INTERLAP | Editar Indicaciones</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/indicaciones/add_indicaciones.js"></script>
    <script type="text/javascript" src="./assets/js/indicaciones/search_exams.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/editar_new.css">
</head>
<?php

//Añadimos de manera automaica todos los datos que traemos clonados


//-------Para las indicaciones de Medidas-------------

// Decodificar el JSON en un array asociativo
$datos_medidas = json_decode($medidasJSON, true);

$cantidadMedidas = 1;
// Iterar sobre los datos y mostrar solo el valor de "indicacion"
foreach ($datos_medidas as $dato) {
    echo '<input type="hidden" id="medidas_clonadas' . $cantidadMedidas . '" name="medidas_clonadas" value="' . $dato['indicacion'] . '" size="25">';
    $cantidadMedidas++;
}

//-------Para las indicaciones de Medicamentos-------------

// Decodificar el JSON en un array asociativo
$datos_medicamentos = json_decode($medicamentosJSON, true);

$cantidadMedicamentos = 1;
// Iterar sobre los datos y mostrar solo el valor de "indicacion"
foreach ($datos_medicamentos as $dato) {
    echo '<input type="hidden" id="medicamentos_clonados' . $cantidadMedicamentos . '" name="medicamentos_clonados" value="' . $dato['indicacion'] . '" size="25">';
    $cantidadMedicamentos++;
}

//-------Para las indicaciones de examenes-------------

// Decodificar el JSON en un array asociativo
$datos_examenes = json_decode($examenJSON, true);

$cantidadExamenes = 1;
// Iterar sobre los datos y mostrar solo el valor de "indicacion"
foreach ($datos_examenes as $dato) {
    echo '<input type="hidden" id="examenes_clonados' . $cantidadExamenes . '" name="examenes_clonados" value="' . $dato['indicacion'] . '" size="25">';
    $cantidadExamenes++;
}


//-------Para las indicaciones de Gabinete-------------

// Decodificar el JSON en un array asociativo
$datos_gabinete = json_decode($gabineteJSON, true);

$cantidadGabinete = 1;
// Iterar sobre los datos y mostrar solo el valor de "indicacion"
foreach ($datos_gabinete as $dato) {
    echo '<input type="hidden" id="gabinete_clonados' . $cantidadGabinete . '" name="gabinete_clonados" value="' . $dato['indicacion'] . '" size="25">';
    $cantidadGabinete++;
}
?>

<script>
    // Usar window.onload para asegurarnos de que ambas funciones se ejecuten al cargar la página
    window.onload = function() {
        // Llamar a la función AddMedidaClonada para cada input de medidas
        <?php
        for ($i = 1; $i < $cantidadMedidas; $i++) {
            echo 'AddMedidaClonada("medidas_clonadas' . $i . '");';
        }
        ?>

        // Llamar a la función AddMedicamentosClonados para cada input de medicamentos
        <?php
        for ($i = 1; $i < $cantidadMedicamentos; $i++) {
            echo 'AddMedicamentosClonados("medicamentos_clonados' . $i . '");';
        }
        ?>

        // Llamar a la función AddExamenesClonados para cada input de examenes
        <?php
        for ($i = 1; $i < $cantidadExamenes; $i++) {
            echo 'AddExamenesClonados("examenes_clonados' . $i . '");';
        }
        ?>


        // Llamar a la función AddGabineteClonados para cada input de gabinetes
        <?php
        for ($i = 1; $i < $cantidadGabinete; $i++) {
            echo 'AddGabineteClonados("gabinete_clonados' . $i . '");';
        }
        ?>

    };
</script>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Agregar o Modificar Indicaciones - <b><?php echo $nombrepaciente ?></b></div>
                <div class="form-label" align='center'>Grupo de Indicaciones del <?php echo $fechayabuena ?></div>
                <div class="action-buttons">
                    <a href='index.php?acc=vGrupoIndicaciones&proced=<?php echo $grupo; ?>' class="btn-primary">Indicaciones Médicas de este Grupo</a>
                    <a href='index.php?acc=exp&pid=<?php echo $pid; ?>' class="btn-secondary">Ver Expediente</a>
                </div>
            </div>
            <div class="contenidotodo">
                <div class="informacionpaciente">
                    <span class="form-label textoazul">Paciente:</span> <?php echo $nombrepaciente; ?>
                    <span class="form-label textoazul">Edad:</span> <?php echo  $mostraredad; ?>
                    <span class="form-label textoazul">Médico:</span> <?php echo $mostrarcirujano; ?>
                    <span class="form-label textoazul">Motivo:</span> <?php echo $tipodecirugia; ?>
                </div><br>

                <div class="contenidoform">
                    <form method="POST">
                        <div class="contenido">
                            <div class="textoazul"><b>Medidas Generales</b></div>
                            <input type="text" autocomplete="off" class="form-input" name="" id="datoInputMedida"
                                onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMedidas(); }">


                            <button type="button" class="btnazulmas" onclick="agregarDatoMedidas()">+</button>
                            <br />
                            <label><b>Lista de medidas generales</b></label>
                            <div class="diagnosticos">
                                <ul id="listaDatosMedida" style="list-style: none;"></ul>
                            </div>
                        </div><br />

                        <div class="contenido">

                            <div class="textoazul"><b>Medicamentos</b></div>
                            <input type="text" autocomplete="off" class="form-input" name="" id="datoInputMeds"
                                onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMeds(); }">
                            <button type="button" class="btnazulmas" onclick="agregarDatoMeds()">+</button>

                            <br />

                            <label><b>Lista de medicamentos</b></label>

                            <div class="diagnosticos">

                                <ul id="listaDatosMeds" style="list-style: none;"></ul>

                            </div>

                        </div><br />

                        <div class="contenido">

                            <div class="textoazul"><b>Exámenes de Laboratorio</b></div>
                            <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputExamen" onkeyup="lookup_list_exmas_pte(this.value);" onblur="fill_list_exmas_pte(this.value);"
                                onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoExamenes(); }">

                            <!-- <input type="text" autocomplete="off" class="form-input large" size="74" name="" id="datoInputExamen" onkeyup="lookup_list_exmas_pte(this.value);" onblur="fill_list_exmas_pte(this.value);"> <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoExamenes()">+</button> -->

                            <div class="suggestionsBox" id="suggestions_list_exmas" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_list_exmas">
                                    &nbsp;
                                </div>
                            </div>
                            <br />
                            <label><b>Lista de exámenes</b></label>
                            <div class="diagnosticos">
                                <ul id="listaDatosExamen" style="list-style: none;"></ul>
                            </div>
                        </div><br />

                        <div class="contenido">

                            <div class="textoazul"><b>Exámenes de Gabinete</b></div>
                            <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputGabinete" onkeyup="lookup_list_exmas_gab_pte(this.value);" onblur="fill_list_exmas_gab_pte(this.value);"
                                onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete(); }">

                            <!-- <input type="text" autocomplete="off" class="form-input large" size="74" name="" id="datoInputGabinete"
                                onkeyup="lookup_list_exmas_gab_pte(this.value);" onblur="fill_list_exmas_gab_pte(this.value);"> -->

                            <br />
                            <!-- Div para mostrar el examen seleccionado y especificar el examen -->
                            <div id="ExamenGabinete" style="display: none;">
                                <br>
                                <br>
                                <b id="ExamenGab"></b>
                                <br>
                                <br>
                                <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="ExamenGabineteEspecifico"
                                    placeholder="Especifique"
                                    onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete1(); }">
                                <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoGabinete1()">+</button>

                                <br>
                                <br>
                            </div>
                            <div class="suggestionsBox" id="suggestions_list_exmas_gab" style="display: none;">

                                <div class="suggestionList" id="autoSuggestionsList_list_exmas_gab">

                                    &nbsp;

                                </div>

                            </div>

                            <label><b>Lista de exámenes gabinete</b></label>
                            <div class="diagnosticos">
                                <ul id="listaDatosGabinete" style="list-style: none;"></ul>
                            </div>
                        </div><br />

                        <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $grupo; ?>">
                        <input type="hidden" name="user" id="user" value="<?php echo $user ?>">
                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                        <div align="center">

                            <input type="button" value="Agregar Indicaciones" name="modboton" id="modboton" class="submit-button" onclick="enviarDatosIndicaciones()">

                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>