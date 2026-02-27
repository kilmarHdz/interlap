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
    <title>Document</title>
    <script type="text/javascript" src="./assets/js/gabinete/search_estudios_gab.js"></script>
    <script type="text/javascript" src="./assets/js/indicaciones/add_indicaciones.js"></script>
    <script type="text/javascript" src="./assets/js/gabinete/estudiosGabinete.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/gabinete/addnew.css">
    <script type="text/javascript" language="javascript">
        function mostrarotro() {
            if (document.getElementById('r89').checked == 1) {
                document.getElementById('otroestudiodiv').style.display = 'inline';
            } else {
                document.getElementById('otroestudiodiv').style.display = 'none';
            }
        }

        function revisar() {
            if (document.getElementById('r89').checked == 1) {
                if (document.getElementById('otroestudio').value == "") {
                    alert("Ha seleccionado OTRO ESTUDIO DE GABINETE. Debe especificarlo");
                    return false;
                } else {
                    return true;

                }
            }
        }
    </script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $fecha = date("Y-m-d");
                $info = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");
                while ($dato = mysqli_fetch_array($info)) {
                    echo "<div align='center' class='form-title'>
                        <span>
                            Agregar Estudio de Gabinete para <b>" . $dato['nombre1'] . " " . $dato['nombre2'] . " " . $dato['apellido1'] . " " . $dato['apellido2'] . "</b>
                        </span>
                    </div>
                    <br />";
            ?>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">
                            VER EXPEDIENTE
                        </a>
                        <a href='index.php?acc=vGabineteExams&pid=<?php echo $pid ?>' class="btn-secondary">
                            VER ESTUDIOS DE GAB.
                        </a>
                    </div>
                    <div align='center' class="form-label">
                        <span>Esta orden será generada con fecha <?php echo fechanice($fecha) ?></span>
                    </div>
                <?php
                }
                ?>
                <div class="contenidoform">
                    <form method='POST' class="formulario">
                        <div class="primero">
                            <label for="" class="form-label">Exámenes de Gabinete</label>
                            <input type="text" autocomplete="off" class="form-input" size="74" name="" id="datoInputGabinete" onkeyup="lookup_list_examss_gab_pte(this.value);" onblur="fill_list_examss_gab_pte(this.value);">
                            <div class="suggestionsBox" id="suggestions_list_examss_gab" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_list_examss_gab">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Lista de exámenes gabinete</label>
                            <div class="recuadrodiagnosticos">
                                <ul id="listaDatosGabinete"></ul>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Datos Clínicos del Paciente</label>
                            <textarea autocomplete="off" class="form-input textarea" name="" id="datosClinicos"></textarea>
                        </div>

                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                        <input type="hidden" name="user" id="user" value="<?php echo $user ?>">

                        <div align='center' class="botonesfinales">
                            <input type="button" name="enviarorden" value="Enviar" class='btn-primary finals' onclick="enviarDatosGabinete();">
                            <input type="reset" value="Limpiar" class='btn-secondary finals'>
                        </div>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>