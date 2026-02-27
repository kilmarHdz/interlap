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
    <title>INTERLAP | Consultar cirugias</title>
    <!-- <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script> -->

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias/new_cirugiasIndex.css">
    <script type="text/javascript" src="./assets/js/consultar_cirugias/doconsultsurgeries.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="buscadores">
                    <div class="form-title">Consultar Cirugias</div>
                    <span class="form-label">Cirujano</span>
                    <input type="text" size="30" value="" name="cirujano_consulta" id="cirujano_consulta"
                        onkeyup="lookup_cirujano_consulta(this.value);" onblur="fill_cirujano_consulta(this.value);" class="form-input">
                    <input type="hidden" name="cirujano_consulta_user" id="cirujano_consulta_user">
                    <div class="suggestionsBox" id="suggestions_cirujano_consulta" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_cirujano_consulta">
                            &nbsp;
                        </div>
                    </div>
                    <span class="form-label">Periodo</span>
                    <div class="periodo">
                        Desde: <input id="datedesde" name="datedesde" type="text" size="9" onclick='scwShow(this,event);' readonly class="form-input">
                        Hasta: <input id="datehasta" name="datehasta" type="text" size="9" onclick='scwShow(this,event);' readonly class="form-input">
                    </div>
                    <input type="button" value="BUSCAR" name="botonfiltro" id="botonfiltro" class="submit-button" onclick="docunsultsurgeries();"/> 
                </div>
                <div id="resultados"></div>
            </div>
        </div>
    </div>
</body>

</html>