<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Importar Paciente de Obesity</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/modnew.css">
    <script type="text/javascript" src="./assets/js/importar_pte_privado/obt_pte_privado.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Importar PTE Privado al sistema INTERLAP</div>

            <div class="contenedorbajo">
                <form name='insert_importar_paciente' id='insert_importar_paciente' action='index.php?acc=insert_importar_pte_privado' method='POST' class="form2 position">
                    <div class="sus">
                        <label for="" class="form-label">Seleccione al paciente que desea importar</label>
                        <input type="text" size="43" value="" id="inputString_importar_pte_privado" onkeyup="lookup_importar_pte_privado(this.value);" onblur="fill_importar_pte_privado();" autocomplete="off" class="form-input">
                        <div class="suggestionsBox" id="suggestions_importar_pte_privado" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_importar_pte_privado">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="form-label">Paciente seleccionado</div>
                    <div><b>ID:</b> <span id="nompac"></span></div>
                    <div id="infopaciente"></div>
                    <input type="submit" name="importar_paciente" id="importar_paciente" value="Importar Paciente" class="submit-button">
                    <div id="cirugiadiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>