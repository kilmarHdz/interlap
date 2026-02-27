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
    <script type="text/javascript" src="./assets/js/indicaciones/add_indicaciones.js"></script>
    <script type="text/javascript" src="./assets/js/indicaciones_auto/indicaciones_auto.js"></script>

    <script type="text/javascript" src="./assets/js/indicaciones_auto/search_exams.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <?php
                if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                    if ($numinfo == 0) {

                        echo "<div class='form-title'>No existe este Procedimiento</div>";
                        exit();
                    } else {
                        while ($datoss = $resultado1->fetch_array()) {

                            $id = $datoss['id'];

                            $fecha = $datoss['fecha'];

                            $nombre = $datoss['nombre'];

                            $fechayabuena = fechaok($fecha);
                        }
                ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                <span>Agregar Indicaciones de <b><?php echo $nombre; ?></b></span>
                            </div>
                            <div class="form-label" align='center'>Grupo de Indicaciones del <?php echo $fechayabuena ?></div>
                            <div class="action-buttons">
                                <a href='index.php?acc=vGrupoIndicaciondesConjuntas&id=<?php echo $id ?>' class="btn-primary">Indicaciones de este Grupo</a>
                            </div>
                        </div>
                        <div class="todo">
                            <div class="contenidoform">
                                <form method="POST">
                                    <div class="contenido">
                                        <label for="" class="form-label">Medidas Generales</label>
                                        <input type="text" autocomplete="off" class="form-input small" size="74" name="" id="datoInputMedida">
                                        <button type="button" class="btnazulmas" onclick="agregarDatoMedidas()">+</button>
                                    </div>
                                    <div class="contenido">
                                        <label for="" class="form-label">Lista de medidas generales</label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosMedida" style="list-style:none;"></ul>
                                        </div>
                                    </div>
                                    <div class="contenido">
                                        <label for="" class="form-label">Medicamentos</label>
                                        <input type="text" autocomplete="off" class="form-input small" size="74" name="" id="datoInputMeds">
                                        <button type="button" class="btnazulmas" onclick="agregarDatoMeds()">+</button>
                                        <label for="" class="form-label">Lista de medicamentos</label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosMeds" style="list-style:none;"></ul>
                                        </div>
                                    </div>
                                    <div class="contenido">
                                        <label for="" class="form-label">Exámenes de Laboratorio</label>
                                        <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputExamen" onkeyup="lookup_list_exmas(this.value);" onblur="fill_list_exmas(this.value);">
                                        <div class="suggestionsBox" id="suggestions_list_exmas" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_list_exmas">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <label for="" class="form-label">Lista de exámenes</label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosExamen" style="list-style:none;"></ul>
                                        </div>
                                    </div>
                                    <div class="contenido">
                                        <label for="" class="form-label">Exámenes de Gabinete</label>
                                        <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputGabinete" onkeyup="lookup_list_exmas_gab(this.value);" onblur="fill_list_exmas_gab(this.value);">
                                        <div class="suggestionsBox" id="suggestions_list_exmas_gab" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_list_exmas_gab">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <label class="form-label">Lista de exámenes gabinete</label>
                                        <div class="diagnosticos">
                                            <ul id="listaDatosGabinete" style="list-style:none;"></ul>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $id ?>">
                                    <input type="button" value="Agregar Indicaciones" name="modboton" id="modboton" class="submit-button" onclick="enviarDatosIndicaciones2()">
                                </form>
                            </div>
                        </div>
                <?php
                    }
                } //principal
                ?>
            </div>
        </div>
    </div>
</body>

</html>