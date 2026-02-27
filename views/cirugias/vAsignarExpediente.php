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
    <title>INTERLAP | Asignar Expediente</title>
    <script type="text/javascript" src="./assets/js/cirugias/asignar_exp.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/asignar_paciente.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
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
        ?>
        <div class="form-title">Asignar esta Cirugía a Paciente con Expediente</div>
        <div class="contenedorbajo">
            <form name='form_asignar_paciente' id='form_asignar_paciente' action='index.php?acc=asignar_paciente_exp' method='POST'>
                <label for="" class="form-label">Seleccione paciente al que le asignará esta cirugía</label>
                <input type="text" size="30" value="" id="inputString" onkeyup="lookup_asignar_exp(this.value);" onblur="fill_asignar_exp();" class="form-input">
                <div class="primero">
                    <div class="suggestionsBox" id="suggestions" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList">
                            &nbsp;
                        </div>
                    </div>
                </div>
                <div id="cirugiadiv"></div>
                <div class="form-label">Paciente seleccionado</div>
                <div><b>Id:</b> <span id="nompac"></span></div>

                <div id="infopaciente"></div><br />

                <input type="hidden" name="estacita" id="estacita" value="<?php echo $id; ?>">

                <input type="submit" name="addcirugia" id="addcirugia" value="Asignar Cirugia a Px" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>